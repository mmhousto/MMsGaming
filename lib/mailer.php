<?php
/*
 * Sending email from the site.
 *
 * Email is sent through a real mailbox over SMTP when MMsGamingconfig.php
 * defines one, so it is signed (DKIM) and comes from a server the domain's
 * SPF record lists. Mail from PHP's mail() can't prove where it came from,
 * so Outlook and Gmail tend to put it in junk.
 *
 * In MMsGamingconfig.php (never in the repository):
 *
 *   define('MAIL_FROM', 'no-reply@mms-gaming.com');
 *   define('SMTP_HOST', 'smtp.hostinger.com');
 *   define('SMTP_PORT', 465);                      // 465 = SSL, 587 = STARTTLS
 *   define('SMTP_USER', 'no-reply@mms-gaming.com'); // must be the MAIL_FROM mailbox
 *   define('SMTP_PASS', 'the mailbox password');
 *
 * Optional: SMTP_SECURE ('ssl', 'tls' for STARTTLS, or 'none' for tests).
 *
 * Without SMTP settings, or if the SMTP server can't be reached, it falls
 * back to PHP mail() and logs why. For automated tests, MMSG_MAIL_LOG makes
 * it write each email to a file instead.
 */

/** The address emails come from. */
function mail_from_address(): string
{
    return defined('MAIL_FROM') ? MAIL_FROM : 'no-reply@mms-gaming.com';
}

/** Removes line breaks so a value can't add extra email headers. */
function mail_header_value(string $value): string
{
    return trim(str_replace(["\r", "\n", "\0"], ' ', $value));
}

/** Encodes a header value (e.g. a subject with an apostrophe or emoji) for email. */
function mail_encode_header(string $value): string
{
    $value = mail_header_value($value);
    if (preg_match('/^[\x20-\x7E]*$/', $value)) {
        return $value;
    }
    return '=?UTF-8?B?' . base64_encode($value) . '?=';
}

/** A plain-text copy of an HTML email. Links keep their address in brackets. */
function mail_text_version(string $html): string
{
    $text = preg_replace_callback('#<a\s[^>]*href="([^"]*)"[^>]*>(.*?)</a>#is', function ($m) {
        $label = trim(strip_tags($m[2]));
        $url = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
        return $label === '' || $label === $url ? $url : $label . ' (' . $url . ')';
    }, $html);
    $text = preg_replace('#<br\s*/?>#i', "\n", $text);
    $text = preg_replace('#</(p|div|h[1-6]|li|tr|table|ul|ol|pre)>#i', "\n\n", $text);
    $text = preg_replace('#<li[^>]*>#i', '- ', $text);
    $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
    $text = preg_replace("/[ \t]+/", ' ', $text);
    $text = preg_replace("/ *\n */", "\n", $text);
    $text = preg_replace("/\n{3,}/", "\n\n", $text);
    return trim($text) . "\n";
}

/**
 * Builds the message: returns [headers (without To and Subject), body].
 * The body has a plain-text part and an HTML part, which spam filters expect.
 */
function mail_build(string $html, string $from, string $replyTo = ''): array
{
    $boundary = 'mmsg-' . bin2hex(random_bytes(12));
    $domain = substr(strrchr($from, '@') ?: '@mms-gaming.com', 1);
    $headers = [
        'Date: ' . date('r'),
        'From: ' . mail_encode_header("MM's Gaming Community") . ' <' . $from . '>',
        'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . $domain . '>',
        'MIME-Version: 1.0',
        'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
    ];
    if ($replyTo !== '') {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    $part = function (string $type, string $content) use ($boundary): string {
        return '--' . $boundary . "\r\n"
            . 'Content-Type: ' . $type . "; charset=utf-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($content), 76, "\r\n");
    };
    $body = $part('text/plain', mail_text_version($html))
        . $part('text/html', '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>' . $html . '</body></html>')
        . '--' . $boundary . "--\r\n";
    return [$headers, $body];
}

/**
 * Sends an email from the site.
 * $options['reply_to']: an address replies should go to (e.g. a visitor who
 * used the contact form). The email itself always comes from MAIL_FROM.
 */
function site_mail(string $to, string $subject, string $html, array $options = []): bool
{
    $to = mail_header_value($to);
    $replyTo = mail_header_value((string) ($options['reply_to'] ?? ''));
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    if ($replyTo !== '' && !filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $replyTo = '';
    }

    $log = getenv('MMSG_MAIL_LOG');
    if ($log) {
        $entry = ['to' => $to, 'subject' => $subject, 'html' => $html];
        if ($replyTo !== '') {
            $entry['reply_to'] = $replyTo;
        }
        return file_put_contents($log, json_encode($entry) . "\n", FILE_APPEND | LOCK_EX) !== false;
    }

    $from = mail_from_address();
    [$headers, $body] = mail_build($html, $from, $replyTo);

    if (defined('SMTP_HOST') && defined('SMTP_USER') && defined('SMTP_PASS') && SMTP_HOST !== '') {
        $error = smtp_send($from, $to, mail_encode_header($subject), $headers, $body);
        if ($error === null) {
            return true;
        }
        error_log('MMsGaming: SMTP send failed, using mail() instead: ' . $error);
    }

    // mail() adds To and Subject itself. -f sets the bounce address to MAIL_FROM.
    return mail($to, mail_encode_header($subject), $body, implode("\r\n", $headers), '-f' . $from);
}

/**
 * Sends one email over SMTP with a login. Returns null on success, or what
 * went wrong (never including the password).
 */
function smtp_send(string $from, string $to, string $encodedSubject, array $headers, string $body): ?string
{
    $host = SMTP_HOST;
    $port = defined('SMTP_PORT') ? (int) SMTP_PORT : 465;
    $secure = defined('SMTP_SECURE') ? strtolower((string) SMTP_SECURE) : ($port === 465 ? 'ssl' : 'tls');
    $timeout = 15;

    $context = stream_context_create(['ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'peer_name' => $host,
    ]]);
    $address = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_client($address, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) {
        return "can't connect to $host:$port ($errstr)";
    }
    stream_set_timeout($socket, $timeout);

    // Reads one reply (which can span several lines) and returns [code, text].
    $read = function () use ($socket): array {
        $text = '';
        while (($line = fgets($socket, 1024)) !== false) {
            $text .= $line;
            if (strlen($line) < 4 || $line[3] !== '-') {
                break;
            }
        }
        return [(int) substr($text, 0, 3), trim($text)];
    };
    // Sends a command and checks the reply code. Returns null or an error.
    $step = function (string $command, array $expect, string $label = '') use ($socket, $read): ?string {
        if ($command !== '') {
            fwrite($socket, $command . "\r\n");
        }
        [$code, $text] = $read();
        if (!in_array($code, $expect, true)) {
            return ($label ?: strtok($command, ' ')) . ' was refused: ' . ($text === '' ? 'no reply' : $text);
        }
        return null;
    };

    $helo = 'EHLO ' . (preg_replace('/[^A-Za-z0-9.-]/', '', $_SERVER['SERVER_NAME'] ?? '') ?: 'mms-gaming.com');
    $error = $step('', [220], 'connection')
        ?? $step($helo, [250]);
    if ($error === null && $secure === 'tls') {
        $error = $step('STARTTLS', [220]);
        if ($error === null && !stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            $error = 'STARTTLS failed';
        }
        $error = $error ?? $step($helo, [250]);
    }
    $error = $error
        ?? $step('AUTH LOGIN', [334])
        ?? $step(base64_encode(SMTP_USER), [334], 'username')
        ?? $step(base64_encode(SMTP_PASS), [235], 'login')
        ?? $step('MAIL FROM:<' . $from . '>', [250])
        ?? $step('RCPT TO:<' . $to . '>', [250, 251])
        ?? $step('DATA', [354]);
    if ($error === null) {
        $message = implode("\r\n", array_merge(['To: ' . $to, 'Subject: ' . $encodedSubject], $headers))
            . "\r\n\r\n" . $body;
        // Lines starting with a dot get a second dot, so they can't end the message early.
        $message = preg_replace('/^\./m', '..', $message);
        $error = $step($message . "\r\n.", [250], 'message');
    }
    @fwrite($socket, "QUIT\r\n");
    fclose($socket);
    return $error;
}
