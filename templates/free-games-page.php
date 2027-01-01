<?php
/*
 * The Free Games page and its category pages. Free-Games.php, IO-Games.php
 * and the others set these, then include this file:
 *   $pageFile         the page's file name, e.g. 'IO-Games.php'
 *   $category         a key of FREE_GAME_CATEGORIES, or null for every game
 *   $pageTitle, $pageDescription   for search engines and link previews
 *   $heading, $intro  shown above the games
 *   $about            function that prints the text below the games (our own HTML)
 * Styles: css/free-games.css. Search and sorting: js/free-games.js.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config.php';

// For the top bar.
$loggedIn = is_logged_in();
$username = $_SESSION['username'] ?? null;
$id = $_SESSION['id'] ?? null;
$isDonor = player_custom($link, $id)['Donor'];
$mmsgStats = player_stats($link, $username);
$points = $mmsgStats['points'];
$totalPoints = $mmsgStats['totalPoints'];
$rank = $mmsgStats['rank'];
$total = $mmsgStats['total'];

$allGames = free_games($link);
$counts = array_count_values(array_merge([], ...array_column($allGames, 'categories')));
$games = $category === null
    ? $allGames
    : array_values(array_filter($allGames, fn ($game) => in_array($category, $game['categories'], true)));
$canonical = SITE_URL . '/' . $pageFile;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/analytics.php'; ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($pageTitle); ?></title>
  <meta name="description" content="<?php echo e($pageDescription); ?>">
  <link rel="canonical" href="<?php echo e($canonical); ?>">
  <meta property="og:url" content="<?php echo e($canonical); ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?php echo e($pageTitle); ?>">
  <meta property="og:description" content="<?php echo e($pageDescription); ?>">
  <meta property="og:image" content="https://mms-gaming.com/MM.png">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <link rel="stylesheet" href="/basic.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
  <link rel="stylesheet" href="/css/game-page.css">
  <link rel="stylesheet" href="/css/free-games.css">
  <style>
    /* This player's own look (cursor, font, trail colour). */
    body {
      cursor: <?php include __DIR__ . '/../loadCursor.php'; ?>;
      font-family: <?php include __DIR__ . '/../loadFont.php'; ?>;
    }
    .pointer {
      background: <?php include __DIR__ . '/../loadTrail.php'; ?>;
      border: 1px solid <?php include __DIR__ . '/../loadTrail.php'; ?>;
    }
<?php if (!$loggedIn) { ?>
    .info { display: none; }
    #logo { min-width: 60%; width: 60%; text-align: right; }
    #rightHd { width: 100%; }
    .ctrlBtns { width: 40%; }
<?php } ?>
  </style>
  <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha256-pasqAKBDmFT4eHoN2ndd6lN370kFiGUFyTiUHWhU7k8=" crossorigin="anonymous"></script>
  <script defer src="/mouse.js"></script>
  <script defer src="/js/free-games.js"></script>
  <script async data-ad-client="ca-pub-8251399081266327" src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
</head>
<body id="body" style="background-color: <?php include __DIR__ . '/../loadBg.php'; ?>;">
<main id="page-container">
  <div id="fb-root"></div>
  <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v6.0"></script>

  <div id="content-wrap">
    <div id="trail" class="trail">
      <div class="pointer pointer1"></div>
      <div class="pointer pointer2"></div>
      <div class="pointer pointer3"></div>
      <div class="pointer pointer4"></div>
      <div class="pointer pointer5"></div>
    </div>

<?php include __DIR__ . '/topbar.php'; ?>
<?php $menuActive = 'games'; $shareUrl = $canonical; include __DIR__ . '/menu.php'; ?>

    <div class="fg-page">
<?php if ($category === null) { ?>
      <div class="fg-own">
<?php $showcaseCompact = true; $showcaseTitle = 'OUR OWN GAMES'; include __DIR__ . '/my-games-showcase.php'; ?>
      </div>
<?php } ?>

      <section class="fg-panel" aria-labelledby="fg-heading">
        <h1 class="fg-title" id="fg-heading"><?php echo e($heading); ?></h1>
        <p class="fg-intro"><?php echo e($intro); ?></p>

        <nav class="fg-chips" aria-label="Game categories">
          <a class="fg-chip" href="/Free-Games.php"<?php echo $category === null ? ' aria-current="page"' : ''; ?>>All games <span class="fg-count"><?php echo count($allGames); ?></span></a>
<?php foreach (FREE_GAME_CATEGORIES as $key => $info) { ?>
          <a class="fg-chip" href="/<?php echo e($info['page']); ?>"<?php echo $category === $key ? ' aria-current="page"' : ''; ?>><?php echo e($info['label']); ?> <span class="fg-count"><?php echo $counts[$key] ?? 0; ?></span></a>
<?php } ?>
        </nav>

        <!-- Needs JavaScript, so js/free-games.js shows it. -->
        <div class="fg-tools" id="fg-tools" role="search" hidden>
          <input type="search" id="fg-search" placeholder="Search these games" aria-label="Search these games" autocomplete="off">
          <label class="fg-sort"><span class="fg-sort-label">Sort by</span>
            <select id="fg-sort" aria-label="Sort by">
              <option value="newest">Newest</option>
              <option value="name">Name (A to Z)</option>
            </select>
          </label>
        </div>

        <ul class="fg-grid" id="fg-grid">
<?php foreach ($games as $i => $game) { ?>
          <li class="fg-item">
            <a class="fg-card" href="<?php echo e($game['url']); ?>">
              <span class="fg-cover">
<?php if ($game['image'] !== '') { ?>
                <img src="<?php echo e($game['image']); ?>" alt="<?php echo e($game['alt']); ?>" width="300" height="200"<?php echo $i >= 8 ? ' loading="lazy"' : ''; ?>>
<?php } ?>
<?php if ($game['new']) { ?>
                <span class="fg-new">New</span>
<?php } ?>
              </span>
              <span class="fg-name"><?php echo e($game['title']); ?></span>
              <span class="fg-tags"><?php echo e(implode(' · ', array_map(fn ($key) => FREE_GAME_CATEGORIES[$key]['label'], $game['categories']))); ?></span>
            </a>
          </li>
<?php } ?>
        </ul>
        <p class="fg-status" id="fg-status" role="status"><?php echo $games ? '' : 'No games here yet. Try another category.'; ?></p>
        <button type="button" class="fg-more" id="fg-more" hidden>Show more games</button>
      </section>

      <!-- square -->
      <ins class="adsbygoogle fg-ad"
           style="display:block"
           data-ad-client="ca-pub-8251399081266327"
           data-ad-slot="9538800012"
           data-ad-format="horizontal"
           data-full-width-responsive="true"></ins>
      <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
      </script>

      <section class="fg-panel fg-about">
<?php $about(); ?>
      </section>
    </div>
  </div>
<?php include __DIR__ . '/footer.php'; ?>
</main>
</body>
</html>
