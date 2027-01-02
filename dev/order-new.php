<?php
// Place an order: the game, press kit, trailers and go-live date(s), or for
// the website services, what the page is for.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_require_login($link);
$serviceKey = (string) ($_POST['service'] ?? $_GET['service'] ?? 'spotlight');
if (dev_is_product($serviceKey)) {
    header('Location: products.php');
    exit;
}
if (!dev_service($serviceKey)) {
    $serviceKey = 'spotlight';
}
$website = dev_is_website($serviceKey);
$interactive = $serviceKey === DEV_WEBSITE_INTERACTIVE;
$svc = dev_service($serviceKey);
$errors = [];
$in = ['game_title' => '', 'game_url' => '', 'press_kit_url' => '', 'trailer_urls' => ['', '', ''], 'go_live_date' => '', 'details' => '', 'domain' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && dev_is_verified($acct)) {
    foreach (['game_title', 'game_url', 'press_kit_url', 'go_live_date', 'details', 'domain'] as $k) {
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

dev_page_start($website ? 'Order your website' : 'New order', ['account' => $acct, 'nav' => 'orders']);
?>
<div class="dp-mid">
  <h1><?= $website ? 'Order your website' : 'New order' ?></h1>
  <?php if (!dev_is_verified($acct)): ?>
    <div class="dp-card"><p>Please confirm your email address first: click the link we sent to <strong><?= e($acct['email']) ?></strong>.</p></div>
  <?php else: ?>
  <?php if (!$website): ?><p class="dp-muted">Every order takes 24–72 hours to prepare, so the earliest go-live date is <strong><?= e(dev_date_label(dev_earliest_date())) ?></strong>. Need a website instead? <a href="./#websites">See our websites</a>.</p><?php endif; ?>
  <?php if (isset($errors['form'])): ?><div class="dp-banner dp-bad" role="alert"><?= e($errors['form']) ?></div><?php endif; ?>
  <?php if ($errors && !isset($errors['form'])): ?><div class="dp-banner dp-bad" role="alert">Please fix the highlighted fields below.</div><?php endif; ?>

  <?php if ($website): ?>
  <form class="dp-form" method="post" action="order-new.php" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="service" value="<?= e($serviceKey) ?>">
    <div class="dp-card">
      <div class="dp-setting"><h2 style="margin:0"><?= e($svc['name']) ?></h2><strong><?= e(dev_money($svc['price'])) ?></strong></div>
      <p class="dp-muted" style="margin:8px 0 0"><?= $interactive ? 'One page with one immersive 3D scene that we build for you, with up to three things to try. Two rounds of changes and hosting included.' : 'One page, two rounds of changes, hosting included.' ?> No online checkout or accounts. You pay once, on the next step.</p>
    </div>

    <div class="dp-card">
      <h2>Your website</h2>
      <label for="game_title">Name to show on the website <span class="dp-hint">Your game, studio or business</span></label>
      <input type="text" id="game_title" name="game_title" maxlength="120" autocomplete="organization" required value="<?= e($in['game_title']) ?>"<?= dev_field_aria($errors, 'game_title') ?>>
      <?= dev_field_error($errors, 'game_title') ?>

      <?php if ($interactive): ?>
      <label for="details">What should the 3D scene show? <span class="dp-hint">For example, a room from your game to explore, or a showroom where people change your product’s colors. List up to three things to try. Add the text to show and how to reach you.</span></label>
      <?php else: ?>
      <label for="details">What should the page say? <span class="dp-hint">For a game or studio: what it is, store links and a trailer link. For a business: what you do, your hours and address. Add the contact details to show.</span></label>
      <?php endif; ?>
      <textarea id="details" name="details" maxlength="4000" rows="9"<?= dev_field_aria($errors, 'details') ?>><?= e((string) $in['details']) ?></textarea>
      <?= dev_field_error($errors, 'details') ?>

      <label for="game_url">Current website, store page or social page <span class="dp-hint">Optional</span></label>
      <input type="url" id="game_url" name="game_url" maxlength="500" placeholder="https://" value="<?= e($in['game_url']) ?>"<?= dev_field_aria($errors, 'game_url') ?>>
      <?= dev_field_error($errors, 'game_url') ?>
    </div>

    <div class="dp-card">
      <h2><?= $interactive ? 'Pictures and 3D models' : 'Logo and pictures' ?></h2>
      <label for="press_kit_url">Link to your files <span class="dp-hint">Optional: <?= $interactive ? 'a shared folder with pictures, game art and any 3D models (.glb or .fbx)' : 'a shared Google Drive, Dropbox or iCloud folder' ?></span></label>
      <input type="url" id="press_kit_url" name="press_kit_url" maxlength="500" placeholder="https://" value="<?= e($in['press_kit_url']) ?>"<?= dev_field_aria($errors, 'press_kit_url') ?>>
      <?= dev_field_error($errors, 'press_kit_url') ?>
      <label for="press_kit_file">…or upload them <span class="dp-hint">One .zip or .pdf, up to 25 MB</span></label>
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= DEV_UPLOAD_MAX_BYTES ?>">
      <input type="file" id="press_kit_file" name="press_kit_file" accept=".zip,.pdf,application/zip,application/pdf"<?= dev_field_aria($errors, 'press_kit_file') ?>>
      <?= dev_field_error($errors, 'press_kit_file') ?>
    </div>

    <div class="dp-card">
      <h2>Domain and date</h2>
      <label for="domain">Your domain name <span class="dp-hint">Optional: leave this empty if you don’t have one. Your page gets a free web address, and we can connect a domain later.</span></label>
      <input type="text" id="domain" name="domain" maxlength="253" inputmode="url" autocapitalize="none" spellcheck="false" placeholder="example.com" value="<?= e($in['domain']) ?>"<?= dev_field_aria($errors, 'domain') ?>>
      <?= dev_field_error($errors, 'domain') ?>

      <label for="go_live_date"><?= e(dev_date_label_for($svc)) ?> <span class="dp-hint">The day you’d like to see the first version. The earliest is <?= e(dev_date_label(dev_earliest_date($serviceKey))) ?>.</span></label>
      <input type="date" id="go_live_date" name="go_live_date" min="<?= e(dev_earliest_date($serviceKey)) ?>" max="<?= e(dev_latest_date()) ?>" value="<?= e((string) $in['go_live_date']) ?>"<?= dev_field_aria($errors, 'go_live_date') ?>>
      <?= dev_field_error($errors, 'go_live_date') ?>

      <label class="dp-check"><input type="checkbox" name="agree" value="1"<?= dev_field_aria($errors, 'agree') ?>>
        <span>I may use everything I’m sending, and I understand that the finished page and its files are public on GitHub. I won’t send passwords or private customer information.</span></label>
      <?= dev_field_error($errors, 'agree') ?>

      <div class="dp-actions">
        <button type="submit" class="dp-btn">Continue to payment</button>
        <a href="dashboard.php">Cancel</a>
      </div>
    </div>
  </form>
  <?php else: ?>
  <form class="dp-form" method="post" action="order-new.php" enctype="multipart/form-data" novalidate>
    <div class="dp-card">
      <fieldset class="dp-fieldset">
        <legend class="dp-label" style="margin:0">Service</legend>
        <?php foreach (['Order now' => true, 'Get a quote' => false] as $groupName => $paid): ?>
          <p class="dp-svc-group"><?= e($groupName) ?></p>
          <div class="dp-svc-pick">
            <?php foreach (DEV_SERVICES as $key => $svc): if (dev_is_website($key) || ($svc['price'] !== null) !== $paid) { continue; } ?>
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
  <?php endif; ?>
</div>
<?php dev_page_end(['js/portal.js']); ?>
