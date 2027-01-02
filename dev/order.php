<?php
// One order: where it's at, what was sent, and the PayPal button while it's unpaid.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_require_login($link);
$order = dev_order_by_ref($link, (string) ($_GET['ref'] ?? $_POST['ref'] ?? ''));
if (!$order || ((int) $order['account_id'] !== (int) $acct['id'] && !dev_is_admin($acct))) {
    http_response_code(404);
    dev_page_start('Order not found', ['account' => $acct, 'nav' => 'orders']);
    echo '<div class="dp-narrow"><div class="dp-card"><h1>Order not found</h1><p><a href="dashboard.php">Back to my orders</a></p></div></div>';
    dev_page_end();
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['cancel']) && (int) $order['account_id'] === (int) $acct['id']) {
    if (dev_cancel_order($link, $order)) {
        dev_flash('Order ' . $order['ref'] . ' is cancelled.');
    }
    header('Location: order.php?ref=' . rawurlencode($order['ref']));
    exit;
}

$svc = dev_service($order['service']);
$words = dev_order_words($order['service']);
$website = dev_is_website($order['service']);
$product = dev_is_product($order['service']);
$events = dev_order_events($link, (int) $order['id']);
$trailers = array_filter(explode("\n", (string) $order['trailer_urls']));
$status = $order['status'];

// The steps every paid order goes through, for the progress list.
$steps = [
    'paid' => ['Paid', 'Payment confirmed by PayPal'],
    'in_progress' => ['In progress', $website ? 'We’re building your page' : 'We’re preparing your posts'],
    'scheduled' => ['Scheduled', $website ? 'Approved and about to launch' : 'Ready to go on your date'],
    'live' => ['Live', 'Out in the world'],
    'completed' => ['Completed', 'All done'],
];
$stepKeys = array_keys($steps);
$nowIndex = array_search($status, $stepKeys, true);
$paypalReady = defined('PAYPAL_RECEIVER') && trim((string) PAYPAL_RECEIVER) !== '';

dev_page_start('Order ' . $order['ref'], ['account' => $acct, 'nav' => 'orders']);
?>
<div class="dp-head">
  <div>
    <p class="dp-muted" style="margin:0"><a href="dashboard.php">My orders</a> /</p>
    <h1><?= e($svc ? $svc['name'] : $order['service']) ?><?= $product ? '' : ' · ' . e($order['game_title']) ?></h1>
    <p class="dp-muted" style="margin:4px 0 0">Order <?= e($order['ref']) ?> · placed <?= e(dev_date_label(substr($order['created_at'], 0, 10))) ?></p>
  </div>
  <?= dev_badge($status) ?>
</div>

<div class="dp-order">
  <div>
    <?php if ($status === 'awaiting_payment' && !empty($_GET['returned'])): ?>
      <div class="dp-banner dp-ok" role="status">Thanks! PayPal is confirming your payment. This page updates as soon as it does, and we’ll email you.</div>
    <?php endif; ?>
    <div class="dp-card">
      <h2>Details</h2>
      <dl class="dp-dl">
        <dt><?= $product ? 'Product' : 'Service' ?></dt><dd><?= e($svc ? $svc['name'] : $order['service']) ?></dd>
        <dt>Price</dt><dd><?= $order['amount'] !== null ? e(dev_money($order['amount'])) : 'We’ll send you a quote' ?></dd>
        <dt><?= e($words['date']) ?></dt><dd><?= e(dev_order_dates($order)) ?></dd>
        <dt><?= e($words['subject']) ?></dt><dd><?= e($order['game_title']) ?><?php if ($order['game_url'] !== ''): ?> · <a href="<?= e($order['game_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e(lcfirst($words['link'])) ?></a><?php endif; ?></dd>
        <?php if ($order['press_kit_url'] !== ''): ?><dt><?= e($words['kit']) ?></dt><dd><a href="<?= e($order['press_kit_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($order['press_kit_url']) ?></a></dd><?php endif; ?>
        <?php if ($order['press_kit_name'] !== ''): ?><dt><?= e($words['kit']) ?> file</dt><dd><?= e($order['press_kit_name']) ?></dd><?php endif; ?>
        <?php foreach ($trailers as $i => $t): ?><dt><?= $i === 0 ? 'Trailers' : '' ?></dt><dd><a href="<?= e($t) ?>" target="_blank" rel="noopener noreferrer"><?= e($t) ?></a></dd><?php endforeach; ?>
        <?php if ($order['details'] !== ''): ?><dt>Notes</dt><dd style="white-space:pre-wrap"><?= e($order['details']) ?></dd><?php endif; ?>
      </dl>
    </div>
    <div class="dp-card">
      <h2>History</h2>
      <ul class="dp-history">
        <?php foreach (array_reverse($events) as $ev): ?>
          <li><time datetime="<?= e($ev['created_at']) ?>"><?= e(date('M j, Y g:i a', strtotime($ev['created_at']))) ?></time><strong><?= e(dev_status_label($ev['status'])) ?></strong><?= $ev['note'] !== '' ? ' · ' . e($ev['note']) : '' ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <aside>
    <?php if ($status === 'awaiting_payment'): ?>
      <div class="dp-card dp-pay">
        <h2>Pay for your order</h2>
        <div class="dp-price"><?= e(dev_money($order['amount'])) ?></div>
        <p class="dp-muted dp-small">PayPal, Venmo, debit or credit card. <?= $product ? 'Your download is ready as soon as PayPal confirms the payment.' : 'Work starts once PayPal confirms the payment.' ?></p>
        <?php if ($paypalReady): ?>
          <form method="post" action="https://www.paypal.com/cgi-bin/webscr">
            <?php foreach (dev_paypal_fields($order) as $k => $v): ?>
              <input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>">
            <?php endforeach; ?>
            <button type="submit" class="dp-btn dp-paypal dp-btn-block">Pay with PayPal</button>
          </form>
        <?php else: ?>
          <p class="dp-banner dp-warn">Online payment isn’t available right now. Please email <?= e(SITE_EMAIL) ?>.</p>
        <?php endif; ?>
        <form method="post" action="order.php" style="margin-top:14px">
          <input type="hidden" name="ref" value="<?= e($order['ref']) ?>">
          <button type="submit" name="cancel" value="1" class="dp-link-btn">Cancel this order</button>
        </form>
      </div>
    <?php elseif ($status === 'quote_requested'): ?>
      <div class="dp-card">
        <h2>Quote on the way</h2>
        <p>We’ll email you a price within 1–2 business days. You can pay for it here once it arrives.</p>
        <form method="post" action="order.php">
          <input type="hidden" name="ref" value="<?= e($order['ref']) ?>">
          <button type="submit" name="cancel" value="1" class="dp-link-btn">Withdraw this request</button>
        </form>
      </div>
    <?php endif; ?>
    <?php if ($product && dev_can_download($order)): ?>
      <div class="dp-card dp-pay">
        <h2>Your download</h2>
        <?php if (dev_product_path($order['service']) !== null): ?>
          <p><a class="dp-btn dp-btn-block" href="product-download.php?ref=<?= e($order['ref']) ?>">Download <?= e($svc['name']) ?></a></p>
          <p class="dp-muted dp-small">You can come back for it any time, and you always get the newest version.</p>
        <?php else: ?>
          <p>We are updating this file. Please try again in an hour, or email <?= e(SITE_EMAIL) ?>.</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <?php if (!$product && ($nowIndex !== false || $status === 'refunded' || $order['paid_at'] !== null)): ?>
      <div class="dp-card">
        <h2>Progress</h2>
        <ol class="dp-progress">
          <?php foreach ($steps as $key => [$label, $hint]): $i = array_search($key, $stepKeys, true); ?>
            <li class="<?= $nowIndex !== false && $i < $nowIndex ? 'is-done' : ($i === $nowIndex ? 'is-now' : '') ?>"><strong><?= e($label) ?></strong><span><?= e($hint) ?></span></li>
          <?php endforeach; ?>
        </ol>
      </div>
    <?php endif; ?>
    <div class="dp-card dp-small">
      <p style="margin:0">Questions about this order? Email <a href="mailto:<?= e(SITE_EMAIL) ?>?subject=<?= rawurlencode('Order ' . $order['ref']) ?>"><?= e(SITE_EMAIL) ?></a> with your order number.</p>
    </div>
  </aside>
</div>
<?php dev_page_end(); ?>
