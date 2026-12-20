<?php
// Place an order: the game, press kit, trailers and go-live date(s).
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_require_login($link);
$serviceKey = (string) ($_POST['service'] ?? $_GET['service'] ?? 'spotlight');
if (!dev_service($serviceKey)) {
    $serviceKey = 'spotlight';
}
$errors = [];
$in = ['game_title' => '', 'game_url' => '', 'press_kit_url' => '', 'trailer_urls' => ['', '', ''], 'go_live_date' => '', 'details' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && dev_is_verified($acct)) {
    foreach (['game_title', 'game_url', 'press_kit_url', 'go_live_date', 'details'] as $k) {
        $in[$k] = is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
    }
    $in['trailer_urls'] = array_pad(array_slice(array_map(function ($v) { return is_string($v) ? $v : ''; }, (array) ($_POST['trailer_urls'] ?? [])), 0, 3), 3, '');
    $file = isset($_FILES['press_kit_file']) && is_array($_FILES['press_kit_file']) ? $_FILES['press_kit_file'] : null;
    if (rate_count($link, 'dev_order', (string) $acct['id'], null, 3600) >= 10) {
        $errors['form'] = 'You’ve placed a lot of orders in the last hour. Please wait a little and try again.';
    } else {
        [$clean, $errors] = dev_validate_order($serviceKey, $_POST, $file);
        if (!$errors) {
            rate_record($link, 'dev_order', (string) $acct['id']);
            try {
                $order = dev_create_order($link, $acct, $clean, $file);
                header('Location: order.php?ref=' . rawurlencode($order['ref']));
                exit;
            } catch (Throwable $t) {
                error_log('MMsGaming: developer order failed: ' . $t->getMessage());
                $errors['form'] = 'We couldn’t save your order. Please try again, or email ' . SITE_EMAIL . '.';
            }
        }
    }
}

dev_page_start('New order', ['account' => $acct, 'nav' => 'orders']);
?>
<div class="dp-mid">
  <h1>New order</h1>
  <?php if (!dev_is_verified($acct)): ?>
    <div class="dp-card"><p>Please confirm your email address first: click the link we sent to <strong><?= e($acct['email']) ?></strong>.</p></div>
  <?php else: ?>
  <p class="dp-muted">Every order takes 24–72 hours to prepare, so the earliest go-live date is <strong><?= e(dev_date_label(dev_earliest_date())) ?></strong>.</p>
  <?php if (isset($errors['form'])): ?><div class="dp-banner dp-bad" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>
  <?php if ($errors && !isset($errors['form'])): ?><div class="dp-banner dp-bad" role="alert">Please fix the highlighted fields below.</div><?php endif; ?>

  <form class="dp-form" method="post" action="order-new.php" enctype="multipart/form-data" novalidate>
    <div class="dp-card">
      <fieldset class="dp-fieldset">
        <legend class="dp-label" style="margin:0">Service</legend>
        <?php foreach (['Order now' => true, 'Get a quote' => false] as $groupName => $paid): ?>
          <p class="dp-svc-group"><?= e($groupName) ?></p>
          <div class="dp-svc-pick">
            <?php foreach (DEV_SERVICES as $key => $svc): if (($svc['price'] !== null) !== $paid) { continue; } ?>
              <label>
                <input type="radio" name="service" value="<?= e($key) ?>" data-dates="<?= e($svc['dates']) ?>" data-date-label="<?= e(dev_date_label_for($svc)) ?>" data-needs="<?= e(implode(' ', $svc['needs'] ?? [])) ?>" data-quote="<?= $svc['price'] === null ? '1' : '0' ?>"<?= $key === $serviceKey ? ' checked' : '' ?>>
                <strong><?= e($svc['name']) ?></strong>
                <span><?= $svc['price'] !== null ? e(dev_money($svc['price'])) : e($svc['from']) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </fieldset>
    </div>

    <div class="dp-card">
      <h2>Your game</h2>
      <label for="game_title">Game title</label>
      <input type="text" id="game_title" name="game_title" maxlength="120" required value="<?= e($in['game_title']) ?>"<?= dev_field_aria($errors, 'game_title') ?>>
      <?= dev_field_error($errors, 'game_title') ?>

      <label for="game_url">Store or website link <span class="dp-hint" data-store-hint>Steam, itch.io, App Store, Google Play… Optional</span></label>
      <input type="url" id="game_url" name="game_url" maxlength="500" placeholder="https://" value="<?= e($in['game_url']) ?>"<?= dev_field_aria($errors, 'game_url') ?>>
      <?= dev_field_error($errors, 'game_url') ?>

      <label for="press_kit_url">Press kit link <span class="dp-hint" data-kit-hint>A press kit page, Google Drive, Dropbox…</span></label>
      <input type="url" id="press_kit_url" name="press_kit_url" maxlength="500" placeholder="https://" value="<?= e($in['press_kit_url']) ?>"<?= dev_field_aria($errors, 'press_kit_url') ?>>
      <?= dev_field_error($errors, 'press_kit_url') ?>
      <label for="press_kit_file">…or upload your press kit <span class="dp-hint">.zip or .pdf, up to 25 MB</span></label>
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= DEV_UPLOAD_MAX_BYTES ?>">
      <input type="file" id="press_kit_file" name="press_kit_file" accept=".zip,.pdf,application/zip,application/pdf"<?= dev_field_aria($errors, 'press_kit_file') ?>>
      <?= dev_field_error($errors, 'press_kit_file') ?>

      <label for="trailer_0"><span data-trailer-label>Gameplay trailers</span> <span class="dp-hint" data-trailer-hint>YouTube, Vimeo or Steam links. Up to 3</span></label>
      <?php for ($i = 0; $i < 3; $i++): ?>
        <input type="url" id="trailer_<?= $i ?>" name="trailer_urls[]" maxlength="500" placeholder="https://" value="<?= e($in['trailer_urls'][$i] ?? '') ?>"<?= $i > 0 ? ' style="margin-top:8px"' : '' ?><?= $i === 0 ? dev_field_aria($errors, 'trailer_urls') : '' ?> aria-label="Gameplay trailer <?= $i + 1 ?>">
      <?php endfor; ?>
      <?= dev_field_error($errors, 'trailer_urls') ?>
    </div>

    <div class="dp-card">
      <h2>When and what</h2>
      <label for="go_live_date"><span data-date-name>Go-live date</span> <span class="dp-hint" data-date-hint>The day your post goes live (America/Chicago time).</span></label>
      <input type="date" id="go_live_date" name="go_live_date" min="<?= e(dev_earliest_date()) ?>" max="<?= e(dev_latest_date()) ?>" value="<?= e((string) $in['go_live_date']) ?>"<?= dev_field_aria($errors, 'go_live_date') ?>>
      <?= dev_field_error($errors, 'go_live_date') ?>

      <label for="details"><span data-details-label>Notes for us</span> <span class="dp-hint" data-details-hint>Optional: anything to mention or avoid, your X handle, hashtags…</span></label>
      <textarea id="details" name="details" maxlength="4000"<?= dev_field_aria($errors, 'details') ?>><?= e((string) $in['details']) ?></textarea>
      <?= dev_field_error($errors, 'details') ?>

      <label class="dp-check"><input type="checkbox" name="agree" value="1"<?= dev_field_aria($errors, 'agree') ?>>
        <span>I own or have the rights to this game and the material I’m sending, and MM’s Gaming may use it to promote the game.</span></label>
      <?= dev_field_error($errors, 'agree') ?>

      <div class="dp-actions">
        <button type="submit" class="dp-btn" data-submit-label>Continue to payment</button>
        <a href="dashboard.php">Cancel</a>
      </div>
    </div>
  </form>
  <?php endif; ?>
</div>
<?php dev_page_end(['js/portal.js']); ?>
