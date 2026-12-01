-- Blog post: this week in indie games, December 1-7, 2026.
--
-- Safe to run more than once: it removes any earlier copy of this post, then
-- inserts the current version. "posted" (a DATE) is set to the day you run it,
-- in US Central time (CST, UTC-6; change '-06:00' to '-05:00' during CDT).
--
-- Images live in /blog/images/indie-week-dec-1-2026/ (each game's official
-- Steam header art).
DELETE FROM posts WHERE href = 'This-Week-in-Indie-Games-December-1-2026.php';

INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES (
  'This Week in Indie Games: December 1-7, 2026',
  'Cats with guns, raccoon heists, a survival trip to Mars and a deckbuilder full of birds. Here are the indie games launching on Steam this week that we think deserve your attention.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/indie-week-dec-1-2026/indie-week-feature.jpg',
  'This week in indie games, December 1 to 7, 2026',
  'This-Week-in-Indie-Games-December-1-2026.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">December is off to a wild start! This week brings a heavily armed cat, a gang of raccoon thieves, a co-op trip into the depths of Mars and plenty more. Here are the new indie games on Steam we think you should know about, in release order.</p>

<p>Looking for the bigger December releases like <strong>Hela: of Mice &amp; Magic</strong> and <strong>Apple Crumble</strong>? We covered those in our <a href="/blog/Indie-Games-December-2026.php">December indie preview</a>.</p>

<ol class="post-toc">
  <li><a href="#pistol-cat">Pistol Cat</a>: December 1</li>
  <li><a href="#aita">Aita: The Dark Domain</a>: December 1</li>
  <li><a href="#ship-or-burn">Ship or Burn! Coop Express</a>: December 1</li>
  <li><a href="#sparrow-warfare">Sparrow Warfare</a>: December 1</li>
  <li><a href="#blind-descent">Blind Descent</a>: December 2 (Early Access)</li>
  <li><a href="#dumpster-gang">Dumpster Gang</a>: December 3</li>
  <li><a href="#sombras">SOMBRAS: negative frames</a>: December 3</li>
  <li><a href="#the-journey-home">The Journey Home</a>: December 3</li>
</ol>

<h2 id="pistol-cat">Pistol Cat</h2>
<div class="post-game-card">
  <figure>
    <img src="/blog/images/indie-week-dec-1-2026/pistol-cat.jpg" alt="Pistol Cat key art: a cat holding a pistol on a sunny island" loading="lazy" width="460" height="215">
    <figcaption>Image: MorphLand</figcaption>
  </figure>
  <div>
    <ul class="post-game-meta">
      <li><strong>Release:</strong> December 1</li>
      <li><strong>Developer:</strong> MorphLand</li>
      <li><strong>Platforms:</strong> PC, Mac</li>
    </ul>
    <p>The developers describe it as &ldquo;like Animal Crossing but really stupid and physics based,&rdquo; and honestly, we are sold. You are a heavily armed cat exploring a cozy but chaotic island town: find items that give you new abilities, get rich, farm, and collect costumes and accessories.</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/4701810/" target="_blank" rel="noopener">Pistol Cat on Steam</a></p>
  </div>
</div>
<figure>
  <div class="post-video">
    <iframe src="https://www.youtube-nocookie.com/embed/1HHV5UW31Yw" title="Pistol Cat gameplay trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
  <figcaption>Gameplay trailer. Video: MorphLand</figcaption>
</figure>

<h2 id="aita">Aita: The Dark Domain</h2>
<div class="post-game-card">
  <figure>
    <img src="/blog/images/indie-week-dec-1-2026/aita.jpg" alt="Aita: The Dark Domain key art with playing cards and a dark castle" loading="lazy" width="460" height="215">
    <figcaption>Image: Tommyruin / Hubble House Games</figcaption>
  </figure>
  <div>
    <ul class="post-game-meta">
      <li><strong>Release:</strong> December 1</li>
      <li><strong>Players:</strong> 1 to 4, co-op</li>
      <li><strong>Platforms:</strong> PC, Mac</li>
    </ul>
    <p>A co-op card roguelite with a clever twist: every card is both an attack and part of your survival. Spend cards to strike, but save enough to survive the counterattack, then combine suit powers with more than 100 Blessings. Bring up to three friends along for the run.</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/4730130/" target="_blank" rel="noopener">Aita on Steam</a></p>
  </div>
</div>

<h2 id="ship-or-burn">Ship or Burn! Coop Express</h2>
<div class="post-game-card">
  <figure>
    <img src="/blog/images/indie-week-dec-1-2026/ship-or-burn.jpg" alt="Ship or Burn! key art: characters on a delivery train fleeing a zombie" loading="lazy" width="460" height="215">
    <figcaption>Image: Again Games / Vitamindi</figcaption>
  </figure>
  <div>
    <ul class="post-game-meta">
      <li><strong>Release:</strong> December 1</li>
      <li><strong>Players:</strong> 1 to 4, online co-op</li>
      <li><strong>Platforms:</strong> PC</li>
    </ul>
    <p>Run a delivery train across a dangerous open world full of zombies, and keep the cargo safe. Out of fuel? Toss someone&rsquo;s parcel, a zombie or your most annoying friend into the firebox. As the game puts it: &ldquo;Someone&rsquo;s order burned? At least the train made it!&rdquo;</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/4595980/" target="_blank" rel="noopener">Ship or Burn! on Steam</a></p>
  </div>
</div>

<h2 id="sparrow-warfare">Sparrow Warfare</h2>
<div class="post-game-card">
  <figure>
    <img src="/blog/images/indie-week-dec-1-2026/sparrow-warfare.jpg" alt="Sparrow Warfare key art with a rooster and flying birds" loading="lazy" width="460" height="215">
    <figcaption>Image: NEON AURELIUS</figcaption>
  </figure>
  <div>
    <ul class="post-game-meta">
      <li><strong>Release:</strong> December 1</li>
      <li><strong>Genre:</strong> Deckbuilder</li>
      <li><strong>Platforms:</strong> PC, Mac</li>
    </ul>
    <p>A synergy-rich deckbuilder where you play ever-crazier combinations of three tiles to free the birds. If you love finding the one combo that breaks a run wide open, this one is for you.</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/3473440/" target="_blank" rel="noopener">Sparrow Warfare on Steam</a></p>
  </div>
</div>

<h2 id="blind-descent">Blind Descent</h2>
<div class="post-game-card">
  <figure>
    <img src="/blog/images/indie-week-dec-1-2026/blind-descent.jpg" alt="Blind Descent key art: an explorer resting among strange alien plants" loading="lazy" width="460" height="215">
    <figcaption>Image: Pokuch / META Publishing</figcaption>
  </figure>
  <div>
    <ul class="post-game-meta">
      <li><strong>Release:</strong> December 2, Early Access</li>
      <li><strong>Players:</strong> Solo or 4-player co-op</li>
      <li><strong>Platforms:</strong> PC</li>
    </ul>
    <p>An open-world survival adventure deep beneath the surface of Mars. Search for a missing team solo or with up to three friends, build custom tools and upgrade your base as you uncover what is waiting in the Martian depths.</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/1209970/" target="_blank" rel="noopener">Blind Descent on Steam</a></p>
  </div>
</div>
<figure>
  <div class="post-video">
    <iframe src="https://www.youtube-nocookie.com/embed/g4MYrTG3wzo" title="Blind Descent release date trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
  <figcaption>Release date trailer. Video: META Publishing</figcaption>
</figure>

<h2 id="dumpster-gang">Dumpster Gang</h2>
<div class="post-game-card">
  <figure>
    <img src="/blog/images/indie-week-dec-1-2026/dumpster-gang.jpg" alt="Dumpster Gang key art: a gang of raccoons sneaking through a house" loading="lazy" width="460" height="215">
    <figcaption>Image: Coyote House Games / Curve Games</figcaption>
  </figure>
  <div>
    <ul class="post-game-meta">
      <li><strong>Release:</strong> December 3</li>
      <li><strong>Players:</strong> 1 to 4, co-op</li>
      <li><strong>Publisher:</strong> Curve Games</li>
    </ul>
    <p>Play as a gang of mischievous raccoons in a chaotic co-op sandbox. Complete ridiculous missions, steal everything you can carry, and outsmart a relentless Exterminator who is determined to put your gang behind bars. This one looks like pure party chaos.</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/2870790/" target="_blank" rel="noopener">Dumpster Gang on Steam</a></p>
  </div>
</div>
<figure>
  <div class="post-video">
    <iframe src="https://www.youtube-nocookie.com/embed/IR_1woPFkqY" title="Dumpster Gang release date trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
  <figcaption>Release date trailer. Video: Curve Games</figcaption>
</figure>

<h2 id="sombras">SOMBRAS: negative frames</h2>
<div class="post-game-card">
  <figure>
    <img src="/blog/images/indie-week-dec-1-2026/sombras.jpg" alt="SOMBRAS: negative frames key art showing the main character with a camera" loading="lazy" width="460" height="215">
    <figcaption>Image: Maboroshi Artworks / Entalto Publishing</figcaption>
  </figure>
  <div>
    <ul class="post-game-meta">
      <li><strong>Release:</strong> December 3</li>
      <li><strong>Genre:</strong> Narrative, light horror</li>
      <li><strong>Platforms:</strong> PC</li>
    </ul>
    <p>A first-person narrative game built around photography. You play as Shiomi, a Japanese-Spanish photography student who is spirited away into a dark mirror of her 2000s Japanese hometown. Moody, mysterious and just spooky enough.</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/4553370/" target="_blank" rel="noopener">SOMBRAS on Steam</a></p>
  </div>
</div>

<h2 id="the-journey-home">The Journey Home</h2>
<div class="post-game-card">
  <figure>
    <img src="/blog/images/indie-week-dec-1-2026/the-journey-home.jpg" alt="The Journey Home key art: a figure leaping toward a glowing purple world" loading="lazy" width="460" height="215">
    <figcaption>Image: Joey&rsquo;s Entertainment</figcaption>
  </figure>
  <div>
    <ul class="post-game-meta">
      <li><strong>Release:</strong> December 3</li>
      <li><strong>Genre:</strong> Side-scrolling adventure</li>
      <li><strong>Platforms:</strong> PC</li>
    </ul>
    <p>&ldquo;Some answers can only be found by going within.&rdquo; The Journey Home is an emotional, atmospheric side-scrolling adventure set in a world beyond time and space, and it was made by a single developer. We always love to see solo projects reach launch day!</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/2600820/" target="_blank" rel="noopener">The Journey Home on Steam</a></p>
  </div>
</div>

<div class="post-tip"><p><strong>Release date update:</strong> <strong>Hookeye</strong>, the eerie fishing game we featured in our December preview, has been delayed. Its Steam page now lists <strong>Q1 2027</strong>. Its free demo is still available if you want a taste in the meantime.</p></div>

<div class="post-callout">
  <figure>
    <img src="/blog/images/zombcube-v1-1/zombcube-key-art.jpg" alt="ZombCube key art: players standing in a glowing red ring surrounded by cubes" loading="lazy" width="800" height="450">
  </figure>
  <div>
    <h3>Fresh from our studio</h3>
    <p>Our zombie survival game <strong>ZombCube</strong> just got two big updates with new maps and new Hardcore and Chill modes. It is free on Steam, and also on Xbox and iOS.</p>
    <p><a class="post-play-btn" href="/blog/ZombCube-v1-0-and-v1-1-Update.php">See what&rsquo;s new in ZombCube</a></p>
  </div>
</div>

<h2>Your turn!</h2>
<p>Which of these are you picking up this week? Did we miss a hidden gem? Tell us in the comments below. Happy gaming!</p>

<div class="post-sources">
  <h2>Sources</h2>
  <ul>
    <li>Steam store pages: <a href="https://store.steampowered.com/app/4701810/" target="_blank" rel="noopener">Pistol Cat</a>, <a href="https://store.steampowered.com/app/4730130/" target="_blank" rel="noopener">Aita: The Dark Domain</a>, <a href="https://store.steampowered.com/app/4595980/" target="_blank" rel="noopener">Ship or Burn!</a>, <a href="https://store.steampowered.com/app/3473440/" target="_blank" rel="noopener">Sparrow Warfare</a>, <a href="https://store.steampowered.com/app/1209970/" target="_blank" rel="noopener">Blind Descent</a>, <a href="https://store.steampowered.com/app/2870790/" target="_blank" rel="noopener">Dumpster Gang</a>, <a href="https://store.steampowered.com/app/4553370/" target="_blank" rel="noopener">SOMBRAS</a>, <a href="https://store.steampowered.com/app/2600820/" target="_blank" rel="noopener">The Journey Home</a>, <a href="https://store.steampowered.com/app/4670350/" target="_blank" rel="noopener">Hookeye</a></li>
    <li><a href="https://www.gamegrin.com/news/59-hidden-gems-launching-on-steam-this-week-30th-of-november-to-the-6th-of-december-2026" target="_blank" rel="noopener">GameGrin: 59 hidden gems launching on Steam this week</a></li>
  </ul>
  <p>Release dates, player counts and descriptions are from each game&rsquo;s Steam store page at the time of writing, and launch times can vary by region. Header art and trailers belong to each game&rsquo;s developer and publisher.</p>
</div>

</div>'
);
