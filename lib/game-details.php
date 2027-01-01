<?php
/*
 * The "about this game" box under every game: description, how to play,
 * controls and tips (templates/game-details.php, css/game-details.css).
 *
 * Two kinds of text come in and both end up escaped:
 *   - plain text (Play/<slug>/info.php and the unity_games table); controls are
 *     one per line, "KEYS | what they do"
 *   - HTML from the older `games` table; only its words and <kbd> keys are kept
 *
 * A control is ['before' => 'Hold', 'keys' => [['W', 'A'], ['Mouse']], 'action' => html].
 * 'keys' lists alternatives, each a list of keys. Controls come in groups:
 * ['title' => 'Hunters', 'controls' => [...]].
 */

/** What to print on a key: [label, words for screen readers or '']. */
function game_key_label(string $key): array
{
    $names = [
        'lmb' => 'Left click', 'rmb' => 'Right click', 'mmb' => 'Middle click', 'spacebar' => 'Space',
        'arrows' => 'Arrow keys', 'scroll' => 'Scroll wheel',
    ];
    $arrows = [
        '←' => 'Left arrow', '→' => 'Right arrow', '↑' => 'Up arrow', '↓' => 'Down arrow',
    ];
    if (isset($arrows[$key])) {
        return [$key, $arrows[$key]];
    }
    $lower = strtolower($key);
    if (isset($names[$lower])) {
        return [$names[$lower], ''];
    }
    // "SWIPE" reads better as "Swipe"; single letters and "D-Pad" stay as they are.
    return [preg_match('/^[A-Z]{2,}$/', $key) ? ucfirst($lower) : $key, ''];
}

/** "WASD/Left Stick" as alternatives of single keys: [['W','A','S','D'], ['Left Stick']]. */
function game_keys(string $text): array
{
    $arrows = ['LEFT' => '←', 'RIGHT' => '→', 'UP' => '↑', 'DOWN' => '↓'];
    $keys = [];
    foreach (preg_split('~\s*/\s*~', trim($text), -1, PREG_SPLIT_NO_EMPTY) as $option) {
        $words = preg_split('/\s+/', $option, -1, PREG_SPLIT_NO_EMPTY);
        if (strtoupper($option) === 'WASD') {
            $keys[] = ['W', 'A', 'S', 'D'];
        } elseif (preg_match('/^[←→↑↓]+$/u', $option)) {
            $keys[] = preg_split('//u', $option, -1, PREG_SPLIT_NO_EMPTY);
        } elseif (!array_diff($words, array_keys($arrows))) {
            $keys[] = array_map(fn ($word) => $arrows[$word], $words);
        } elseif (max(array_map('mb_strlen', $words)) === 1 || $option === strtoupper($option)) {
            $keys[] = $words;
        } else {
            $keys[] = [$option]; // "Left Stick" is one key
        }
    }
    return $keys;
}

/** One key as HTML. */
function game_key_html(string $key): string
{
    [$label, $spoken] = game_key_label($key);
    return $spoken === ''
        ? '<kbd>' . e($label) . '</kbd>'
        : '<kbd><span aria-hidden="true">' . e($label) . '</span><span class="gd-spoken">' . e($spoken) . '</span></kbd>';
}

/** "to move player." as "Move player". Takes and returns text or finished HTML. */
function game_action_text(string $text): string
{
    $text = preg_replace('/^(?:to|for the|for|and)\s+/i', '', trim($text));
    return ucfirst(rtrim($text, ". \t\n"));
}

/** HTML from the `games` table as a list of ['text' | 'key', words], tags removed. */
function game_html_parts(string $html): array
{
    $parts = [];
    foreach (preg_split('~(<kbd\b[^>]*>.*?</kbd>)~is', $html, -1, PREG_SPLIT_DELIM_CAPTURE) as $piece) {
        $words = str_replace("\u{A0}", ' ', html_entity_decode(strip_tags($piece), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($words !== '') {
            $parts[] = [stripos($piece, '<kbd') === 0 ? 'key' : 'text', $words];
        }
    }
    return $parts;
}

/** Parts from game_html_parts() as safe HTML. */
function game_parts_html(array $parts): string
{
    $html = '';
    foreach ($parts as [$type, $words]) {
        if ($type === 'text') {
            $html .= e($words);
            continue;
        }
        $html .= implode(' / ', array_map(fn ($keys) => implode(' ', array_map('game_key_html', $keys)), game_keys($words)));
    }
    return $html;
}

/** Text from the `games` table as safe paragraphs. */
function game_html_paragraphs(?string $html): string
{
    $out = '';
    foreach (preg_split('~\n\s*\n|</p>|(?:<br\s*/?>\s*){2,}~i', str_replace("\r", '', (string) $html)) as $para) {
        $para = trim(game_parts_html(game_html_parts(preg_replace('~<br\s*/?>~i', "\n", $para))));
        if ($para !== '') {
            $out .= '<p>' . nl2br($para) . "</p>\n";
        }
    }
    return $out;
}

/** One <li> from the `games` table as one or more controls. */
function game_html_controls(string $item): array
{
    $parts = game_html_parts($item);
    $before = '';
    if ($parts && $parts[0][0] === 'text') {
        $lead = strtolower(trim($parts[0][1]));
        if (in_array($lead, ['', 'use', 'press', 'move', 'click'], true)) {
            array_shift($parts);
        } elseif (in_array($lead, ['hold', 'release', 'hold and drag'], true) && isset($parts[1])) {
            $before = ucfirst($lead);
            array_shift($parts);
        } elseif (preg_match('/^\s*(?:move|use)\s+mouse\b(.*)$/is', $parts[0][1], $m)) {
            array_splice($parts, 0, 1, [['key', 'Mouse'], ['text', $m[1]]]);
        }
    }

    // The keys at the start, side by side or joined by "or".
    $keys = [];
    $joined = true;
    while ($parts && ($parts[0][0] === 'key' || in_array(strtolower(trim($parts[0][1])), ['', 'or'], true))) {
        [$type, $words] = array_shift($parts);
        if ($type === 'text') {
            $joined = trim($words) === '';
            continue;
        }
        foreach (game_keys($words) as $i => $option) {
            if ($keys && $i === 0 && $joined) {
                array_push($keys[count($keys) - 1], ...$option);
            } else {
                $keys[] = $option;
            }
        }
        $joined = true;
    }

    // "Mouse to aim, LMB to shoot" is two controls.
    $rest = [];
    foreach ($parts as $i => [$type, $words]) {
        $previous = $i > 0 ? $parts[$i - 1][1] : '';
        $next = $parts[$i + 1][1] ?? '';
        if ($keys && $type === 'key' && preg_match('/(?:[.,]\s*|\S)$/', $previous) && preg_match('/^\s*to\s/', $next)) {
            $rest = game_html_controls(game_parts_source(array_slice($parts, $i)));
            $parts = array_slice($parts, 0, $i);
            $parts[$i - 1][1] = rtrim($parts[$i - 1][1], "., \t\n");
            break;
        }
    }
    if ($parts && $parts[0][0] === 'text') {
        $parts[0][1] = preg_replace('/^(?:to|for the|for|and)\s+/i', '', ltrim($parts[0][1]));
        $parts[0][1] = ucfirst($parts[0][1]);
    }
    $action = rtrim(trim(game_parts_html($parts)), '.');
    return $keys || $action !== '' ? array_merge([['before' => $before, 'keys' => $keys, 'action' => $action]], $rest) : $rest;
}

/** Parts back to the small HTML game_html_controls() reads. */
function game_parts_source(array $parts): string
{
    return implode('', array_map(fn ($p) => $p[0] === 'key' ? '<kbd>' . e($p[1]) . '</kbd>' : e($p[1]), $parts));
}

/** Controls HTML from the `games` table as groups; a heading starts a new group. */
function game_html_control_groups(?string $html): array
{
    $groups = [];
    $title = '';
    foreach (preg_split('~(<h\d[^>]*>.*?</h\d>)|</?(?:ul|ol|li|p|br)\b[^>]*>~is', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) as $chunk) {
        if (preg_match('~^<h\d~i', $chunk)) {
            $title = rtrim(trim(html_entity_decode(strip_tags($chunk), ENT_QUOTES | ENT_HTML5, 'UTF-8')), ':');
            $groups[] = ['title' => $title, 'controls' => []];
            continue;
        }
        if (trim(strip_tags($chunk)) === '') {
            continue;
        }
        if (!$groups) {
            $groups[] = ['title' => '', 'controls' => []];
        }
        array_push($groups[count($groups) - 1]['controls'], ...game_html_controls($chunk));
    }
    return array_values(array_filter($groups, fn ($group) => $group['controls']));
}

/** Plain "KEYS | what they do" lines as one group of controls. */
function game_text_control_groups(?string $text): array
{
    $controls = [];
    foreach (preg_split('/\r?\n|\\\\n/', (string) $text) as $line) {
        if (trim($line) === '') {
            continue;
        }
        [$keys, $action] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
        $controls[] = ['before' => '', 'keys' => game_keys($keys), 'action' => e(game_action_text($action))];
    }
    return $controls ? [['title' => '', 'controls' => $controls]] : [];
}

/** Plain credits as paragraphs; a "Source: https://..." line becomes a link. */
function game_credits_html(?string $text): string
{
    return preg_replace(
        '~Source: (https://[^\s<]+)~',
        '<a href="$1" target="_blank" rel="nofollow noopener">Source: $1</a>',
        unity_game_paragraphs($text)
    );
}
