<?php
/*
 * Downloads for sale (dev.mms-gaming.com/downloads). Products: DEV_PRODUCTS in
 * lib/devportal.php. Buying makes an order, and dev/order.php takes the payment.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_current($link);
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $acct = dev_require_login($link);
    $key = is_string($_POST['buy'] ?? null) ? $_POST['buy'] : '';
    if (!dev_is_product($key) || dev_product_path($key) === null) {
        dev_flash('This download isn’t for sale right now.', 'bad');
    } elseif (($_POST['us'] ?? '') !== '1') {
        // Sales tax and VAT on downloads differ by country, and this site collects neither.
        dev_flash('We can only sell downloads to buyers in the United States right now. If that’s you, tick the box and try again.', 'bad');
    } elseif (!dev_is_verified($acct)) {
        dev_flash('Please confirm your email address first, so we can send you the download.', 'bad');
    } elseif (rate_count($link, 'dev_order', (string) $acct['id'], null, 3600) >= 10) {
        dev_flash('You’ve placed a lot of orders in the last hour. Please wait a little and try again.', 'bad');
    } else {
        rate_record($link, 'dev_order', (string) $acct['id']);
        $order = dev_order_product($link, $acct, $key);
        header('Location: order.php?ref=' . rawurlencode($order['ref']));
        exit;
    }
    header('Location: products.php');
    exit;
}

$title = 'Downloads for game developers and teachers';
$description = 'Game Build Preflight checks game builds before you upload them. The Unity C# Quiz Bank gives teachers 100 questions in four versions each. Pay once, download right away.';
$ld = [];
foreach (DEV_PRODUCTS as $key => $p) {
    $ld[] = ['@type' => 'Product', 'name' => $p['name'], 'description' => $p['summary'], 'url' => DEV_URL . '/downloads#' . $key,
        'offers' => ['@type' => 'Offer', 'price' => $p['price'], 'priceCurrency' => DEV_CURRENCY, 'eligibleRegion' => 'US',
            'availability' => 'https://schema.org/' . (dev_product_path($key) !== null ? 'InStock' : 'PreOrder')]];
}
dev_page_start($title, [
    'account' => $acct, 'index' => true, 'canonical' => '/downloads', 'nav' => 'products', 'description' => $description,
    'head' => seo_json_ld(['@context' => 'https://schema.org', '@graph' => $ld]) . "\n",
]);
?>
<section class="dp-hero">
  <h1>Downloads</h1>
  <p>Pay once with PayPal and download right away. Updates are free. For buyers in the United States only, for now.</p>
</section>
<div class="dp-services dp-services-2 dp-products">
  <?php foreach (DEV_PRODUCTS as $key => $p): $ready = dev_product_path($key) !== null; ?>
    <article class="dp-service" id="<?= e($key) ?>">
      <span class="dp-group"><?= e($p['for']) ?></span>
      <h2><?= e($p['name']) ?></h2>
      <div class="dp-price"><?= e(dev_money($p['price'])) ?></div>
      <p><?= e($p['summary']) ?></p>
      <ul class="bc-list"><?php foreach ($p['points'] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?></ul>
      <p class="dp-small"><?= e($p['needs_text']) ?></p>
      <?php if ($key === 'build-preflight'): ?><p class="dp-service-more"><a href="build-check">Try the free version in your browser</a></p><?php endif; ?>
      <?php if (!$ready): ?>
        <p class="dp-badge dp-s-scheduled">Coming soon</p>
      <?php elseif ($acct): ?>
        <form method="post" action="products.php"><label class="dp-check"><input type="checkbox" name="us" value="1" required> I’m buying from the United States</label><button type="submit" name="buy" value="<?= e($key) ?>" class="dp-btn dp-btn-block">Buy <?= e($p['name']) ?></button></form>
      <?php else: ?>
        <a class="dp-btn dp-btn-block" href="register.php?service=<?= e($key) ?>">Buy <?= e($p['name']) ?></a>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
</div>
<?php dev_page_end(); ?>
