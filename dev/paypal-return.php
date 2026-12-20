<?php
/*
 * PayPal's auto-return lands here after a payment. Coming back here does NOT
 * mark anything paid (anyone can open this address): orders are marked paid
 * only by PayPal's confirmed payment notice (paypal-ipn.php).
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$ref = (string) ($_GET['ref'] ?? '');
if (preg_match('/^MMSG-[A-Z0-9]{6}$/', $ref) && dev_current($link)) {
    header('Location: order.php?ref=' . rawurlencode($ref) . '&returned=1');
    exit;
}
dev_page_start('Thanks for your order', ['account' => dev_current($link)]);
?>
<div class="dp-narrow">
  <div class="dp-card">
    <h1>Thanks for your order!</h1>
    <p>PayPal is confirming your payment. Once it does, we’ll email you a confirmation and start on your order within 24 hours.</p>
    <p><a class="dp-btn" href="dashboard.php">Track your order</a></p>
  </div>
</div>
<?php dev_page_end(); ?>
