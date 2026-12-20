<?php
// Ask for a password reset link. Always shows the same message, so the
// form can't be used to find out who has an account.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$sent = false;
$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    if (rate_count($link, 'dev_forgot', null, client_ip(), 3600) >= 10) {
        $error = 'Too many requests from your network. Please try again in an hour.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } else {
        rate_record($link, 'dev_forgot', $email);
        $acct = dev_account_by_email($link, $email);
        if ($acct) {
            dev_send_token_email($link, (int) $acct['id'], $acct['email'], 'reset');
        }
        $sent = true;
    }
}

dev_page_start('Reset your password', ['account' => dev_current($link)]);
?>
<div class="dp-narrow">
  <div class="dp-card">
    <h1>Reset your password</h1>
    <?php if ($sent): ?>
      <p>If that email has a developer account, we sent it a link to choose a new password. The link works for <?= DEV_RESET_MINUTES ?> minutes.</p>
      <p><a href="login.php">Back to sign in</a></p>
    <?php else: ?>
      <p class="dp-muted">Enter your account’s email and we’ll send you a link to choose a new password.</p>
      <?php if ($error !== ''): ?><div class="dp-banner dp-bad" role="alert"><?= e($error) ?></div><?php endif; ?>
      <form class="dp-form" method="post" action="forgot.php">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" required>
        <div class="dp-actions"><button type="submit" class="dp-btn dp-btn-block">Send reset link</button></div>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php dev_page_end(); ?>
