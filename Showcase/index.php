<?php
/*
 * Showcase (/Showcase/): other developers' games with their own page on our
 * site, from the showcase_games table (lib/showcase.php). Each card opens
 * /Showcase/<slug>/. Developers order a page through the portal's
 * Showcase Game Page service.
 */
require_once __DIR__ . '/../config.php';

$loggedIn = is_logged_in();
$username = $_SESSION['username'] ?? null;
$id = $_SESSION['id'] ?? null;
$isDonor = player_custom($link, $id)['Donor'];
$mmsgStats = player_stats($link, $username);
$points = $mmsgStats['points'];
$totalPoints = $mmsgStats['totalPoints'];
$rank = $mmsgStats['rank'];
$total = $mmsgStats['total'];

$games = showcase_games_live($link);
$canonical = SITE_URL . '/Showcase/';
$orderUrl = DEV_URL . '/register.php?service=showcase-page';
$portalOrderUrl = DEV_URL . '/order-new.php?service=showcase-page';

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'CollectionPage',
    'name' => 'Showcase Games',
    'url' => $canonical,
    'description' => 'Indie games from other developers, showcased on MM\'s Gaming Community.',
    'mainEntity' => [
        '@type' => 'ItemList',
        'itemListElement' => array_map(function ($g, $i) {
            return ['@type' => 'ListItem', 'position' => $i + 1, 'url' => SITE_URL . showcase_url($g), 'name' => $g['title']];
        }, $games, array_keys($games)),
    ],
];
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
<?php include __DIR__ . '/../templates/analytics.php'; ?>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Showcase Games: Indie Games We Love | MM's Gaming Community</title>
  <meta name="description" content="Indie games from other developers, showcased on MM's Gaming Community. Each game has its own page with a trailer, screenshots and links to where you can play or buy it.">
  <link rel="canonical" href="<?php echo e($canonical); ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?php echo e(SITE_NAME); ?>">
  <meta property="og:title" content="Showcase Games | MM's Gaming Community">
  <meta property="og:url" content="<?php echo e($canonical); ?>">
  <?php echo seo_json_ld($jsonLd); ?>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <link rel="stylesheet" type="text/css" href="/footer.css">
  <link rel="stylesheet" href="/basic.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
  <link rel="stylesheet" href="/css/game-page.css">
  <link rel="stylesheet" href="/css/showcase.css">
  <style type="text/css">
    body { cursor: <?php include __DIR__ . '/../loadCursor.php'; ?>; font-family: <?php include __DIR__ . '/../loadFont.php'; ?>; }
    .pointer { background: <?php include __DIR__ . '/../loadTrail.php'; ?>; border: 1px solid <?php include __DIR__ . '/../loadTrail.php'; ?>; }
<?php if (!$loggedIn) { ?>
    .info { display: none; } .logo { min-width: 60%; width: 60%; align-items: right; text-align: right; }
    #rightHd { width: 100%; } .ctrlBtns { width: 40%; }
<?php } ?>
  </style>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="/mouse.js" type="text/javascript"></script>
</head>
<body style="background-color: <?php include __DIR__ . '/../loadBg.php'; ?>">
<div id="page-container">
  <div id="content-wrap">
  <div id="trail" class="trail">
    <div class="pointer pointer1"></div><div class="pointer pointer2"></div><div class="pointer pointer3"></div><div class="pointer pointer4"></div><div class="pointer pointer5"></div>
  </div>
<?php include __DIR__ . '/../templates/topbar.php'; ?>
<?php $menuActive = 'showcase'; $shareUrl = $canonical; include __DIR__ . '/../templates/menu.php'; ?>

<main>
  <section class="showcase showcase-page" id="showcase-games" aria-labelledby="showcase-title">
    <h1 class="showcase-title" id="showcase-title"><strong>SHOWCASE GAMES</strong></h1>
    <p class="showcase-intro">Indie games from developers we love. Each one has its own page with a trailer, screenshots and links to where you can play or buy it.</p>
<?php if ($games) { ?>
    <div class="showcase-grid" id="showcase-list">
<?php foreach ($games as $g) { $thumb = unity_safe_url($g['thumbnail']); ?>
      <a class="showcase-card" href="<?php echo e(showcase_url($g)); ?>">
<?php if ($thumb !== '') { ?>
        <img class="showcase-thumb" src="<?php echo e($thumb); ?>" alt="<?php echo e($g['title']); ?>" loading="lazy" width="120" height="120">
<?php } else { ?>
        <span class="showcase-thumb showcase-thumb-text"><?php echo e($g['title']); ?></span>
<?php } ?>
        <span class="showcase-name"><?php echo e($g['title']); ?></span>
        <span class="showcase-by">by <?php echo e($g['developer']); ?></span>
<?php if ($g['tagline'] !== '') { ?>
        <span class="showcase-tagline"><?php echo e($g['tagline']); ?></span>
<?php } ?>
<?php if ($g['genre'] !== '' || $g['platforms'] !== '') { ?>
        <span class="showcase-meta"><?php echo e(implode(' · ', array_filter([$g['genre'], $g['platforms']]))); ?></span>
<?php } ?>
        <span class="showcase-button">See the game</span>
      </a>
<?php } ?>
    </div>
<?php } else { ?>
    <p class="showcase-empty" id="showcase-empty">The first showcase games are on their way. Check back soon, or <a href="/Unity-Games.php">play our own games</a> in the meantime.</p>
<?php } ?>
  </section>

  <section class="showcase showcase-cta" id="showcase-order" aria-labelledby="showcase-order-title">
    <h2 class="showcase-title" id="showcase-order-title"><strong>Made a game? Get it showcased.</strong></h2>
    <p class="showcase-intro">Your game gets its own page on mms-gaming.com: your trailer, screenshots, key facts and links to every store where it can be played or bought, plus a spot on this page. One-time $15.</p>
    <a class="showcase-button showcase-cta-button" href="<?php echo e($orderUrl); ?>">Get a Showcase Game Page</a>
    <p class="showcase-more">Already have a developer account? <a href="<?php echo e($portalOrderUrl); ?>">Order from your portal</a>.</p>
  </section>
</main>

  </div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
</div>
<script>
function myFunction() {
  var x = document.getElementById("myTopnav");
  x.className = x.className === "topnav" ? "topnav responsive" : "topnav";
}
</script>
</body>
</html>
