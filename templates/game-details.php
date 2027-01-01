<?php
/*
 * The "about this game" box under a game. Set $details before including:
 *   title, heading                     plain text
 *   description, how_to_play, tips, credits   finished HTML, or ''
 *   controls                           groups from lib/game-details.php
 *   privacy_url                        optional
 */
$mmsgTitle = e($details['title']);
?>
<link rel="stylesheet" href="/css/game-details.css">
<section class="gd" id="game-description">
  <h1 class="gd-title"><?php echo e($details['heading']); ?></h1>
  <div class="gd-lead"><?php echo $details['description']; ?></div>
  <div class="gd-columns">
<?php if ($details['controls']) { ?>
    <div class="gd-controls">
      <h2><?php echo $mmsgTitle; ?> controls</h2>
<?php foreach ($details['controls'] as $group) { ?>
<?php if ($group['title'] !== '') { ?>
      <h3><?php echo e($group['title']); ?></h3>
<?php } ?>
      <ul>
<?php foreach ($group['controls'] as $control) { ?>
        <li>
<?php if ($control['keys']) { ?>
          <span class="gd-keys"><?php
            echo $control['before'] !== '' ? '<span>' . e($control['before']) . '</span> ' : '';
            echo implode(' <span>or</span> ', array_map(
                fn ($keys) => '<span class="gd-combo">' . implode(' ', array_map('game_key_html', $keys)) . '</span>',
                $control['keys']
            ));
          ?></span>
<?php } ?>
          <span class="gd-action"><?php echo $control['action']; ?></span>
        </li>
<?php } ?>
      </ul>
<?php } ?>
    </div>
<?php } ?>
    <div class="gd-text">
<?php if ($details['how_to_play'] !== '') { ?>
      <h2>How to play <?php echo $mmsgTitle; ?></h2>
      <?php echo $details['how_to_play']; ?>
<?php } ?>
<?php if ($details['tips'] !== '') { ?>
      <div class="gd-tips">
        <h2><?php echo $mmsgTitle; ?> tips</h2>
        <?php echo $details['tips']; ?>
      </div>
<?php } ?>
    </div>
  </div>
<?php if ($details['credits'] !== '' || !empty($details['privacy_url'])) { ?>
  <div class="gd-credits">
<?php if ($details['credits'] !== '') { ?>
    <h2>Credits</h2>
    <?php echo $details['credits']; ?>
<?php } ?>
<?php if (!empty($details['privacy_url'])) { ?>
    <p><a href="<?php echo e($details['privacy_url']); ?>"><?php echo $mmsgTitle; ?> privacy policy</a></p>
<?php } ?>
  </div>
<?php } ?>
</section>
