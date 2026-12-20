<?php
// Sends one email through lib/mailer.php to the fake SMTP server the
// mailer test starts. Settings come from environment variables.
define('MAIL_FROM', 'no-reply@mms-gaming.com');
define('SMTP_HOST', '127.0.0.1');
define('SMTP_PORT', (int) getenv('SMTP_TEST_PORT'));
define('SMTP_SECURE', 'none');
define('SMTP_USER', 'no-reply@mms-gaming.com');
define('SMTP_PASS', getenv('SMTP_TEST_PASS'));
putenv('MMSG_MAIL_LOG'); // really send, don't write to the test log
require __DIR__ . '/../../lib/mailer.php';
$ok = site_mail('player@example.com', "Confirm your email for MM's Gaming Community", getenv('SMTP_TEST_HTML'), ['reply_to' => 'fan@example.com']);
echo $ok ? 'sent' : 'not sent';
