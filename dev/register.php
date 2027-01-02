<?php
// Create a developer account. The email must be confirmed before ordering.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

// "Order" buttons link here with the service: websites get their own
// wording, and signing in later goes straight to the website order form.
$service = $_POST['service'] ?? $_GET['service'] ?? '';
$website = is_string($service) && dev_is_website($service);
$product = is_string($service) && dev_is_product($service);
$orderPage = $website ? 'order-new.php?service=' . $service : ($product ? 'products.php' : '');
if (dev_current($link)) {
    header('Location: ' . ($orderPage !== '' ? $orderPage : 'dashboard.php'));
    exit;
}

$errors = [];
$done = false;
$in = ['name' => '', 'studio' => '', 'email' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $in['name'] = dev_line((string) ($_POST['name'] ?? ''), 100);
    $in['studio'] = dev_line((string) ($_POST['studio'] ?? ''), 100);
    $in['email'] = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ((string) ($_POST['website'] ?? '') !== '') {
        $done = true; // a bot filled in the hidden field: pretend it worked
    } elseif (rate_count($link, 'dev_register', null, client_ip(), 3600) >= 5) {
        $errors['form'] = 'Too many sign-ups from your network. Please try again in an hour.';
    } else {
        if ($in['name'] === '') {
            $errors['name'] = 'Enter your name.';
        }
        if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL) || strlen($in['email']) > 255) {
            $errors['email'] = 'Enter a valid email address.';
        }
        $problem = password_problem($password, strstr($in['email'], '@', true) ?: '');
        if ($problem !== null) {
            $errors['password'] = $problem;
        } elseif ($password !== (string) ($_POST['confirm_password'] ?? '')) {
            $errors['confirm_password'] = 'The passwords don’t match.';
        }
        if (empty($_POST['terms'])) {
            $errors['terms'] = 'Please accept the terms to create an account.';
        }
        if (!$errors) {
            rate_record($link, 'dev_register', client_ip());
            [, $err] = dev_register($link, $in['name'], $in['studio'], $in['email'], $password);
            if ($err !== null) {
                $errors['form'] = $err;
            } else {
                $done = true;
                if ($orderPage !== '') {
                    $_SESSION['dev_next'] = $orderPage;
                }
            }
        }
    }
}

dev_page_start($website ? 'Create your account' : 'Create a developer account', ['nav' => 'register']);
?>
<div class="dp-narrow">
  <?php if ($done): ?>
    <div class="dp-card">
      <h1>Check your email</h1>
      <p>We sent a link to <strong><?= e($in['email']) ?></strong>. Click it to confirm your email address, then sign in to place your first order.</p>
      <p class="dp-muted dp-small">The link works for <?= DEV_LINK_HOURS ?> hours. No email? Check your spam folder, or sign in and ask for a new link.</p>
      <p><a class="dp-btn" href="login.php<?= $orderPage !== '' ? '?next=' . e(rawurlencode($orderPage)) : '' ?>">Sign in</a></p>
    </div>
  <?php else: ?>
    <div class="dp-card">
      <h1><?= $orderPage !== '' ? 'Create your account' : 'Create a developer account' ?></h1>
      <p class="dp-muted"><?= $product ? 'Step 1 of 2: your account, so you can get your download again whenever you need it.' : ($website ? 'Step 1 of 2: your account, so you can order your website and follow its progress.' : 'Order marketing, publishing and development for your game, and track every order.') ?></p>
      <?php if (isset($errors['form'])): ?><div class="dp-banner dp-bad" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>
      <form class="dp-form" method="post" action="register.php" novalidate>
        <?php if ($orderPage !== ''): ?><input type="hidden" name="service" value="<?= e($service) ?>"><?php endif; ?>
        <label for="name">Your name</label>
        <input type="text" id="name" name="name" autocomplete="name" maxlength="100" required value="<?= e($in['name']) ?>"<?= dev_field_aria($errors, 'name') ?>>
        <?= dev_field_error($errors, 'name') ?>

        <label for="studio"><?= $website ? 'Business or studio name' : 'Studio' ?> <span class="dp-hint">Optional</span></label>
        <input type="text" id="studio" name="studio" autocomplete="organization" maxlength="100" value="<?= e($in['studio']) ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" maxlength="255" required value="<?= e($in['email']) ?>"<?= dev_field_aria($errors, 'email') ?>>
        <?= dev_field_error($errors, 'email') ?>

        <label for="password">Password <span class="dp-hint">At least <?= PASSWORD_MIN_LENGTH ?> characters</span></label>
        <input type="password" id="password" name="password" autocomplete="new-password" minlength="<?= PASSWORD_MIN_LENGTH ?>" maxlength="72" required<?= dev_field_aria($errors, 'password') ?>>
        <?= dev_field_error($errors, 'password') ?>

        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" maxlength="72" required<?= dev_field_aria($errors, 'confirm_password') ?>>
        <?= dev_field_error($errors, 'confirm_password') ?>

        <div class="dp-hp" aria-hidden="true"><label for="website">Website</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>

        <label class="dp-check"><input type="checkbox" name="terms" value="1"<?= dev_field_aria($errors, 'terms') ?>>
          <span>I accept the <a href="<?= e(SITE_URL) ?>/terms.html" target="_blank" rel="noopener">terms</a> and <a href="<?= e(SITE_URL) ?>/privacyPolicy.html" target="_blank" rel="noopener">privacy policy</a>.</span></label>
        <?= dev_field_error($errors, 'terms') ?>

        <div class="dp-actions">
          <button type="submit" class="dp-btn dp-btn-block">Create account</button>
        </div>
      </form>
      <p class="dp-or">Already have an account? <a href="login.php<?= $orderPage !== '' ? '?next=' . e(rawurlencode($orderPage)) : '' ?>">Sign in</a></p>
    </div>
  <?php endif; ?>
</div>
<?php dev_page_end(); ?>
