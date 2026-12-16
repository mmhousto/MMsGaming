<?php
/*
 * Home page "Welcome" section: who we are, what we offer and what it costs.
 * Edit prices and packages here; styles are in css/studio.css.
 */
$studioMarketingMore = [
    ['Single Shot', 'One custom X post about your game.', 'from $3'],
    ['Thread Builder', 'A 5&ndash;8 post X thread on your game&rsquo;s features or dev story.', 'from $10'],
    ['Trailer / GIF Cut', 'Short clips or GIFs cut from your footage, ready to post.', 'from $10'],
    ['Launch Day Blitz', '3&ndash;5 posts on launch day plus a short thread.', 'from $15'],
    ['Wishlist Push', 'Posts timed to your Steam page going live, a demo or Next Fest.', 'from $15'],
    ['Store Page Polish', 'We rewrite your Steam or itch.io description and tags.', 'from $20'],
    ['Press Kit Lite', 'A one-page press kit: description, screenshots, key facts and links.', 'from $25'],
    ['30-Day Signal Boost', 'A daily X post for a whole month.', 'from $60'],
];
?>
<link rel="stylesheet" href="/css/studio.css">
<section class="studio" id="studio" aria-labelledby="studio-title">

  <header class="studio-hero">
    <h1 class="studio-title" id="studio-title">Welcome to MM&rsquo;s Gaming Community!</h1>
    <p class="studio-lead">We are an independent studio that <strong>develops, publishes and markets</strong> indie games.</p>
    <p class="studio-sub">Building your first game, getting it onto stores or finding players for it? We can help with every step.</p>
    <div class="studio-cta">
      <a class="studio-btn" href="/contactform.html">Reach out to us</a>
      <a class="studio-btn studio-btn-ghost" href="#studio-pricing">See pricing</a>
    </div>
  </header>

  <div class="studio-pillars">
    <div class="studio-pillar">
      <i class="fa fa-code" aria-hidden="true"></i>
      <h3>Development</h3>
      <p>Unity development, platform integrations, multiplayer and QA.</p>
    </div>
    <div class="studio-pillar">
      <i class="fa fa-rocket" aria-hidden="true"></i>
      <h3>Publishing</h3>
      <p>Store pages, submissions and compliance on every major platform.</p>
    </div>
    <div class="studio-pillar">
      <i class="fa fa-bullhorn" aria-hidden="true"></i>
      <h3>Marketing <span class="studio-new">New</span></h3>
      <p>Blog features and X posts that put your game in front of players.</p>
    </div>
  </div>

  <h2 class="studio-heading" id="studio-pricing">Publishing &amp; Hosting</h2>
  <div class="studio-plans">
    <div class="studio-plan">
      <h3>Browser Game Hosting</h3>
      <p class="studio-price">FREE</p>
      <ul class="studio-list">
        <li>Your WebGL, HTML5, .io or Unity game hosted on our site</li>
        <li>Your own game page</li>
        <li>Players earn points while they play</li>
      </ul>
    </div>
    <div class="studio-plan">
      <h3>Publishing Package</h3>
      <p class="studio-price">$20 <span>/ platform</span></p>
      <ul class="studio-list">
        <li>Game / app store page creation</li>
        <li>Initial app submission</li>
        <li>Compliance checks</li>
        <li>A social media post for your launch</li>
      </ul>
      <p class="studio-platforms-label">Available for:</p>
      <div class="studio-tags">
        <span>iOS</span><span>Android</span><span>macOS</span><span>Meta Quest</span><span>Microsoft Creators Program</span><span>Steam</span>
      </div>
    </div>
    <div class="studio-plan studio-plan-featured">
      <span class="studio-ribbon">Best value</span>
      <h3>Premium Publishing</h3>
      <p class="studio-price">10% <span>revenue share</span></p>
      <ul class="studio-list">
        <li>Every publishing package, on every platform</li>
        <li>Unlimited updates</li>
        <li>Post-launch support</li>
        <li>Weekly social media posts</li>
      </ul>
      <p class="studio-note">No upfront cost: we take 10% of the revenue from your game&rsquo;s sales.</p>
    </div>
  </div>

  <h2 class="studio-heading">Indie Game Marketing <span class="studio-new">New</span></h2>
  <p class="studio-intro">Get your game seen on our <a href="/blog/">indie gaming news blog</a> and on X at <a href="https://x.com/MMs_Gaming_Co" target="_blank" rel="noopener">@MMs_Gaming_Co</a>.</p>
  <div class="studio-plans">
    <div class="studio-plan studio-plan-featured">
      <span class="studio-ribbon">Most popular</span>
      <h3>Spotlight Combo</h3>
      <p class="studio-price">$5</p>
      <ul class="studio-list">
        <li>A blog post about your game</li>
        <li>An X post linking to it</li>
      </ul>
    </div>
    <div class="studio-plan">
      <h3>7-Day Signal Boost</h3>
      <p class="studio-price">$20</p>
      <ul class="studio-list">
        <li>A custom X post about your game every day for a week</li>
      </ul>
    </div>
  </div>

  <h3 class="studio-subheading">More marketing services</h3>
  <div class="studio-menu">
<?php foreach ($studioMarketingMore as [$name, $desc, $price]) { ?>
    <div class="studio-menu-item">
      <div><strong><?php echo $name; ?></strong><br><span><?php echo $desc; ?></span></div>
      <span class="studio-menu-price"><?php echo $price; ?></span>
    </div>
<?php } ?>
  </div>

  <h2 class="studio-heading">Unity Game Development</h2>
  <div class="studio-dev">
    <div class="studio-dev-group">
      <h3><i class="fa fa-mobile" aria-hidden="true"></i> Platform integration</h3>
      <ul class="studio-list">
        <li>iOS Game Center</li>
        <li>Google Play Games Services</li>
        <li>Steam SDK</li>
        <li>Cross-platform development</li>
      </ul>
    </div>
    <div class="studio-dev-group">
      <h3><i class="fa fa-users" aria-hidden="true"></i> Multiplayer</h3>
      <ul class="studio-list">
        <li>Photon (PUN)</li>
        <li>Netcode for GameObjects</li>
      </ul>
    </div>
    <div class="studio-dev-group">
      <h3><i class="fa fa-wrench" aria-hidden="true"></i> Expertise</h3>
      <ul class="studio-list">
        <li>Game design, mechanics and UX consultation</li>
        <li>Code review and performance optimization</li>
        <li>QA testing</li>
      </ul>
    </div>
  </div>

  <div class="studio-final">
    <p>Development work is quoted per project.</p>
    <a class="studio-btn" href="/contactform.html">Contact us for pricing &amp; payment</a>
  </div>
</section>
