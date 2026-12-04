-- Blog post: Imprecision v1.1.0 update.
--
-- Safe to run more than once: it removes any earlier copy of this post, then
-- inserts the current version. "posted" (a DATE) is set to the day you run it,
-- in US Central time (CST, UTC-6; change '-06:00' to '-05:00' during CDT).
--
-- Images live in /blog/images/imprecision-v1-1/ (v1.1 screenshots and key art).
DELETE FROM posts WHERE href = 'Imprecision-v1-1-Update.php';

INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES (
  'Imprecision v1.1 Is Out: Smoother Movement, Smarter Combat and Spider Pounces',
  'Imprecision v1.1.0 is here! Smoother movement, satisfying damage feedback, telegraphed enemy attacks, a pouncing spider, fixed Cyclops hit zones and a moodier Level 2. Out now on Steam, Xbox and iOS, with macOS in review.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/imprecision-v1-1/imprecision-v1-1-feature.jpg',
  'Imprecision v1.1 out now',
  'Imprecision-v1-1-Update.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">Grab your bow, &Ouml;rvar! <strong>Imprecision v1.1.0</strong> just landed, and it is our biggest combat overhaul yet. Movement feels smoother, every hit lands with real feedback, enemies warn you before they strike, and the spiders have learned a nasty new trick. It is out now on <strong>Steam</strong>, <strong>Xbox</strong> and <strong>iOS</strong>, and the <strong>macOS</strong> version is in review right now.</p>

<p>New to Imprecision? It is our first/third person action-adventure rogue-lite set in the Middle Ages. You play as a lone archer, &Ouml;rvar, training to take down the Black Knights of Bj&oslash;rn and defeat King Bj&oslash;rn the Bloodthirsty to take back what is yours.</p>

<ul class="post-game-meta">
  <li><strong>Version:</strong> 1.1.0</li>
  <li><strong>Released:</strong> December 3, 2026</li>
  <li><strong>Platforms:</strong> Steam, Xbox, iOS (macOS in review)</li>
  <li><strong>Price on Steam:</strong> $4.99</li>
</ul>

<ol class="post-toc">
  <li><a href="#combat">Combat that hits harder</a></li>
  <li><a href="#enemies">Enemies that play fair (but still hurt)</a></li>
  <li><a href="#movement">Faster, smoother movement</a></li>
  <li><a href="#fixes">Level 2 lighting and fixes</a></li>
  <li><a href="#play">Where to play</a></li>
</ol>

<h2>Everything in v1.1.0</h2>
<ul class="post-checklist">
  <li>Smoothed player movement</li>
  <li>Damage feedback</li>
  <li>Updated enemy combat</li>
  <li>Telegraphed attacks</li>
  <li>Fixed Cyclops hit zones</li>
  <li>Spider pounce</li>
  <li>Lowered enemy stats</li>
  <li>Raised movement speed</li>
  <li>Fixed the &ldquo;defeat all enemies&rdquo; star not showing</li>
  <li>Level 2 lighting update</li>
  <li>Replaced an AI-generated GIF with a brand-new hand-made one</li>
</ul>

<h2 id="combat">Combat that hits harder</h2>
<p>The headline of this update is <strong>damage feedback</strong>. Every arrow that connects now pops a big damage number right over your target, and enemy health bars drain in front of you, so you always know exactly how much punishment that knight can still take. Landing a clean shot has never felt this good!</p>
<figure>
  <img src="/blog/images/imprecision-v1-1/damage-feedback.jpg" alt="Imprecision v1.1 damage feedback: a big gold 22 damage number pops over an enemy health bar" loading="lazy" width="1200" height="750">
  <figcaption>Hits now pop big damage numbers over your target.</figcaption>
</figure>

<h2 id="enemies">Enemies that play fair (but still hurt)</h2>
<p>Enemy combat got a full update. The biggest change is <strong>telegraphed attacks</strong>: watch for the orange <strong>!</strong> over an enemy&rsquo;s head, because it means a swing is coming. Read it, dodge it, and punish them with an arrow to the face.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/imprecision-v1-1/telegraphed-attack.jpg" alt="A Black Knight with an orange exclamation mark over its head, warning of an incoming attack" loading="lazy" width="1200" height="750">
    <figcaption>See the <strong>!</strong>? Get out of the way.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/imprecision-v1-1/knight-duel.jpg" alt="Orvar aims his bow at a Black Knight beneath a glowing tree at night" loading="lazy" width="1200" height="750">
    <figcaption>Squaring off with a Black Knight.</figcaption>
  </figure>
</div>
<p>The forest spiders also have a brand-new <strong>pounce</strong>, so do not let them get too close! To balance things out, <strong>enemy stats have been lowered</strong>, and the <strong>Cyclops hit zones are fixed</strong>, so your well-aimed shots finally count where they should.</p>
<figure>
  <img src="/blog/images/imprecision-v1-1/spider-pounce.jpg" alt="Two giant spiders with glowing red eyes creep toward the player in a dark forest" loading="lazy" width="1200" height="750">
  <figcaption>Those red eyes mean trouble. Spiders can now pounce.</figcaption>
</figure>
<div class="post-tip"><p><strong>Tip:</strong> keep moving. With the new pounce, standing still around spiders is the fastest way to lose a chunk of health.</p></div>

<h2 id="movement">Faster, smoother movement</h2>
<p>&Ouml;rvar now moves faster and a whole lot smoother. Strafing around a knight, lining up a shot and backing away from a pounce all feel tighter, whether you play in first or third person.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/imprecision-v1-1/third-person.jpg" alt="Orvar in third person running up wooden steps toward castle walls at night" loading="lazy" width="1200" height="750">
    <figcaption>Third person: on the move toward the castle.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/imprecision-v1-1/villager.jpg" alt="A bearded villager in a pointed hat stands near the player in a moonlit forest clearing" loading="lazy" width="1200" height="750">
    <figcaption>First person: not everyone in the forest wants to fight.</figcaption>
  </figure>
</div>

<h2 id="fixes">Level 2 lighting and fixes</h2>
<p>Level 2 got a <strong>lighting update</strong> that makes the night feel even moodier, with glowing torches cutting through the dark. We also fixed the <strong>star for defeating all enemies</strong> not showing, so completionists can finally collect it. And yes, we swapped an AI-generated GIF for a brand-new one we made ourselves. Hand-made all the way!</p>

<h2 id="play">Where to play</h2>
<p>Imprecision v1.1 is out now on <strong>Steam</strong>, <strong>Xbox</strong> and <strong>iOS</strong>. The <strong>macOS</strong> version is in review, and we will let you know the moment it is live.</p>
<iframe src="https://store.steampowered.com/widget/2466820/" title="Imprecision on Steam" loading="lazy" width="100%" height="190" style="border:0;max-width:646px;display:block;margin:0 0 16px;"></iframe>
<p>
  <a class="post-play-btn" href="https://store.steampowered.com/app/2466820/Imprecision/" target="_blank" rel="noopener">Get it on Steam</a>
  <a class="post-play-btn" href="https://www.xbox.com/en-us/games/store/imprecision-early-access/9pftxqfp0p4w" target="_blank" rel="noopener">Get it on Xbox</a>
  <a class="post-play-btn" href="/Imprecision/">All platforms</a>
</p>

<div class="post-callout">
  <figure>
    <img src="/blog/images/imprecision-v1-1/imprecision-key-art.jpg" alt="Imprecision key art: Orvar the archer with his bow in a torch-lit voxel forest" loading="lazy" width="1200" height="675">
  </figure>
  <div>
    <h3>Tell us what you think!</h3>
    <p>We read every bit of feedback. Found a bug, beat a knight in style, or have an idea for the next update? <a href="/contactform.html">Get in touch</a>, and if you are enjoying the game, a review on Steam helps us a ton.</p>
    <p><a class="post-play-btn" href="/Imprecision/">Visit the Imprecision page</a></p>
  </div>
</div>

<p>Want more Imprecision? Catch up on <a href="/blog/Imprecision-Enemies-Xbox-Steam-Early-Access.php">the enemies of Imprecision</a> and <a href="/blog/Precision-Imprecision-Modes-and-Updates.php">the Precision and Imprecision modes</a>. Thank you to everyone playing. Now go take back what is yours!</p>

<div class="post-sources">
  <h2>Patch notes</h2>
  <ul>
    <li><a href="https://store.steampowered.com/news/app/2466820/view/698783137904198169?l=english" target="_blank" rel="noopener">Imprecision v1.1 on Steam</a></li>
  </ul>
</div>

</div>'
);
