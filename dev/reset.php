<?php
// Choose a new password from a reset link. Signs out every session; two-factor
// sign-in stays on, so a stolen inbox alone isn't enough to get in.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$s = (string) ($_GET['s'] ?? $_POST['s'] ?? '');
$v = (string) ($_GET['v'] ?? $_POST['v'] ?? '');
$token = dev_check_token($link, 'reset', $s, $v, false);
$errors = [];
$done = false;

if ($token && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $acct = dev_account($link, (int) $token['account_id']);
    $password = (string) ($_POST['password'] ?? '');
    $problem = $acct ? password_problem($password, strstr($acct['email'], '@', true) ?: '') : 'Account not found.';
    if ($problem !== null) {
        $errors['password'] = $problem;
    } elseif ($password !== (string) ($_POST['confirm_password'] ?? '')) {
        $errors['confirm_password'] = 'The passwords don’t match.';
    } elseif (dev_check_token($link, 'reset', $s, $v, true)) {
        dev_set_password($link, (int) $acct['id'], $password);
        // The link proves they own the inbox, so the email counts as confirmed.
        db_query($link, 'UPDATE dev_accounts SET email_verified_at = COALESCE(email_verified_at, ?) WHERE id = ? AND email = ?', [date('Y-m-d H:i:s'), (int) $acct['id'], $token['email']]);
        dev_security_notice($acct, 'The password for your MM\'s Gaming developer account was just changed with a reset link, and every signed-in device was signed out.');
        $done = true;
    }
}

dev_page_start('Choose a new password');
?>
<div class="dp-narrow">
  <div class="dp-card">
    <?php if ($done): ?>
      <h1>Password changed</h1>
      <p>Your new password is set and you’ve been signed out everywhere.</p>
      <p><a class="dp-btn" href="login.php">Sign in</a></p>
    <?php elseif (!$token): ?>
      <h1>This link isn’t valid</h1>
      <p>It may have expired or been used already.</p>
      <p><a class="dp-btn" href="forgot.php">Send a new link</a></p>
    <?php else: ?>
      <h1>Choose a new password</h1>
      <form class="dp-form" method="post" action="reset.php">
        <input type="hidden" name="s" value="<?= e($s) ?>">
        <input type="hidden" name="v" value="<?= e($v) ?>">
        <label for="password">New password <span class="dp-hint">At least <?= PASSWORD_MIN_LENGTH ?> characters</span></label>
        <input type="password" id="password" name="password" autocomplete="new-password" maxlength="72" required<?= dev_field_aria($errors, 'password') ?>>
        <?= dev_field_error($errors, 'password') ?>
        <label for="confirm_password">Confirm new password</label>
        <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" maxlength="72" required<?= dev_field_aria($errors, 'confirm_password') ?>>
        <?= dev_field_error($errors, 'confirm_password') ?>
        <div class="dp-actions"><button type="submit" class="dp-btn dp-btn-block">Save new password</button></div>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php dev_page_end(); ?>
