<?php
/*
 * Site footer, shared by every page. Styles: css/site-footer.css.
 * Optional before including: $footerClass ("footer2" = slim bar fixed to the
 * bottom of the screen, for full-screen game pages), $privacyUrl (default the
 * site privacy policy).
 *
 * terms.html, privacyPolicy.html and contactform.html are plain HTML and carry
 * a copy of this markup; keep them in step (tests/e2e/pages.spec.js checks).
 */
$footerClass = $footerClass ?? 'footer';
$privacyUrl = $privacyUrl ?? '/privacyPolicy.html';
$footerSlim = $footerClass === 'footer2';
?>
<link rel="stylesheet" href="/css/site-footer.css">
<script src="/js/webmcp.js" defer></script>
<footer id="site-footer" class="site-footer<?php echo $footerSlim ? ' site-footer-slim' : ''; ?>">
<?php if (!$footerSlim) { ?>
  <div class="site-footer-inner">
    <div class="site-footer-brand">
      <a class="site-footer-logo" href="/index.php"><picture><source srcset="/Icons/mms-gaming-co-logo-192.webp" type="image/webp"><img src="/Icons/mms-gaming-co-logo-192.png" alt="MM's Gaming Co. logo" width="96" height="85" loading="lazy"></picture></a>
      <p>Independent studio that develops, publishes and markets indie games.</p>
    </div>
    <nav class="site-footer-links" aria-label="Footer">
      <a href="/Unity-Games.php">Our Games</a>
      <a href="/Free-Games.php">Free Games</a>
      <a href="/blog/">Blog</a>
      <a href="/about.php">About</a>
      <a href="/contactform.html">Contact Us!</a>
    </nav>
    <div class="site-footer-social">
      <p>Follow us</p>
      <?php include __DIR__ . '/social-icons.php'; ?>
    </div>
  </div>
<?php } ?>
  <div class="site-footer-bottom">
    <span>© 2019-<?php echo date('Y'); ?> MM's Gaming Community LLC. All Rights Reserved.</span>
    <span class="site-footer-legal"><a href="/sitemap.xml">Sitemap</a> <a href="/terms.html">Terms &amp; Conditions</a> <a href="<?php echo e($privacyUrl); ?>">Privacy Policy</a><?php if ($footerSlim) { ?> <a href="/contactform.html">Contact Us!</a><?php } ?></span>
<?php if ($footerSlim) { include __DIR__ . '/social-icons.php'; } ?>
  </div>
</footer>
