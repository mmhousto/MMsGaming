<?php
/*
 * A game's landing page with trailer, screenshots and press kit
 * (e.g. /Ricomet/). The game's folder has:
 *   index.php       $landing = require __DIR__ . '/press-kit.php';
 *                   require __DIR__ . '/../templates/game-landing.php';
 *   press-kit.php   the content (see Ricomet/press-kit.php for every field)
 *   images/, press/ the pictures and press downloads
 * Styles: css/game-landing.css.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config.php';

$g = $landing;
$loggedIn = is_logged_in();
$username = $_SESSION['username'] ?? null;
$id = $_SESSION['id'] ?? null;
$isDonor = player_custom($link, $id)['Donor'];
$mmsgStats = player_stats($link, $username);
$points = $mmsgStats['points'];
$totalPoints = $mmsgStats['totalPoints'];
$rank = $mmsgStats['rank'];
$total = $mmsgStats['total'];

// Release-date switch, in US Central time (the studio's time zone).
$today = (new DateTime('now', new DateTimeZone('America/Chicago')))->format('Y-m-d');
// 'released' => true marks a game that is already out without a known date.
$released = !empty($g['released']) || (!empty($g['release_date']) && $today >= $g['release_date']);

// Showcase pages ('showcase' => true) are other developers' games: they live
// at /Showcase/<slug>/, sit under the Showcase tab and credit the developer.
$isShowcase = !empty($g['showcase']);
$canonical = SITE_URL . ($isShowcase ? '/Showcase' : '') . '/' . rawurlencode($g['slug']) . '/';
$maker = $isShowcase && !empty($g['developer']['name'])
    ? ['@type' => 'Organization', 'name' => $g['developer']['name']] + (unity_safe_url($g['developer']['url'] ?? '') !== '' ? ['url' => $g['developer']['url']] : [])
    : ['@type' => 'Organization', 'name' => SITE_NAME, 'url' => SITE_URL . '/'];
$pageTitle = $g['page_title'] ?? ($g['full_title'] . ($released ? ' | Out Now on ' . $g['platforms_label'] : ' | Coming ' . $g['release_label']) . " | MM's Gaming Community");
$ogImage = SITE_URL . $g['hero']['base'] . '-2400.jpg';

$visibleStores = [];
foreach ($g['stores'] as $s) {
    if (isset($s['until']) && $today >= $s['until']) {
        continue;
    }
    // A store with no 'url' yet is shown as "coming soon" ('soon' text) until it has one.
    $s['soonOnly'] = (isset($s['from']) && $today < $s['from']) || empty($s['url']);
    $visibleStores[] = $s;
}

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'VideoGame',
    'name' => $g['full_title'],
    'url' => $canonical,
    'description' => $g['meta_description'],
    'image' => $ogImage,
    'author' => $maker,
    'publisher' => $maker,
    'gamePlatform' => $g['game_platforms'] ?? ['iOS', 'iPadOS'],
    'applicationCategory' => 'Game',
    'genre' => $g['facts']['Genre'] ?? 'Game',
];
if (!empty($g['release_date'])) {
    $jsonLd['datePublished'] = $g['release_date'];
}
// Apps that aren't games ('app_category', e.g. 'EntertainmentApplication') are a MobileApplication.
if (!empty($g['app_category'])) {
    $jsonLd['@type'] = 'MobileApplication';
    $jsonLd['applicationCategory'] = $g['app_category'];
    $jsonLd['operatingSystem'] = implode(', ', $jsonLd['gamePlatform']);
    unset($jsonLd['gamePlatform']);
    $jsonLd['offers'] = ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'];
}
if (!empty($g['trailer']['youtube'])) {
    $jsonLd['trailer'] = ['@type' => 'VideoObject', 'name' => $g['trailer']['title'],
        'embedUrl' => 'https://www.youtube.com/embed/' . $g['trailer']['youtube'],
        'thumbnailUrl' => 'https://i.ytimg.com/vi/' . $g['trailer']['youtube'] . '/hqdefault.jpg',
        'description' => $g['tagline']];
    if (!empty($g['release_date'])) {
        $jsonLd['trailer']['uploadDate'] = $g['release_date'];
    }
}

/** A store button's icon: templates/store-icons/<type>.svg (brand icons from Simple Icons, CC0). */
function gl_store_icon(string $type): string
{
    $file = __DIR__ . '/store-icons/' . basename($type) . '.svg';
    return is_file($file) ? file_get_contents($file) : '';
}

/** A <picture> with WebP and JPG versions of "$base-$width". */
function gl_picture(string $base, int $w, int $h, string $alt, string $attrs = '', ?string $srcsetWide = null): string
{
    $webp = e($base . '-' . $w . '.webp') . ($srcsetWide ? ' 1x, ' . e($base . '-' . $srcsetWide . '.webp') . ' 2x' : '');
    $jpg = e($base . '-' . $w . '.jpg') . ($srcsetWide ? ' 1x, ' . e($base . '-' . $srcsetWide . '.jpg') . ' 2x' : '');
    return '<picture><source type="image/webp" srcset="' . $webp . '">'
        . '<img src="' . e($base . '-' . $w . '.jpg') . '" srcset="' . $jpg . '" width="' . $w . '" height="' . $h . '" alt="' . e($alt) . '" ' . $attrs . '></picture>';
}
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
<?php include __DIR__ . '/analytics.php'; ?>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($pageTitle); ?></title>
  <meta name="description" content="<?php echo e($g['meta_description']); ?>">
  <link rel="canonical" href="<?php echo e($canonical); ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?php echo e(SITE_NAME); ?>">
  <meta property="og:title" content="<?php echo e($g['full_title'] . ' - ' . $g['tagline']); ?>">
  <meta property="og:description" content="<?php echo e($g['meta_description']); ?>">
  <meta property="og:url" content="<?php echo e($canonical); ?>">
  <meta property="og:image" content="<?php echo e($ogImage); ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:site" content="@MMs_Gaming_Co">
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
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=<?php echo e($g['heading_font'] ?? 'Orbitron:wght@600;800'); ?>&display=swap">
  <link rel="stylesheet" href="/css/game-landing.css">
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
<?php include __DIR__ . '/topbar.php'; ?>
<?php $menuActive = $isShowcase ? 'showcase' : 'mygames'; $shareUrl = $canonical; include __DIR__ . '/menu.php'; ?>

<main class="gl gl-<?php echo e($g['theme'] ?? 'neon'); ?>" id="game-landing">

  <section class="gl-hero" aria-labelledby="gl-title">
    <div class="gl-hero-art"><?php echo gl_picture($g['hero']['base'], $g['hero']['width'], $g['hero']['height'], $g['hero']['alt'], 'fetchpriority="high"', '2400'); ?></div>
    <div class="gl-hero-body">
      <picture class="gl-icon"><source type="image/webp" srcset="<?php echo e($g['icon']); ?>.webp"><img src="<?php echo e($g['icon']); ?>.png" width="96" height="96" alt="<?php echo e($g['title']); ?> app icon"></picture>
      <div>
        <h1 id="gl-title"><?php echo e($g['full_title']); ?></h1>
        <p class="gl-tagline"><?php echo e($g['tagline']); ?></p>
        <p class="gl-subtitle"><?php echo e($g['subtitle']); ?></p>
      </div>
    </div>
<?php if ($isShowcase && !empty($g['developer']['name'])) { $devUrl = unity_safe_url($g['developer']['url'] ?? ''); ?>
    <p class="gl-showcase-credit" id="gl-showcase-credit">Showcase game by <?php echo $devUrl !== '' ? '<a href="' . e($devUrl) . '" target="_blank" rel="noopener">' . e($g['developer']['name']) . '</a>' : e($g['developer']['name']); ?>. <a href="/Showcase/">More showcase games</a></p>
<?php } ?>
    <p class="gl-release" id="gl-release"><?php if ($released) { ?>Out now on <?php echo e($g['platforms_label']); ?><?php if (!empty($g['release_note'])) { ?>. <?php echo e($g['release_note']); ?><?php } ?><?php } else { ?>Coming to <?php echo e($g['platforms_label']); ?> <strong><?php echo e($g['release_label']); ?></strong><?php } ?></p>
    <div class="gl-stores" id="gl-stores">
<?php foreach ($visibleStores as $s) {
    $url = unity_safe_url($s['url'] ?? '');
    $external = $url !== '' && $url[0] !== '/' ? ' target="_blank" rel="noopener"' : '';
    if ($s['type'] === 'appstore' && $s['soonOnly']) { ?>
      <span class="gl-store gl-store-soon"><img src="/appStore.svg" alt="" width="150" height="50"><span><?php echo e($s['soon']); ?></span></span>
<?php } elseif ($s['soonOnly']) { ?>
      <span class="gl-store gl-store-soon gl-store-soon-<?php echo e($s['type']); ?>"><?php echo gl_store_icon($s['type']); ?><span><?php echo e($s['soon']); ?></span></span>
<?php } elseif ($s['type'] === 'appstore') { ?>
      <a class="gl-store gl-store-badge" href="<?php echo e($url); ?>"<?php echo $external; ?>><img src="/appStore.svg" alt="<?php echo e($s['label']); ?>" width="180" height="60"></a>
<?php } else {
    // 'play' and 'testflight' are the main call to action; stores get a brand icon.
    $class = in_array($s['type'], ['play', 'testflight'], true) ? 'gl-store-primary' : 'gl-store-ghost gl-store-' . $s['type']; ?>
      <a class="gl-store <?php echo e($class); ?>" href="<?php echo e($url); ?>"<?php echo $external; ?>><?php echo gl_store_icon($s['type']); ?><?php echo e($s['label']); ?></a>
<?php } } ?>
    </div>
    <nav class="gl-jump" aria-label="On this page">
      <?php if (!empty($g['trailer'])) { ?><a href="#trailer">Trailer</a><?php } ?><a href="#about">About</a><a href="#screenshots">Screenshots</a><a href="#press-kit">Press Kit</a>
    </nav>
  </section>

<?php if (!empty($g['trailer']['video'])) { ?>
  <section class="gl-section" id="trailer" aria-labelledby="gl-trailer-title">
    <h2 id="gl-trailer-title"><?php echo e($g['trailer']['heading'] ?? 'Gameplay Trailer'); ?></h2>
    <div class="gl-video">
      <video controls playsinline preload="none" poster="<?php echo e($g['trailer']['poster']); ?>" aria-label="<?php echo e($g['trailer']['title']); ?>">
        <source src="<?php echo e($g['trailer']['video']); ?>" type="video/mp4">
      </video>
    </div>
<?php if (!empty($g['trailer']['note'])) { ?>
    <p class="gl-small"><?php echo e($g['trailer']['note']); ?></p>
<?php } ?>
  </section>
<?php } elseif (!empty($g['trailer']['youtube'])) { $yt = rawurlencode($g['trailer']['youtube']); ?>
  <section class="gl-section" id="trailer" aria-labelledby="gl-trailer-title">
    <h2 id="gl-trailer-title"><?php echo e($g['trailer']['heading'] ?? 'Gameplay Trailer'); ?></h2>
    <div class="gl-video">
      <iframe src="https://www.youtube-nocookie.com/embed/<?php echo $yt; ?>?rel=0" title="<?php echo e($g['trailer']['title']); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
    <p class="gl-small"><a href="https://youtu.be/<?php echo $yt; ?>" target="_blank" rel="noopener">Watch on YouTube</a></p>
  </section>
<?php } ?>

  <section class="gl-section" id="about" aria-labelledby="gl-about-title">
    <h2 id="gl-about-title">About the <?php echo empty($g['app_category']) ? 'Game' : 'App'; ?></h2>
<?php foreach ($g['about'] as $para) { ?>
    <p class="gl-lead"><?php echo e($para); ?></p>
<?php } ?>
    <div class="gl-features">
<?php foreach ($g['features'] as $heading => $items) { ?>
      <div class="gl-feature">
        <h3><?php echo e($heading); ?></h3>
<?php if (!empty($g['feature_images'][$heading])) { $fi = $g['feature_images'][$heading]; ?>
<?php if (!empty($fi['video'])) { // A looping, silent clip (a GIF made into a small MP4), with a still frame until it plays. ?>
        <video class="gl-feature-img" src="<?php echo e($fi['video']); ?>" poster="<?php echo e($fi['poster']); ?>" width="<?php echo (int) $fi['width']; ?>" height="<?php echo (int) $fi['height']; ?>" autoplay muted loop playsinline preload="none" aria-label="<?php echo e($fi['alt']); ?>"></video>
<?php } else { ?>
        <img class="gl-feature-img" src="<?php echo e($fi['src']); ?>" width="<?php echo (int) $fi['width']; ?>" height="<?php echo (int) $fi['height']; ?>" alt="<?php echo e($fi['alt']); ?>" loading="lazy" decoding="async">
<?php } } ?>
        <ul>
<?php foreach ($items as $item) { ?>
          <li><?php echo e($item); ?></li>
<?php } ?>
        </ul>
      </div>
<?php } ?>
    </div>
<?php if (!empty($g['controls']) || !empty($g['credits'])) { ?>
    <div class="gl-features gl-extras">
<?php if (!empty($g['controls'])) { ?>
      <div class="gl-feature">
        <h3>Controls</h3>
        <dl class="gl-controls">
<?php foreach ($g['controls'] as $action => $keys) { ?>
          <dt><?php echo e($action); ?></dt><dd><?php echo e($keys); ?></dd>
<?php } ?>
        </dl>
      </div>
<?php } ?>
<?php if (!empty($g['credits'])) { ?>
      <div class="gl-feature">
        <h3>Credits</h3>
        <dl class="gl-controls">
<?php foreach ($g['credits'] as $role => $names) { ?>
          <dt><?php echo e($role); ?></dt><dd><?php echo e($names); ?></dd>
<?php } ?>
        </dl>
      </div>
<?php } ?>
    </div>
<?php } ?>
  </section>

  <section class="gl-section" id="screenshots" aria-labelledby="gl-shots-title">
    <h2 id="gl-shots-title">Screenshots</h2>
    <div class="gl-shots<?php echo ($g['screenshot_layout'] ?? '') === 'portrait' ? ' gl-shots-portrait' : ''; ?>">
<?php [$sw, $sh] = $g['screenshot_size']; foreach ($g['screenshots'] as $shot) { ?>
      <figure class="gl-shot">
        <a href="<?php echo e($shot['base']); ?>-1600.jpg" data-gl-full="<?php echo e($shot['base']); ?>-1600"><?php echo gl_picture($shot['base'], $sw, $sh, $g['title'] . ' screenshot: ' . $shot['caption'], 'loading="lazy"'); ?></a>
        <figcaption><?php echo e($shot['caption']); ?></figcaption>
      </figure>
<?php } ?>
    </div>
  </section>

  <section class="gl-section" id="press-kit" aria-labelledby="gl-press-title">
    <h2 id="gl-press-title">Press Kit</h2>
    <div class="gl-press">
      <div class="gl-facts">
        <h3>Fact Sheet</h3>
        <dl>
<?php foreach ($g['facts'] as $label => $value) { ?>
          <dt><?php echo e($label); ?></dt>
          <dd><?php echo preg_match('#^https://#', $value) ? '<a href="' . e($value) . '">' . e($value) . '</a>' : e($value); ?></dd>
<?php } ?>
        </dl>
      </div>
      <div class="gl-press-info">
        <h3>Description</h3>
        <p><?php echo e($g['short_description']); ?></p>
        <p class="gl-small"><?php echo e($g['monetization_note']); ?></p>
        <h3>Downloads</h3>
        <ul class="gl-downloads">
<?php foreach ($g['downloads'] as $d) { ?>
          <li><a href="<?php echo e($d['url']); ?>" download><?php echo e($d['label']); ?></a> <span><?php echo e($d['detail']); ?></span></li>
<?php } ?>
        </ul>
        <h3>Press Contact</h3>
        <p><?php echo e($g['press_contact']); ?></p>
        <a class="gl-store gl-store-primary" href="/contactform.html">Contact Us</a>
<?php if (!empty($g['privacy_url'])) { ?>
        <p class="gl-small"><a href="<?php echo e($g['privacy_url']); ?>"><?php echo e($g['title']); ?> Privacy Policy</a> &middot; &copy; <?php echo e($g['copyright']); ?></p>
<?php } ?>
      </div>
    </div>
  </section>
</main>

<dialog class="gl-lightbox" id="gl-lightbox" aria-label="Screenshot">
  <form method="dialog"><button class="gl-lightbox-close" aria-label="Close">&times;</button></form>
  <picture><source type="image/webp" id="gl-lightbox-webp"><img id="gl-lightbox-img" alt=""></picture>
</dialog>

  </div>
<?php
if (!empty($g['privacy_url'])) { $privacyUrl = $g['privacy_url']; }
include __DIR__ . '/footer.php';
?>
</div>
<script>
function myFunction() {
  var x = document.getElementById("myTopnav");
  x.className = x.className === "topnav" ? "topnav responsive" : "topnav";
}
(function () {
  // Screenshot viewer: opens the larger image in a dialog; without JavaScript
  // (or <dialog>) the link opens the image itself.
  var box = document.getElementById('gl-lightbox');
  if (!box || typeof box.showModal !== 'function') return;
  var img = document.getElementById('gl-lightbox-img'), webp = document.getElementById('gl-lightbox-webp');
  document.querySelectorAll('[data-gl-full]').forEach(function (a) {
    a.addEventListener('click', function (ev) {
      ev.preventDefault();
      var base = a.getAttribute('data-gl-full');
      webp.srcset = base + '.webp';
      img.src = base + '.jpg';
      img.alt = a.querySelector('img').alt;
      box.showModal();
    });
  });
  box.addEventListener('click', function (ev) { if (ev.target === box) box.close(); });
})();
</script>
</body>
</html>
