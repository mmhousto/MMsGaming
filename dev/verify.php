<?php
// The link in the "confirm your email" message lands here.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$ok = dev_confirm_email($link, (string) ($_GET['s'] ?? ''), (string) ($_GET['v'] ?? ''));
$acct = dev_current($link);
// Someone who came to order a website carries on there (set by register.php).
$next = isset($_SESSION['dev_next']) ? dev_safe_next((string) $_SESSION['dev_next']) : null;
if ($ok) {
    unset($_SESSION['dev_next']);
}

dev_page_start($ok ? 'Email confirmed' : 'Link not valid', ['account' => $acct]);
?>
<div class="dp-narrow">
  <div class="dp-card">
    <?php if ($ok): ?>
      <h1>Email confirmed</h1>
      <p>Thanks! Your account is ready. You can now place orders.</p>
      <p><a class="dp-btn" href="<?= $acct ? e($next ?? 'order-new.php') : 'login.php' . ($next !== null ? '?next=' . e(rawurlencode($next)) : '') ?>"><?= $acct ? 'Start an order' : 'Sign in' ?></a></p>
      <p class="dp-muted dp-small">Tip: turn on two-factor sign-in in Settings to keep your account safe.</p>
    <?php else: ?>
      <h1>This link isn’t valid</h1>
      <p>It may have expired, been used already, or a newer link was sent. Sign in and ask for a new one.</p>
      <p><a class="dp-btn" href="<?= $acct ? 'dashboard.php' : 'login.php' ?>"><?= $acct ? 'My orders' : 'Sign in' ?></a></p>
    <?php endif; ?>
  </div>
</div>
<?php dev_page_end(); ?>
