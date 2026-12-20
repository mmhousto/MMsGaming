<?php
// Account settings: profile, password and two-factor sign-in.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_require_login($link);
$id = (int) $acct['id'];
$errors = [];
$action = (string) ($_POST['action'] ?? '');

/** Check the current password before a security change (counts toward the sign-in limit). */
$passwordOk = function (string $password) use ($link, $acct): bool {
    if (dev_login_blocked($link, $acct['email'])) {
        return false;
    }
    if (password_verify($password, $acct['password_hash'])) {
        return true;
    }
    rate_record($link, 'dev_login', $acct['email']);
    return false;
};
$done = function (string $msg, string $anchor = '') {
    dev_flash($msg);
    header('Location: settings.php' . ($anchor !== '' ? '#' . $anchor : ''));
    exit;
};
$wrongPassword = 'Your current password isn’t right (or there were too many tries; wait 15 minutes).';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $pw = (string) ($_POST['current_password'] ?? '');
    switch ($action) {
        case 'profile':
            $name = dev_line((string) ($_POST['name'] ?? ''), 100);
            $studio = dev_line((string) ($_POST['studio'] ?? ''), 100);
            if ($name === '') {
                $errors['name'] = 'Enter your name.';
                break;
            }
            db_query($link, 'UPDATE dev_accounts SET name = ?, studio = ? WHERE id = ?', [$name, $studio, $id]);
            $done('Profile saved.');
            break;

        case 'password':
            $new = (string) ($_POST['new_password'] ?? '');
            if (!$passwordOk($pw)) {
                $errors['pw_current'] = $wrongPassword;
            } elseif (($p = password_problem($new, strstr($acct['email'], '@', true) ?: '')) !== null) {
                $errors['new_password'] = $p;
            } elseif ($new !== (string) ($_POST['confirm_password'] ?? '')) {
                $errors['confirm_password'] = 'The passwords don’t match.';
            } else {
                dev_set_password($link, $id, $new);
                dev_security_notice($acct, 'The password for your MM\'s Gaming developer account was just changed. Other signed-in devices were signed out.');
                $done('Password changed. Other devices were signed out.', 'password');
            }
            break;

        case 'totp_start':
            $_SESSION['dev_totp_setup'] = dev_base32_encode(random_bytes(20));
            header('Location: settings.php#two-factor');
            exit;

        case 'totp_enable':
            $secret = (string) ($_SESSION['dev_totp_setup'] ?? '');
            $code = preg_replace('/\s+/', '', (string) ($_POST['code'] ?? '')) ?? '';
            if ($secret === '') {
                break;
            }
            if (!$passwordOk($pw)) {
                $errors['totp_current'] = $wrongPassword;
            } elseif (!preg_match('/^[0-9]{6}$/', $code) || ($step = dev_totp_match($secret, $code)) === null) {
                $errors['totp_code'] = 'That code isn’t right. Make sure your phone’s clock is set automatically and try the newest code.';
            } else {
                db_query($link, 'UPDATE dev_accounts SET totp_secret = ?, totp_enabled = 1, totp_last_step = ? WHERE id = ?', [dev_encrypt($secret), $step, $id]);
                unset($_SESSION['dev_totp_setup']);
                if (dev_recovery_codes_left($link, $id) === 0) {
                    $_SESSION['dev_new_codes'] = dev_new_recovery_codes($link, $id);
                }
                dev_security_notice($acct, 'Two-factor sign-in with an authenticator app was turned on for your MM\'s Gaming developer account.');
                $done('Authenticator app turned on. You’ll need a code from it each time you sign in.', 'two-factor');
            }
            break;

        case 'totp_cancel':
            unset($_SESSION['dev_totp_setup']);
            header('Location: settings.php#two-factor');
            exit;

        case 'totp_disable':
            if (!$passwordOk($pw)) {
                $errors['totp_off'] = $wrongPassword;
            } else {
                db_query($link, 'UPDATE dev_accounts SET totp_secret = NULL, totp_enabled = 0 WHERE id = ?', [$id]);
                if ((int) $acct['email_2fa'] !== 1) {
                    db_query($link, 'DELETE FROM dev_recovery_codes WHERE account_id = ?', [$id]);
                }
                dev_security_notice($acct, 'Two-factor sign-in with an authenticator app was turned off for your MM\'s Gaming developer account.');
                $done('Authenticator app turned off.', 'two-factor');
            }
            break;

        case 'email_on':
        case 'email_off':
            if (!$passwordOk($pw)) {
                $errors['email_2fa'] = $wrongPassword;
            } else {
                $on = $action === 'email_on' ? 1 : 0;
                db_query($link, 'UPDATE dev_accounts SET email_2fa = ? WHERE id = ?', [$on, $id]);
                if ($on && dev_recovery_codes_left($link, $id) === 0) {
                    $_SESSION['dev_new_codes'] = dev_new_recovery_codes($link, $id);
                } elseif (!$on && (int) $acct['totp_enabled'] !== 1) {
                    db_query($link, 'DELETE FROM dev_recovery_codes WHERE account_id = ?', [$id]);
                }
                dev_security_notice($acct, 'Two-factor sign-in with emailed codes was turned ' . ($on ? 'on' : 'off') . ' for your MM\'s Gaming developer account.');
                $done($on ? 'Emailed sign-in codes turned on.' : 'Emailed sign-in codes turned off.', 'two-factor');
            }
            break;

        case 'recovery':
            if (!dev_has_2fa($acct)) {
                break;
            }
            if (!$passwordOk($pw)) {
                $errors['recovery'] = $wrongPassword;
            } else {
                $_SESSION['dev_new_codes'] = dev_new_recovery_codes($link, $id);
                dev_security_notice($acct, 'New recovery codes were made for your MM\'s Gaming developer account. The old ones no longer work.');
                $done('New recovery codes made. The old ones no longer work.', 'recovery');
            }
            break;
    }
    $acct = dev_account($link, $id);
}

$setupSecret = (string) ($_SESSION['dev_totp_setup'] ?? '');
$newCodes = $_SESSION['dev_new_codes'] ?? null;
unset($_SESSION['dev_new_codes']);
$codesLeft = dev_recovery_codes_left($link, $id);
$totpOn = (int) $acct['totp_enabled'] === 1;
$emailOn = (int) $acct['email_2fa'] === 1;

$passwordField = function (string $errKey, string $idSuffix) use ($errors): string {
    return '<label for="cp-' . $idSuffix . '">Current password</label>'
        . '<input type="password" id="cp-' . $idSuffix . '" name="current_password" autocomplete="current-password" required' . dev_field_aria($errors, $errKey) . '>'
        . dev_field_error($errors, $errKey);
};

dev_page_start('Settings', ['account' => $acct, 'nav' => 'settings']);
?>
<div class="dp-mid">
  <h1>Settings</h1>
  <p class="dp-muted">Signed in as <?= e($acct['email']) ?>. To change your email address, contact <?= e(SITE_EMAIL) ?>.</p>

  <?php if ($newCodes): ?>
    <div class="dp-card" id="recovery-new" style="border-color: var(--magenta)">
      <h2>Save your recovery codes</h2>
      <p>If you lose your phone or can’t get to your email, each of these codes lets you sign in once. <strong>This is the only time they’re shown</strong>: print them or save them in a password manager.</p>
      <ul class="dp-codes"><?php foreach ($newCodes as $c): ?><li><?= e($c) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <section class="dp-card" id="two-factor" aria-labelledby="h-2fa">
    <h2 id="h-2fa">Two-factor sign-in</h2>
    <p class="dp-muted">After your password, you’ll also need a code. Turn on one or both.</p>

    <div class="dp-setting">
      <div><h3>Authenticator app</h3><p class="dp-muted dp-small" style="margin:0">Google Authenticator, Microsoft Authenticator, 1Password, Authy…</p></div>
      <span class="<?= $totpOn ? 'dp-on' : 'dp-off' ?>"><?= $totpOn ? 'On' : 'Off' ?></span>
    </div>
    <?php if ($totpOn): ?>
      <form class="dp-form" method="post" action="settings.php#two-factor">
        <input type="hidden" name="action" value="totp_disable">
        <?= $passwordField('totp_off', 'totp-off') ?>
        <div class="dp-actions"><button type="submit" class="dp-btn dp-btn-danger dp-btn-sm">Turn off authenticator app</button></div>
      </form>
    <?php elseif ($setupSecret !== ''): ?>
      <ol>
        <li>Scan this QR code with your authenticator app, or type in the key.</li>
        <li>Enter the 6-digit code the app shows, and your password.</li>
      </ol>
      <div class="dp-qr">
        <div class="dp-qr-box" data-qr="<?= e(dev_totp_uri($setupSecret, $acct['email'])) ?>" role="img" aria-label="QR code for your authenticator app"></div>
        <div><p class="dp-small dp-muted" style="margin:0 0 4px">Key</p><p class="dp-secret"><?= e(trim(chunk_split($setupSecret, 4, ' '))) ?></p></div>
      </div>
      <form class="dp-form" method="post" action="settings.php#two-factor">
        <input type="hidden" name="action" value="totp_enable">
        <label for="totp-code">6-digit code</label>
        <input type="text" id="totp-code" name="code" class="dp-code-input" inputmode="numeric" autocomplete="one-time-code" maxlength="7" required<?= dev_field_aria($errors, 'totp_code') ?>>
        <?= dev_field_error($errors, 'totp_code') ?>
        <?= $passwordField('totp_current', 'totp-on') ?>
        <div class="dp-actions">
          <button type="submit" class="dp-btn dp-btn-sm">Turn on</button>
          <button type="submit" class="dp-link-btn" form="totp-cancel">Cancel</button>
        </div>
      </form>
      <form id="totp-cancel" method="post" action="settings.php#two-factor"><input type="hidden" name="action" value="totp_cancel"></form>
    <?php else: ?>
      <form method="post" action="settings.php#two-factor" style="margin-top:10px">
        <input type="hidden" name="action" value="totp_start">
        <button type="submit" class="dp-btn dp-btn-sm">Set up authenticator app</button>
      </form>
    <?php endif; ?>

    <hr style="border:0;border-top:1px solid var(--line);margin:22px 0">
    <div class="dp-setting">
      <div><h3>Emailed codes</h3><p class="dp-muted dp-small" style="margin:0">We email you a code each time you sign in.</p></div>
      <span class="<?= $emailOn ? 'dp-on' : 'dp-off' ?>"><?= $emailOn ? 'On' : 'Off' ?></span>
    </div>
    <form class="dp-form" method="post" action="settings.php#two-factor">
      <input type="hidden" name="action" value="<?= $emailOn ? 'email_off' : 'email_on' ?>">
      <?= $passwordField('email_2fa', 'email') ?>
      <div class="dp-actions"><button type="submit" class="dp-btn dp-btn-sm<?= $emailOn ? ' dp-btn-danger' : '' ?>"><?= $emailOn ? 'Turn off emailed codes' : 'Turn on emailed codes' ?></button></div>
    </form>

    <?php if (dev_has_2fa($acct)): ?>
      <hr style="border:0;border-top:1px solid var(--line);margin:22px 0">
      <div id="recovery">
        <div class="dp-setting">
          <div><h3>Recovery codes</h3><p class="dp-muted dp-small" style="margin:0">For when you can’t get a code. Each works once.</p></div>
          <span class="<?= $codesLeft > 2 ? 'dp-on' : 'dp-off' ?>"><?= $codesLeft ?> left</span>
        </div>
        <form class="dp-form" method="post" action="settings.php#recovery">
          <input type="hidden" name="action" value="recovery">
          <?= $passwordField('recovery', 'recovery') ?>
          <div class="dp-actions"><button type="submit" class="dp-btn dp-btn-ghost dp-btn-sm">Make new recovery codes</button></div>
        </form>
      </div>
    <?php endif; ?>
  </section>

  <section class="dp-card" id="password" aria-labelledby="h-pw">
    <h2 id="h-pw">Password</h2>
    <form class="dp-form" method="post" action="settings.php#password">
      <input type="hidden" name="action" value="password">
      <?= $passwordField('pw_current', 'pw') ?>
      <div class="dp-row">
        <div>
          <label for="new_password">New password</label>
          <input type="password" id="new_password" name="new_password" autocomplete="new-password" maxlength="72" required<?= dev_field_aria($errors, 'new_password') ?>>
          <?= dev_field_error($errors, 'new_password') ?>
        </div>
        <div>
          <label for="confirm_password">Confirm new password</label>
          <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" maxlength="72" required<?= dev_field_aria($errors, 'confirm_password') ?>>
          <?= dev_field_error($errors, 'confirm_password') ?>
        </div>
      </div>
      <div class="dp-actions"><button type="submit" class="dp-btn dp-btn-sm">Change password</button></div>
    </form>
  </section>

  <section class="dp-card" id="profile" aria-labelledby="h-profile">
    <h2 id="h-profile">Profile</h2>
    <form class="dp-form" method="post" action="settings.php#profile">
      <input type="hidden" name="action" value="profile">
      <div class="dp-row">
        <div>
          <label for="name">Your name</label>
          <input type="text" id="name" name="name" autocomplete="name" maxlength="100" required value="<?= e($acct['name']) ?>"<?= dev_field_aria($errors, 'name') ?>>
          <?= dev_field_error($errors, 'name') ?>
        </div>
        <div>
          <label for="studio">Studio</label>
          <input type="text" id="studio" name="studio" autocomplete="organization" maxlength="100" value="<?= e($acct['studio']) ?>">
        </div>
      </div>
      <div class="dp-actions"><button type="submit" class="dp-btn dp-btn-sm">Save profile</button></div>
    </form>
  </section>
</div>
<?php dev_page_end($setupSecret !== '' ? ['js/qrcode.js', 'js/portal.js'] : []); ?>
