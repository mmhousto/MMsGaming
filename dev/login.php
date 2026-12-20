<?php
// Sign in, step 1: email and password. Accounts with two-factor sign-in
// continue on two-factor.php.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$next = dev_safe_next((string) ($_GET['next'] ?? $_POST['next'] ?? 'dashboard.php'));
if (dev_current($link)) {
    header('Location: ' . $next);
    exit;
}

$error = '';
$email = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $result = dev_login_password($link, $email, (string) ($_POST['password'] ?? ''));
    if ($result === 'ok') {
        header('Location: ' . $next);
        exit;
    }
    if ($result === '2fa') {
        header('Location: two-factor.php?next=' . rawurlencode($next));
        exit;
    }
    $error = $result === 'blocked'
        ? 'Too many sign-in attempts. Please wait 15 minutes, or reset your password.'
        : 'That email and password don’t match an account.';
}

dev_page_start('Sign in', ['nav' => 'login']);
?>
<div class="dp-narrow">
  <div class="dp-card">
    <h1>Sign in</h1>
    <p class="dp-muted">to your MM’s Gaming developer account.</p>
    <?php if ($error !== ''): ?><div class="dp-banner dp-bad" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form class="dp-form" method="post" action="login.php">
      <input type="hidden" name="next" value="<?= e($next) ?>">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" autocomplete="username" required value="<?= e($email) ?>">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="current-password" required>
      <div class="dp-actions">
        <button type="submit" class="dp-btn dp-btn-block">Sign in</button>
      </div>
    </form>
    <p class="dp-or"><a href="forgot.php">Forgot your password?</a> · <a href="register.php">Create an account</a></p>
  </div>
</div>
<?php dev_page_end(); ?>
