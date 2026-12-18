<?php
/*
 * "Play Our Games" showcase: a card for every published game in the
 * unity_games table, in sort order. New rows appear automatically.
 * Optional before including: $showcaseCompact = true for a smaller strip
 * (used on the Games page), $showcaseTitle to change the heading,
 * $showcaseHeading = 'h1' when it is the page's main heading (Our Games page),
 * $showcaseIntro to change the intro line, $showcaseMore = false to hide the
 * "See all our games" link.
 */
$showcaseCompact = $showcaseCompact ?? false;
$showcaseTitle = $showcaseTitle ?? 'PLAY OUR GAMES';
$showcaseHeading = ($showcaseHeading ?? 'h2') === 'h1' ? 'h1' : 'h2';
$showcaseIntro = $showcaseIntro ?? "Made and published by MM's Gaming Community. Play in your browser or get them on Steam, Xbox and mobile.";
$showcaseMore = $showcaseMore ?? true;
$mmsgShowcase = unity_games_published($link);
if ($mmsgShowcase) {
?>
<link rel="stylesheet" href="/css/showcase.css">
<section class="showcase<?php echo $showcaseCompact ? ' showcase-compact' : ''; ?>" id="our-games" aria-label="Our games">
  <<?php echo $showcaseHeading; ?> class="showcase-title"><strong><?php echo e($showcaseTitle); ?></strong></<?php echo $showcaseHeading; ?>>
<?php if (!$showcaseCompact) { ?>
  <p class="showcase-intro"><?php echo e($showcaseIntro); ?></p>
<?php } ?>
  <div class="showcase-grid" id="<?php echo $showcaseMore ? 'showcase-grid' : 'my-games-list'; ?>">
<?php foreach ($mmsgShowcase as $g) {
    $mmsgPlayable = in_array($g['play_type'], ['unity', 'unity2019', 'embed', 'launch'], true);
    $mmsgHref = '/' . rawurlencode($g['slug']) . '/';
?>
    <a class="showcase-card" href="<?php echo e($mmsgHref); ?>">
      <?php if ($g['thumbnail'] !== '') { ?>
      <img class="showcase-thumb" src="<?php echo e($g['thumbnail']); ?>" alt="<?php echo e($g['title']); ?>" loading="lazy">
      <?php } else { ?>
      <span class="showcase-thumb showcase-thumb-text"><?php echo e($g['title']); ?></span>
      <?php } ?>
      <span class="showcase-name"><?php echo e($g['title']); ?></span>
      <?php if (!$showcaseCompact && $g['tagline'] !== '') { ?>
      <span class="showcase-tagline"><?php echo e($g['tagline']); ?></span>
      <?php } ?>
      <span class="showcase-button"><?php echo $mmsgPlayable ? 'Play' : 'Get it'; ?></span>
    </a>
<?php } ?>
  </div>
<?php if ($showcaseMore) { ?>
  <p class="showcase-more"><a href="/Unity-Games.php">See all our games &raquo;</a></p>
<?php } ?>
</section>
<?php } ?>
