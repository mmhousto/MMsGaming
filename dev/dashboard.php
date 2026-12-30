<?php
// A developer's orders.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_require_login($link);
$orders = dev_orders_for($link, (int) $acct['id']);

dev_page_start('My orders', ['account' => $acct, 'nav' => 'orders']);
?>
<div class="dp-head">
  <div>
    <h1>My orders</h1>
    <p class="dp-muted" style="margin:0">Hi <?= e($acct['name']) ?><?= $acct['studio'] !== '' ? ' (' . e($acct['studio']) . ')' : '' ?>.</p>
  </div>
  <?php if (dev_is_verified($acct)): ?><a class="dp-btn" href="order-new.php">New order</a><?php endif; ?>
</div>

<?php if (!dev_has_2fa($acct)): ?>
  <div class="dp-banner dp-warn">Protect your account: <a href="settings.php#two-factor">turn on two-factor sign-in</a>.</div>
<?php endif; ?>

<?php if (!$orders): ?>
  <div class="dp-card dp-empty">
    <h2>No orders yet</h2>
    <p class="dp-muted">Pick a service to get your game in front of players, or order a one-page website for your business.</p>
    <p><a class="dp-btn" href="<?= dev_is_verified($acct) ? 'order-new.php' : './#services' ?>">See services</a><?php if (dev_is_verified($acct)): ?> <a class="dp-btn dp-btn-ghost" href="order-new.php?service=<?= e(DEV_WEBSITE) ?>">Order a website</a><?php endif; ?></p>
  </div>
<?php else: ?>
  <table class="dp-table">
    <thead><tr><th>Order</th><th>Service</th><th>For</th><th>Date</th><th>Price</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): $svc = dev_service($o['service']); ?>
      <tr>
        <td data-label="Order"><a href="order.php?ref=<?= e($o['ref']) ?>"><strong><?= e($o['ref']) ?></strong></a></td>
        <td data-label="Service"><?= e($svc ? $svc['name'] : $o['service']) ?></td>
        <td data-label="For"><?= e($o['game_title']) ?></td>
        <td data-label="Date"><?= e(dev_order_dates($o)) ?></td>
        <td data-label="Price"><?= $o['amount'] !== null ? e(dev_money($o['amount'])) : '<span class="dp-muted">Quote</span>' ?></td>
        <td data-label="Status"><?= dev_badge($o['status']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php dev_page_end(); ?>
