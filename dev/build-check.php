<?php
/*
 * Free build check (dev.mms-gaming.com/build-check): checks a finished game
 * build in the visitor's own browser. The script is made in the private
 * Side-Hustles repository (products/build-preflight); don't edit it here.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_current($link);
$pro = DEV_PRODUCTS['build-preflight'];
$title = 'Free 16 KB page size and build check for Unity and other games';
$description = 'Check an APK, AAB, IPA, web or desktop game build for 16 KB page size, target API level, leaked keys and files that should not ship. Runs in your browser; nothing is uploaded.';
$url = DEV_URL . '/build-check';
dev_page_start($title, [
    'account' => $acct, 'index' => true, 'canonical' => '/build-check', 'nav' => 'build-check', 'description' => $description,
    'head' => seo_json_ld(['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => 'Game build check', 'url' => $url,
        'description' => $description, 'applicationCategory' => 'DeveloperApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => DEV_CURRENCY]]) . "\n",
]);
// On top of the portal's own policy: this page can't send anything anywhere, whatever its script does.
header("Content-Security-Policy: default-src 'self'; connect-src 'none'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://mms-gaming.com; object-src 'none'", false);
?>
<div class="dp-wide">
  <section class="dp-hero">
    <h1>Will the store take your build?</h1>
    <p>Find out before you upload. Check any Android, iPhone, web or desktop game for store rules, leaked keys and files that should not ship.</p>
  </section>
  <div class="bc-drop" id="bc-drop">
    <p><strong>Drop your build here</strong></p>
    <p class="dp-muted">.apk, .aab, .ipa or .zip, or a folder with a web or desktop build</p>
    <div class="dp-cta">
      <label class="dp-btn">Choose a file<input type="file" id="bc-file" accept=".apk,.aab,.ipa,.zip"></label>
      <label class="dp-btn dp-btn-ghost">Choose a folder<input type="file" id="bc-folder" webkitdirectory></label>
    </div>
    <p class="dp-small dp-muted">Your build stays on your device. This page is blocked from sending data anywhere.</p>
  </div>
  <p class="bc-status" id="bc-status" role="status"></p>
  <noscript><p class="dp-banner dp-warn">The check runs in your browser and needs JavaScript.</p></noscript>
  <div id="bc-result" class="bc-result"></div>

  <h2>New on February 1, 2027: the 16 KB rule</h2>
  <p>From that day, Google Play refuses updates to games that target Android 15 or newer if their native code does not support <a href="https://developer.android.com/guide/practices/page-sizes" rel="noopener">16 KB memory pages</a>. Unity games are native code, and one old plugin is enough to fail. This check names the library, who makes it and what to update.</p>

  <h2>What it checks</h2>
  <ul class="bc-list">
    <li><strong>Android:</strong> 16 KB pages, target API level, debuggable builds, the debug key, missing ARM64, sensitive permissions</li>
    <li><strong>iPhone and iPad:</strong> the SDK and minimum iOS version, privacy manifest, permission texts, development signing</li>
    <li><strong>Web:</strong> server headers, download size, public debug information</li>
    <li><strong>Every build:</strong> keys for AWS, Stripe, OpenAI, Discord and others, database passwords, debug symbols, “do not ship” folders, and Unity versions with the CVE-2025-59489 security hole</li>
  </ul>
  <p class="dp-muted">A clean result is not a promise that a store will approve your game. Keys inside scenes packed by Unity can’t be found, and the result says so when that is the case.</p>

  <div class="dp-card dp-setting">
    <div>
      <h2 style="margin:0 0 4px">Check all your builds in one go</h2>
      <p style="margin:0"><?= e($pro['name']) ?> is an app for your computer. Drop in several builds, save reports for your team, and add the same checks to your build server.</p>
    </div>
    <a class="dp-btn" href="downloads#build-preflight">See the <?= e(dev_money($pro['price'])) ?> version</a>
  </div>
</div>
<?php dev_page_end(['js/build-check.js']); ?>
