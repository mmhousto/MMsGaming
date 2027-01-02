<?php
/*
 * Site footer, shared by every page. Styles: css/site-footer.css.
 * Optional before including: $footerClass ("footer2" = slim bar fixed to the
 * bottom of the screen, for full-screen game pages), $privacyUrl (default the
 * site privacy policy), $footerBase (put before every site link; the developer
 * portal at dev.mms-gaming.com sets it to SITE_URL so links reach the main site),
 * $footerAssets (put before the footer's stylesheet and logo; default $footerBase.
 * The portal sets it to '' and serves its own copies from dev/css and dev/Icons,
 * so its pages never wait on the main site to load).
 *
 * terms.html, privacyPolicy.html and contactform.html are plain HTML and carry
 * a copy of this markup; keep them in step (tests/e2e/pages.spec.js checks).
 */
$footerClass = $footerClass ?? 'footer';
$privacyUrl = $privacyUrl ?? (($footerBase ?? '') . '/privacyPolicy.html');
$footerSlim = $footerClass === 'footer2';
$fb = e($footerBase ?? '');
$fa = e($footerAssets ?? ($footerBase ?? ''));
?>
<link rel="stylesheet" href="<?php echo $fa; ?>/css/site-footer.css">
<?php if ($fb === '') { ?><script src="<?php echo e(dev_asset(dirname(__DIR__), '/js/webmcp.js')); ?>" defer></script><?php } ?>
<footer id="site-footer" class="site-footer<?php echo $footerSlim ? ' site-footer-slim' : ''; ?>">
<?php if (!$footerSlim) { ?>
  <div class="site-footer-inner">
    <div class="site-footer-brand">
      <a class="site-footer-logo" href="<?php echo $fb; ?>/index.php"><picture><source srcset="<?php echo $fa; ?>/Icons/mms-gaming-co-logo-192.webp" type="image/webp"><img src="<?php echo $fa; ?>/Icons/mms-gaming-co-logo-192.png" alt="MM's Gaming Co. logo" width="96" height="85" loading="lazy"></picture></a>
      <p>Independent studio that develops, publishes and markets indie games.</p>
      <address class="site-footer-contact" id="site-footer-contact">
        <?php echo e(SITE_ADDRESS['streetAddress']); ?><br>
        <?php echo e(SITE_ADDRESS['addressLocality'] . ', ' . SITE_ADDRESS['addressRegion'] . ' ' . SITE_ADDRESS['postalCode']); ?><br>
        <a href="tel:<?php echo e(SITE_PHONE); ?>"><?php echo e(site_phone_display()); ?></a>
      </address>
    </div>
    <nav class="site-footer-links" aria-label="Footer">
      <a href="<?php echo $fb; ?>/Unity-Games.php">Our Games</a>
      <a href="<?php echo $fb; ?>/Free-Games.php">Free Games</a>
      <a href="<?php echo $fb; ?>/blog/">Blog</a>
      <a href="<?php echo e(DEV_URL); ?>/">Developer Portal</a>
      <a href="<?php echo $fb; ?>/about.php">About</a>
      <a href="<?php echo $fb; ?>/contactform.html">Contact Us!</a>
    </nav>
    <div class="site-footer-social">
      <p>Follow us</p>
      <?php include __DIR__ . '/social-icons.php'; ?>
    </div>
  </div>
<?php } ?>
  <div class="site-footer-bottom">
    <span>© 2019-<?php echo (new DateTime('now', new DateTimeZone('America/Chicago')))->format('Y'); ?> MM's Gaming Community LLC. All Rights Reserved.</span>
    <span class="site-footer-legal"><a href="<?php echo $fb; ?>/sitemap.xml">Sitemap</a> <a href="<?php echo $fb; ?>/terms.html">Terms &amp; Conditions</a> <a href="<?php echo e($privacyUrl); ?>">Privacy Policy</a><?php if ($footerSlim) { ?> <a href="<?php echo $fb; ?>/contactform.html">Contact Us!</a><?php } ?></span>
<?php if ($footerSlim) { include __DIR__ . '/social-icons.php'; } ?>
  </div>
</footer>
