<?php
// Send the email confirmation link again (signed-in developers only).
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_require_login($link);
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !dev_is_verified($acct)) {
    if (dev_send_token_email($link, (int) $acct['id'], $acct['email'], 'verify')) {
        dev_flash('We sent a new confirmation link to ' . $acct['email'] . '.');
    } else {
        dev_flash('You’ve asked for several links already. Please wait an hour and try again.', 'bad');
    }
}
header('Location: dashboard.php');
