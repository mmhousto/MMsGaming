<?php
/*
 * sites.mms-gaming.com: the landing page for local and small businesses that
 * need a website: the one-page and the interactive one. Its Order buttons go to the developer portal's sign-up and
 * order form (dev/register.php?service=...), so accounts, orders and
 * payments are the portal's. The prices come from DEV_SERVICES in
 * lib/devportal.php. This folder is the subdomain's web root: everything the
 * page loads must be in here.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/sites.php';

// AI agents that ask for Markdown get the page as Markdown (also at /llms.txt).
header('Vary: Accept', false);
if (preg_match('#\btext/markdown\b#i', $_SERVER['HTTP_ACCEPT'] ?? '')) {
    header('Content-Type: text/markdown; charset=utf-8');
    header('Content-Location: ' . SITES_URL . '/llms.txt');
    header('X-Content-Type-Options: nosniff');
    // Same address as the HTML page: a shared cache (Hostinger's CDN) must not keep it.
    header('Cache-Control: private, no-store');
    echo sites_markdown();
    exit;
}

$websites = sites_websites();
$title = sites_title();
$desc = sites_description();

// Point agents at the Markdown version and the other machine-readable files.
header('Link: ' . implode(', ', [
    '<' . SITES_URL . '/llms.txt>; rel="alternate"; type="text/markdown"; title="llms.txt"',
    '<' . SITES_URL . '/.well-known/mcp/server-card.json>; rel="service-desc"; type="application/json"',
    '<' . SITES_URL . '/sitemap.xml>; rel="sitemap"; type="application/xml"',
]));
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'none'; script-src 'self'; img-src 'self'; style-src 'self'; font-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | MM’s Gaming</title>
  <meta name="description" content="<?= e($desc) ?>">
  <link rel="canonical" href="<?= e(SITES_URL) ?>/">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($desc) ?>">
  <meta property="og:url" content="<?= e(SITES_URL) ?>/">
  <link rel="alternate" type="text/markdown" href="<?= e(SITES_URL) ?>/llms.txt" title="llms.txt">
  <link rel="icon" type="image/png" href="favicon.png">
  <link rel="preload" href="fonts/rubik-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= e(dev_asset(__DIR__, 'css/sites.css')) ?>">
  <?= sites_json_ld() ?>

  <script type="application/json" id="agent-data"><?= json_encode(sites_agent_data(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <script src="<?= e(dev_asset(__DIR__, 'js/webmcp.js')) ?>" defer></script>
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  <header class="top">
    <a class="brand" href="./">Websites <span>by MM’s Gaming</span></a>
    <nav aria-label="Main">
      <a class="nav-link" href="#choose">Prices</a>
      <a class="nav-link" href="#included">What you get</a>
      <a class="nav-link" href="#questions">Questions</a>
      <a href="<?= e(DEV_URL) ?>/login.php">Sign in</a>
    </nav>
  </header>

  <main id="main">
    <section class="hero">
      <div class="hero-text">
        <h1>A website for your business, built for you</h1>
        <p class="lead">One clear page that tells people what you do, when you’re open and how to reach you.</p>
        <p class="cost">From <strong><?= e($websites[DEV_WEBSITE]['price']) ?></strong> once. Hosting included, no monthly fee.</p>
        <p><a class="btn" href="#choose">Choose your website</a></p>
      </div>
      <figure class="sample">
        <div class="window">
          <div class="bar" aria-hidden="true"><i></i><i></i><i></i><b>yourbusiness.com</b></div>
          <div class="page">
            <p class="page-name">Cedar Street Barbers</p>
            <p class="page-head">Walk in, or call ahead.</p>
            <p class="page-call">Call the shop</p>
            <dl>
              <div><dt>Tue–Fri</dt><dd>9am–6pm</dd></div>
              <div><dt>Saturday</dt><dd>8am–3pm</dd></div>
              <div><dt>Haircut</dt><dd>$25</dd></div>
              <div><dt>Beard trim</dt><dd>$15</dd></div>
            </dl>
          </div>
        </div>
        <figcaption>A sample page for a made-up business. Yours is designed around you.</figcaption>
      </figure>
    </section>

    <section class="wrap choose" id="choose">
      <h2>Choose your website</h2>
      <div class="offers">
        <div>
          <?php foreach ($websites as $w): ?>
          <article class="offer">
            <h3><?= e($w['name']) ?></h3>
            <p class="offer-price"><strong><?= e($w['price']) ?></strong> once</p>
            <p><?= e($w['description']) ?></p>
            <p><a class="btn" href="<?= e($w['order_url']) ?>">Order <?= e(str_replace(' Website', '', $w['name'])) ?></a></p>
          </article>
          <?php endforeach; ?>
        </div>
        <figure class="try">
          <a href="demo/">
            <img src="demo/preview.webp" width="880" height="1100" loading="lazy" alt="A sunlit pottery shop in 3D, with a large mug on a table and glazed pots on the shelves">
            <span class="btn">Step inside</span>
          </a>
          <figcaption>An example for a made-up pottery shop. Walk around, pick a glaze and shape a vase. Yours is built around your product or game.</figcaption>
        </figure>
      </div>
    </section>

    <section class="band" id="included">
      <div class="wrap split">
        <div>
          <h2>What you get with both</h2>
          <ul class="yes">
            <?php foreach (sites_included() as [$head, $detail]): ?>
            <li><strong><?= e($head) ?></strong> <?= e($detail) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="not">
          <h2>What it doesn’t include</h2>
          <ul>
            <?php foreach (sites_not_included() as $item): ?>
            <li><?= e($item) ?></li>
            <?php endforeach; ?>
          </ul>
          <p>Already use a booking, menu or store site? We’ll link to it.</p>
        </div>
      </div>
    </section>

    <section class="wrap how">
      <h2>How it works</h2>
      <ol>
        <?php foreach (sites_steps() as [$head, $detail]): ?>
        <li><h3><?= e($head) ?></h3><p><?= e($detail) ?></p></li>
        <?php endforeach; ?>
      </ol>
    </section>

    <section class="wrap faq" id="questions">
      <h2>Questions</h2>
      <div>
        <?php foreach (sites_faq() as $q => $a): ?>
          <details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="close">
      <h2>Ready when you are</h2>
      <p>Not sure it’s right for you? Call <a href="tel:<?= e(SITE_PHONE) ?>"><?= e(site_phone_display()) ?></a> or email <a href="mailto:<?= e(SITE_EMAIL) ?>?subject=Website%20question"><?= e(SITE_EMAIL) ?></a>.</p>
      <p><a class="btn" href="#choose">Choose your website</a></p>
    </section>
  </main>

  <footer>
    <p>© <?= date('Y') ?> MM’s Gaming Community LLC · <?= e(SITE_ADDRESS['addressLocality'] . ', ' . SITE_ADDRESS['addressRegion']) ?></p>
    <p><a href="<?= e(SITE_URL) ?>/">MM’s Gaming</a><?php foreach (sites_links() as [$label, $url]): ?> <a href="<?= e($url) ?>"><?= e($label) ?></a><?php endforeach; ?></p>
  </footer>
</body>
</html>
