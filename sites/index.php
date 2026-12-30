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

$price = '$' . (float) DEV_SERVICES[DEV_WEBSITE]['price'];
$priceInteractive = '$' . (float) DEV_SERVICES[DEV_WEBSITE_INTERACTIVE]['price'];
$orderUrl = function (string $key): string {
    return DEV_URL . '/register.php?service=' . $key;
};
$title = 'One-page websites for local businesses, from ' . $price;
$desc = 'We build a one-page website for your small business: what you do, your hours, photos and how to reach you. From ' . $price . ' once, with hosting included.';

$faq = [
    'What do I need to get started?' => 'Your business name, what you do, your hours, and the phone number or email you want on the page. A logo and photos help, but you can order without them.',
    'What can the interactive demo be?' => 'One short thing for people to try, about a minute long. For example: pick the colors of a product, slide between before and after photos of your work, or get a rough price from a few choices. We agree on the idea with you before we build it, and making it is included in the price.',
    'Do I need a domain name?' => 'No. Your page gets a free web address on GitHub (ending in github.io). If you have a domain, or buy one later, we connect it to your page. The domain is yours: you buy it in your own name and pay its yearly fee to the company you buy it from.',
    'Are there monthly fees?' => 'No. You pay once: ' . $price . ' for the one-page website or ' . $priceInteractive . ' for the interactive one. Hosting is on GitHub Pages, which has no monthly charge.',
    'Can I have more than one page, or an online store?' => 'Not right now. We only build one-page websites that tell people about your business. The interactive one is also a single page, with a short demo on it. Both can link to a store, booking page or menu you already have somewhere else.',
    'What if I want changes?' => 'You see the page before it’s finished and get two rounds of changes, included in the price.',
    'Is anything about my order public?' => 'Your finished page and its files are public, because the page is hosted from a public GitHub repository. Your account, payment and order details are not part of it.',
];

header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'none'; img-src 'self'; style-src 'self'; font-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'One-page websites for local businesses',
    'description' => $desc,
    'url' => SITES_URL . '/',
    'provider' => ['@type' => 'Organization', 'name' => 'MM\'s Gaming Community LLC', 'url' => SITE_URL . '/', 'email' => SITE_EMAIL, 'telephone' => SITE_PHONE],
    'offers' => array_map(function ($key) use ($orderUrl) {
        return ['@type' => 'Offer', 'name' => DEV_SERVICES[$key]['name'], 'price' => DEV_SERVICES[$key]['price'], 'priceCurrency' => DEV_CURRENCY, 'url' => $orderUrl($key)];
    }, [DEV_WEBSITE, DEV_WEBSITE_INTERACTIVE]),
];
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
  <link rel="icon" type="image/png" href="favicon.png">
  <link rel="preload" href="fonts/rubik-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="css/sites.css">
  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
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
        <p class="cost">From <strong><?= e($price) ?></strong> once. Hosting included, no monthly fee.</p>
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
          <article class="offer">
            <h3>One-Page Website</h3>
            <p class="offer-price"><strong><?= e($price) ?></strong> once</p>
            <p>What you do, your hours, photos and contact details, on one clear page.</p>
            <p><a class="btn" href="<?= e($orderUrl(DEV_WEBSITE)) ?>">Order One-Page</a></p>
          </article>
          <article class="offer">
            <h3>Interactive Website</h3>
            <p class="offer-price"><strong><?= e($priceInteractive) ?></strong> once</p>
            <p>Everything in the one-page website, plus a short interactive demo we make for you, so people can try what you sell or do.</p>
            <p><a class="btn" href="<?= e($orderUrl(DEV_WEBSITE_INTERACTIVE)) ?>">Order Interactive</a></p>
          </article>
        </div>
        <figure class="try">
          <fieldset>
            <legend>Try one: pick a glaze</legend>
            <input type="radio" name="glaze" id="glaze-1" checked><label for="glaze-1">Marigold</label>
            <input type="radio" name="glaze" id="glaze-2"><label for="glaze-2">Lagoon</label>
            <input type="radio" name="glaze" id="glaze-3"><label for="glaze-3">Brick</label>
            <svg class="mug" viewBox="0 0 240 190" role="img" aria-label="A coffee mug in the glaze you picked">
              <ellipse cx="112" cy="176" rx="82" ry="8" fill="#10292b" opacity=".14"/>
              <path d="M168 62h16c24 0 36 16 36 37s-14 39-38 39h-17" fill="none" stroke="currentColor" stroke-width="16"/>
              <path d="M44 32h132v108c0 20-14 34-34 34H78c-20 0-34-14-34-34z" fill="currentColor"/>
              <ellipse cx="110" cy="32" rx="66" ry="13" fill="#fff"/>
              <ellipse cx="110" cy="34" rx="56" ry="9" fill="#4a2c1d"/>
              <path d="M44 116h132v24c0 20-14 34-34 34H78c-20 0-34-14-34-34z" fill="#f1dcba"/>
            </svg>
          </fieldset>
          <figcaption>A small example for a made-up pottery shop. Yours is built around what you sell or do.</figcaption>
        </figure>
      </div>
    </section>

    <section class="band" id="included">
      <div class="wrap split">
        <div>
          <h2>What you get with both</h2>
          <ul class="yes">
            <li><strong>One page, designed for your business.</strong> Your services, hours, location, photos and contact details.</li>
            <li><strong>Works on phones.</strong> Customers can tap to call, email or get directions.</li>
            <li><strong>Two rounds of changes.</strong> You see it first and tell us what to fix.</li>
            <li><strong>Hosting and a secure (https) address.</strong> No monthly charge.</li>
            <li><strong>Your domain connected.</strong> When you order, or whenever you get one.</li>
          </ul>
        </div>
        <div class="not">
          <h2>What it doesn’t include</h2>
          <ul>
            <li>More than one page</li>
            <li>An online store or taking payments</li>
            <li>Customer logins or forms that store information</li>
            <li>The domain name itself, or email addresses on it</li>
          </ul>
          <p>Already use a booking, menu or store site? We’ll link to it.</p>
        </div>
      </div>
    </section>

    <section class="wrap how">
      <h2>How it works</h2>
      <ol>
        <li><h3>Tell us about your business</h3><p>Create an account and fill in one short form.</p></li>
        <li><h3>Pay once</h3><p>Through PayPal, with a debit or credit card if you like. We never see your card details.</p></li>
        <li><h3>Check your preview</h3><p>You pick the date, from <?= dev_lead_days(DEV_WEBSITE) ?> days after you order (<?= dev_lead_days(DEV_WEBSITE_INTERACTIVE) ?> for an interactive website). Ask for changes until it’s right, up to two rounds.</p></li>
        <li><h3>Go live</h3><p>Once you approve it, your page is up. If you have a domain, we connect it.</p></li>
      </ol>
    </section>

    <section class="wrap faq" id="questions">
      <h2>Questions</h2>
      <div>
        <?php foreach ($faq as $q => $a): ?>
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
    <p><a href="<?= e(SITE_URL) ?>/">MM’s Gaming</a> <a href="<?= e(SITE_URL) ?>/terms.html">Terms</a> <a href="<?= e(SITE_URL) ?>/privacyPolicy.html">Privacy</a></p>
  </footer>
</body>
</html>
