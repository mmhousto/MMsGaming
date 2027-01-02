<?php
// Developer portal home: what developers can order and how it works.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

// AI agents that ask for Markdown get the portal's summary (llms.txt) instead of the page.
if (preg_match('#\btext/markdown\b#i', $_SERVER['HTTP_ACCEPT'] ?? '')) {
    $llmsMarkdown = true;
    require __DIR__ . '/llms.php';
    exit;
}
// Point agents at the Markdown version and the other machine-readable resources.
header('Link: ' . implode(', ', [
    '<' . DEV_URL . '/llms.txt>; rel="alternate"; type="text/markdown"; title="llms.txt"',
    '<' . DEV_URL . '/.well-known/mcp/server-card.json>; rel="service-desc"; type="application/json"',
    '<' . DEV_URL . '/sitemap.xml>; rel="sitemap"; type="application/xml"',
]));
header('Vary: Accept', false);

$acct = dev_current($link);
$orderHref = function (string $key) use ($acct): string {
    return $acct ? 'order-new.php?service=' . $key : 'register.php?service=' . $key;
};

$title = 'Order indie game marketing, publishing and development';
$description = 'Order Spotlight blog posts, X post campaigns, publishing and Unity development for your indie game from MM’s Gaming Community. Pay with PayPal and track every order.';
dev_page_start($title, [
    'account' => $acct, 'index' => true, 'canonical' => '/', 'nav' => 'services',
    'description' => $description,
    'head' => '<link rel="alternate" type="text/markdown" href="' . e(DEV_URL) . '/llms.txt" title="llms.txt">' . "\n  "
        . dev_home_json_ld($title, $description) . "\n",
]);
?>
<section class="dp-hero">
  <h1>Get your indie game in front of players</h1>
  <p>Order marketing, publishing and Unity development from MM’s Gaming Community. Send your press kit and trailer, pick your go-live date, pay with PayPal and track every step here.</p>
  <div class="dp-cta">
    <?php if ($acct): ?>
      <a class="dp-btn" href="order-new.php">Start a new order</a>
      <a class="dp-btn dp-btn-ghost" href="dashboard.php">My orders</a>
    <?php else: ?>
      <a class="dp-btn" href="register.php">Create a developer account</a>
      <a class="dp-btn dp-btn-ghost" href="login.php">Sign in</a>
    <?php endif; ?>
  </div>
</section>

<ol class="dp-steps" aria-label="How it works">
  <li><h3>Send your game</h3><p>Your press kit, gameplay trailers and the date you want to go live.</p></li>
  <li><h3>Pay with PayPal</h3><p>PayPal, debit or credit card. You get a confirmation email right away.</p></li>
  <li><h3>We get to work</h3><p>We start within 24 hours. Most orders take 24–72 hours.</p></li>
  <li><h3>Go live</h3><p>Your posts go live on your date. Track every step in your portal.</p></li>
</ol>

<h2 class="dp-section-title" id="services">Marketing</h2>
<p class="dp-section-sub">Order and pay online. Choose a go-live date at least <?= DEV_LEAD_DAYS ?> days away.</p>
<div class="dp-services">
  <?php foreach (DEV_SERVICES as $key => $svc): if (empty($svc['featured'])) { continue; } ?>
    <article class="dp-service<?= !empty($svc['popular']) ? ' is-popular' : '' ?>">
      <?php if (!empty($svc['popular'])): ?><span class="dp-flag">Most popular</span><?php endif; ?>
      <span class="dp-group"><?= e($svc['group']) ?></span>
      <h3><?= e($svc['name']) ?></h3>
      <div class="dp-price"><?= e(dev_money($svc['price'])) ?></div>
      <p><?= e($svc['summary']) ?></p>
      <a class="dp-btn dp-btn-block" href="<?= e($orderHref($key)) ?>">Order <?= e($svc['name']) ?></a>
    </article>
  <?php endforeach; ?>
</div>

<h3 class="dp-more-title">More marketing services</h3>
<div class="dp-more">
  <?php foreach (DEV_SERVICES as $key => $svc): if (!empty($svc['featured']) || $svc['price'] === null || dev_is_website($key)) { continue; } ?>
    <article class="dp-more-item">
      <div class="dp-more-text">
        <h4><?= e($svc['name']) ?></h4>
        <p><?= e($svc['summary']) ?></p>
      </div>
      <div class="dp-more-buy">
        <span class="dp-more-price"><?= e(dev_money($svc['price'])) ?></span>
        <a class="dp-btn dp-btn-sm" href="<?= e($orderHref($key)) ?>" aria-label="Order <?= e($svc['name']) ?>">Order</a>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<h2 class="dp-section-title">Publishing and development</h2>
<p class="dp-section-sub">Tell us what you need and we’ll reply with a quote within 1–2 business days. Pay once you accept it.</p>
<div class="dp-services dp-services-2">
  <?php foreach (DEV_SERVICES as $key => $svc): if ($svc['price'] !== null) { continue; } ?>
    <article class="dp-service">
      <span class="dp-group"><?= e($svc['group']) ?></span>
      <h3><?= e($svc['name']) ?></h3>
      <div class="dp-quote"><?= e($svc['from']) ?></div>
      <p><?= e($svc['summary']) ?></p>
      <a class="dp-btn dp-btn-ghost dp-btn-block" href="<?= e($orderHref($key)) ?>">Request a quote</a>
    </article>
  <?php endforeach; ?>
</div>

<h2 class="dp-section-title" id="websites">Websites</h2>
<p class="dp-section-sub">Give your game or studio a home of its own, with everything players and press need on one page.</p>
<div class="dp-services dp-services-2">
  <?php foreach (DEV_SERVICES as $key => $site): if (!dev_is_website($key)) { continue; } ?>
  <article class="dp-service">
    <span class="dp-group"><?= e($site['group']) ?></span>
    <h3><?= e($site['name']) ?></h3>
    <div class="dp-price"><?= e(dev_money($site['price'])) ?></div>
    <p><?= e($site['summary']) ?></p>
    <?php if ($key === DEV_WEBSITE_INTERACTIVE): ?><p class="dp-service-more"><a href="<?= e(SITES_URL) ?>/demo/">Walk through an example</a></p><?php endif; ?>
    <a class="dp-btn dp-btn-block" href="<?= e($orderHref($key)) ?>">Order <?= e($site['name']) ?></a>
  </article>
  <?php endforeach; ?>
</div>

<h2 class="dp-section-title" id="tools">Tools and downloads</h2>
<p class="dp-section-sub">Use them right away. No order form, no waiting.</p>
<div class="dp-more">
  <article class="dp-more-item">
    <div class="dp-more-text">
      <h4>Free build check</h4>
      <p>Find out if a store will refuse your game build. It runs in your browser, and your build stays on your device.</p>
    </div>
    <div class="dp-more-buy">
      <span class="dp-more-price">Free</span>
      <a class="dp-btn dp-btn-sm" href="build-check">Check a build</a>
    </div>
  </article>
  <?php foreach (DEV_PRODUCTS as $key => $p): ?>
    <article class="dp-more-item">
      <div class="dp-more-text">
        <h4><?= e($p['name']) ?></h4>
        <p><?= e($p['summary']) ?></p>
      </div>
      <div class="dp-more-buy">
        <span class="dp-more-price"><?= e(dev_money($p['price'])) ?></span>
        <a class="dp-btn dp-btn-sm" href="downloads#<?= e($key) ?>" aria-label="See <?= e($p['name']) ?>">See it</a>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<div class="dp-trust">
  <div><h3>Secure accounts</h3><p>Email confirmation for every account, plus two-factor sign-in with an authenticator app or emailed codes.</p></div>
  <div><h3>Payments by PayPal</h3><p>We never see your card details. Your order starts only after PayPal confirms the payment.</p></div>
  <div><h3>Questions first?</h3><p>Email <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a> or <a href="<?= e(SITE_CONTACT_URL) ?>">send us a message</a>.</p></div>
</div>
<script type="application/json" id="dp-agent-data"><?= json_encode(
    ['options' => dev_order_options(), 'contact' => agent_contact()],
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php dev_page_end(['js/webmcp.js']); ?>
