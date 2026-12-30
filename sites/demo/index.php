<?php
/*
 * The Interactive Website's example (sites.mms-gaming.com/demo/): a made-up
 * pottery shop you can walk around in 3D. shop.js builds the shop, main.js
 * handles walking and the cards. vendor/three.js is three.js (MIT), cut down to
 * the parts used here; vendor/README.md says how to rebuild it.
 */
require_once __DIR__ . '/../../config.php';

$price = '$' . (float) DEV_SERVICES[DEV_WEBSITE_INTERACTIVE]['price'];
$order = DEV_URL . '/register.php?service=' . DEV_WEBSITE_INTERACTIVE;

header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'none'; script-src 'self'; img-src 'self'; style-src 'self'; font-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
// The shop isn't real, so it shouldn't turn up in searches for one.
header('X-Robots-Tag: noindex');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Example: a pottery shop in 3D | Websites by MM’s Gaming</title>
  <meta name="description" content="Walk around a made-up pottery shop in 3D: an example of the Interactive Website.">
  <meta name="theme-color" content="#0c4a4e">
  <link rel="icon" type="image/png" href="../favicon.png">
  <link rel="stylesheet" href="<?= e(dev_asset(__DIR__, 'demo.css')) ?>">
  <script type="module" src="<?= e(dev_asset(__DIR__, 'main.js')) ?>"></script>
</head>
<body>
  <canvas id="world" aria-hidden="true"></canvas>

  <header class="bar">
    <a href="../#choose">Back<span class="wide"> to prices</span></a>
    <nav id="stops" aria-label="Go to" hidden>
      <button type="button" data-stop="mug">Mugs</button>
      <button type="button" data-stop="wheel">The wheel</button>
      <button type="button" data-stop="visit">Hours</button>
    </nav>
    <a class="order" href="<?= e($order) ?>">Order yours<span class="wide">, <?= e($price) ?></span></a>
  </header>

  <main>
    <h1 class="visually-hidden">Marigold Clay, a made-up pottery shop in 3D</h1>
    <p id="hint" class="note">Opening the shop…</p>

    <section id="card-mug" class="note card" aria-live="polite" hidden>
      <h2>Pick a glaze</h2>
      <fieldset id="glazes"><legend class="visually-hidden">Glaze</legend></fieldset>
    </section>
    <section id="card-wheel" class="note card" aria-live="polite" hidden>
      <h2>Shape the vase</h2>
      <div class="sliders">
        <label>Height <input type="range" id="height" min="0" max="100" value="60"></label>
        <label>Belly <input type="range" id="belly" min="0" max="100" value="60"></label>
        <label>Neck <input type="range" id="neck" min="0" max="100" value="30"></label>
      </div>
    </section>
    <section id="card-visit" class="note card" aria-live="polite" hidden>
      <h2>Come by the shop</h2>
      <p>Tuesday to Friday 10–6, Saturday 9–4. Your real hours, phone number and directions would go here.</p>
    </section>

    <div id="stick" class="stick" aria-hidden="true"><span></span></div>
  </main>

  <noscript><p class="note">This example needs JavaScript. <a href="../#choose">Back to prices</a></p></noscript>
</body>
</html>
