<?php
// Sign in, step 2: a code from an authenticator app, an emailed code or a recovery code.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$next = dev_safe_next((string) ($_GET['next'] ?? $_POST['next'] ?? 'dashboard.php'));
$acct = dev_pending($link);
if ($acct === null) {
    dev_flash('Your sign-in timed out. Please sign in again.', 'warn');
    header('Location: login.php?next=' . rawurlencode($next));
    exit;
}

$error = '';
$notice = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (isset($_POST['send_code'])) {
        if ((int) $acct['email_2fa'] === 1 && dev_send_login_code($link, $acct)) {
            $notice = 'We emailed a new code to ' . $acct['email'] . '.';
        } else {
            $error = 'We can’t send another code right now. Please wait and try again.';
        }
    } else {
        $result = dev_login_second_step($link, $acct, (string) ($_POST['code'] ?? ''));
        if ($result === 'ok') {
            header('Location: ' . $next);
            exit;
        }
        $error = $result === 'blocked'
            ? 'Too many wrong codes. Please wait 15 minutes and sign in again.'
            : 'That code isn’t right. Check it and try again.';
    }
}

$totp = (int) $acct['totp_enabled'] === 1;
$emailCodes = (int) $acct['email_2fa'] === 1;
dev_page_start('Two-factor sign-in', ['nav' => 'login']);
?>
<div class="dp-narrow">
  <div class="dp-card">
    <h1>Two-factor sign-in</h1>
    <p class="dp-muted">
      <?php if ($totp): ?>Enter the 6-digit code from your authenticator app.<?php else: ?>We emailed a 6-digit code to <?= e($acct['email']) ?>. It works for <?= DEV_CODE_MINUTES ?> minutes.<?php endif; ?>
    </p>
    <?php if ($error !== ''): ?><div class="dp-banner dp-bad" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if ($notice !== ''): ?><div class="dp-banner dp-ok" role="status"><?= e($notice) ?></div><?php endif; ?>
    <form class="dp-form" method="post" action="two-factor.php">
      <input type="hidden" name="next" value="<?= e($next) ?>">
      <label for="code">Code</label>
      <input type="text" id="code" name="code" class="dp-code-input" inputmode="numeric" autocomplete="one-time-code" maxlength="11" required autofocus>
      <div class="dp-actions">
        <button type="submit" class="dp-btn dp-btn-block">Verify and sign in</button>
      </div>
    </form>
    <?php if ($emailCodes): ?>
      <form method="post" action="two-factor.php" class="dp-or">
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <button type="submit" name="send_code" value="1" class="dp-link-btn"><?= $totp ? 'Email me a code instead' : 'Email me a new code' ?></button>
      </form>
    <?php endif; ?>
    <p class="dp-or">Lost your device? Enter one of your recovery codes instead (like ABCDE-23456).</p>
  </div>
</div>
<?php dev_page_end(); ?>
