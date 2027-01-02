<?php
/*
 * Page frame for the developer portal (dev/). Styles: dev/css/portal.css.
 * Pages call dev_page_start() and dev_page_end(). Links are relative, so the
 * portal works at dev.mms-gaming.com and, for the tests, at /dev/.
 */

/** Security headers for every portal page. */
function dev_headers(bool $private): void
{
    header('X-Frame-Options: DENY');
    header("Content-Security-Policy: frame-ancestors 'none'; base-uri 'self'; form-action 'self' https://www.paypal.com");
    header('Referrer-Policy: same-origin');
    header('X-Content-Type-Options: nosniff');
    if ($private) {
        header('Cache-Control: no-store');
    }
}

/** Send visitors who aren't signed in to the sign-in page. Returns the account. */
function dev_require_login(mysqli $link): array
{
    $acct = dev_current($link);
    if ($acct === null) {
        $here = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'dashboard.php'));
        $query = (string) ($_SERVER['QUERY_STRING'] ?? '');
        header('Location: login.php?next=' . rawurlencode($here . ($query !== '' ? '?' . $query : '')));
        exit;
    }
    return $acct;
}

/** A "next" page after signing in: only a page in the portal itself. */
function dev_safe_next(string $next): string
{
    return preg_match('#^[a-z0-9-]+\.php(\?[A-Za-z0-9=&%_.-]*)?$#', $next) ? $next : 'dashboard.php';
}

function dev_flash(string $msg, string $kind = 'ok'): void
{
    $_SESSION['dev_flash'] = [$kind, $msg];
}

/**
 * Start a page. $opts: description, canonical (path), index (true lets search
 * engines index it), nav (current nav item), account (signed-in developer),
 * head (extra tags for the <head>, already escaped).
 */
function dev_page_start(string $title, array $opts = []): void
{
    $acct = $opts['account'] ?? null;
    $index = !empty($opts['index']);
    dev_headers(!$index);
    $nav = $opts['nav'] ?? '';
    $desc = $opts['description'] ?? 'Order indie game marketing, publishing and Unity development from MM’s Gaming Community.';
    $flash = $_SESSION['dev_flash'] ?? null;
    unset($_SESSION['dev_flash']);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · MM’s Gaming Developer Portal</title>
  <meta name="description" content="<?= e($desc) ?>">
  <?php if ($index): ?>
  <link rel="canonical" href="<?= e(DEV_URL . ($opts['canonical'] ?? '/')) ?>">
  <?php else: ?>
  <meta name="robots" content="noindex, nofollow">
  <link rel="canonical" href="<?= e(DEV_URL . '/' . basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''))) ?>">
  <?php endif; ?>
  <meta property="og:title" content="<?= e($title) ?> · MM’s Gaming Developer Portal">
  <meta property="og:image" content="<?= e(SITE_URL . SITE_DEFAULT_IMAGE) ?>">
  <link rel="icon" type="image/png" href="img/favicon.png">
  <link rel="stylesheet" href="<?= e(dev_asset(__DIR__ . '/../dev', 'css/portal.css')) ?>">
  <?= $opts['head'] ?? '' ?>
</head>
<body>
  <a class="dp-skip" href="#main">Skip to content</a>
  <header class="dp-top">
    <div class="dp-top-in">
      <a class="dp-brand" href="./">
        <picture><source srcset="img/logo.webp" type="image/webp"><img src="img/logo.png" alt="MM’s Gaming Community" width="720" height="284"></picture>
        <span class="dp-brand-tag">Developer Portal</span>
      </a>
      <nav class="dp-nav" aria-label="Portal">
        <a href="./#services"<?= $nav === 'services' ? ' aria-current="page"' : '' ?>>Services</a>
        <a href="build-check"<?= $nav === 'build-check' ? ' aria-current="page"' : '' ?>>Free build check</a>
        <a href="downloads"<?= $nav === 'products' ? ' aria-current="page"' : '' ?>>Downloads</a>
        <?php if ($acct): ?>
          <a href="dashboard.php"<?= $nav === 'orders' ? ' aria-current="page"' : '' ?>>My orders</a>
          <a href="settings.php"<?= $nav === 'settings' ? ' aria-current="page"' : '' ?>>Settings</a>
          <?php if (dev_is_admin($acct)): ?><a href="admin.php"<?= $nav === 'admin' ? ' aria-current="page"' : '' ?>>Admin</a><?php endif; ?>
          <form method="post" action="logout.php" class="dp-inline"><button type="submit" class="dp-link-btn">Sign out</button></form>
        <?php else: ?>
          <a href="login.php"<?= $nav === 'login' ? ' aria-current="page"' : '' ?>>Sign in</a>
          <a class="dp-btn dp-btn-sm" href="register.php">Create account</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main id="main" class="dp-main">
    <?php if ($acct && !dev_is_verified($acct)): ?>
      <div class="dp-banner dp-warn" role="status">
        <strong>Confirm your email to start ordering.</strong> We sent a link to <?= e($acct['email']) ?>.
        <form method="post" action="resend.php" class="dp-inline"><button type="submit" class="dp-link-btn">Send it again</button></form>
      </div>
    <?php endif; ?>
    <?php if ($flash): ?>
      <div class="dp-banner dp-<?= e($flash[0]) ?>" role="status"><?= e($flash[1]) ?></div>
    <?php endif; ?>
<?php
}

function dev_page_end(array $scripts = []): void
{
    ?>
  </main>
<?php
    // The main site's footer, with its links pointing at mms-gaming.com.
    $footerBase = SITE_URL;
    $footerAssets = ''; // dev/css/site-footer.css and dev/Icons: copies, so nothing waits on the main site
    include __DIR__ . '/footer.php';
    ?>
  <?php foreach ($scripts as $src): ?>
  <script src="<?= e(dev_asset(__DIR__ . '/../dev', $src)) ?>" defer></script>
  <?php endforeach; ?>
</body>
</html>
<?php
}

/** A form field's error message, if any. */
function dev_field_error(array $errors, string $field): string
{
    return isset($errors[$field]) ? '<p class="dp-err" id="err-' . e($field) . '">' . e($errors[$field]) . '</p>' : '';
}

/** aria attributes for a field that may have an error. */
function dev_field_aria(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' aria-invalid="true" aria-describedby="err-' . e($field) . '"' : '';
}

/** A status badge. */
function dev_badge(string $status): string
{
    return '<span class="dp-badge dp-s-' . e($status) . '">' . e(dev_status_label($status)) . '</span>';
}
