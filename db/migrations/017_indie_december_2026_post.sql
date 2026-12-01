-- Blog post: indie games to watch in December 2026.
--
-- Safe to run more than once: it removes any earlier copy of this post, then
-- inserts the current version. "posted" (a DATE) is set to the day you run it,
-- in US Central time (CST, UTC-6; change '-06:00' to '-05:00' during CDT).
--
-- Images live in /blog/images/indie-december-2026/ (official Steam store art
-- and screenshots from each game's developer or publisher).
DELETE FROM posts WHERE href = 'Indie-Games-December-2026.php';

INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES (
  'Indie Games to Watch in December 2026 (Plus Demos You Can Play Now)',
  'From a heroic little mouse to a creepy-cozy birthday mystery, December is packed with indie games worth your wishlist. Here are five we cannot wait for, with release dates, trailers and the free demos you can play today.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/indie-december-2026/indie-december-feature.jpg',
  'Indie games to watch in December 2026',
  'Indie-Games-December-2026.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">The year is almost over, but indie developers are not slowing down! December brings a cozy co-op adventure, a mystery from the makers of Duck Detective, a nightmarish Western shooter and more. Here are five indie games to put on your wishlist right now, in release order.</p>

<ol class="post-toc">
  <li><a href="#hela">Hela: of Mice &amp; Magic</a>: December 1</li>
  <li><a href="#apple-crumble">Apple Crumble</a>: December 2</li>
  <li><a href="#guns-of-eschaton">Guns of Eschaton</a>: December 8 (demo available)</li>
  <li><a href="#four-am">4:AM</a>: December 10</li>
  <li><a href="#hookeye">Hookeye</a>: delayed to Q1 2027 (demo available)</li>
</ol>

<h2 id="hela">Hela: of Mice &amp; Magic</h2>
<ul class="post-game-meta">
  <li><strong>Release:</strong> December 1</li>
  <li><strong>Developer:</strong> Windup</li>
  <li><strong>Publisher:</strong> Knights Peak</li>
  <li><strong>Platforms:</strong> PC, PS5</li>
</ul>
<p>Get ready to see the world from a whole new height. In Hela you play as a brave little mouse in a gorgeous 3D co-op adventure, exploring landscapes inspired by Northern Sweden, solving puzzles and helping the creatures around you. It looks like a storybook come to life, and it is perfect for playing with a friend over the holidays.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/indie-december-2026/hela.jpg" alt="Two mice standing by a toy truck on a wooden porch in Hela" loading="lazy" width="1100" height="619">
    <figcaption>Image: Windup / Knights Peak</figcaption>
  </figure>
  <figure>
    <div class="post-video">
      <iframe src="https://www.youtube-nocookie.com/embed/LPKQrUi_hSE" title="Hela: of Mice and Magic, Stories of Hela" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
    <figcaption>Stories of Hela trailer. Video: PlayStation</figcaption>
  </figure>
</div>
<p><a class="post-play-btn" href="https://store.steampowered.com/app/3161310/" target="_blank" rel="noopener">Wishlist Hela on Steam</a></p>

<h2 id="apple-crumble">Apple Crumble</h2>
<ul class="post-game-meta">
  <li><strong>Release:</strong> December 2</li>
  <li><strong>Developer and publisher:</strong> Happy Broccoli Games</li>
  <li><strong>Platforms:</strong> PC, Mac, Linux</li>
</ul>
<p>&ldquo;It&rsquo;s your grandma&rsquo;s 84th birthday party and nobody is trying to murder her.&rdquo; That is the official pitch, and we are already hooked. From the creators of Duck Detective, Apple Crumble is a creepy-cozy mystery thriller where you are told to stop suspecting your family and not to worry about the strange man in your bedroom. Sure. Totally normal.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/indie-december-2026/apple-crumble.jpg" alt="A family gathered in a cozy kitchen in Apple Crumble" loading="lazy" width="1100" height="619">
    <figcaption>Image: Happy Broccoli Games</figcaption>
  </figure>
  <figure>
    <div class="post-video">
      <iframe src="https://www.youtube-nocookie.com/embed/_csOjmcjkTg" title="Apple Crumble release date trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
    <figcaption>Release date trailer. Video: Happy Broccoli Games</figcaption>
  </figure>
</div>
<p><a class="post-play-btn" href="https://store.steampowered.com/app/4110770/" target="_blank" rel="noopener">Wishlist Apple Crumble on Steam</a></p>

<h2 id="guns-of-eschaton">Guns of Eschaton</h2>
<ul class="post-game-meta">
  <li><strong>Release:</strong> December 8</li>
  <li><strong>Developer:</strong> Eschatology Entertainment</li>
  <li><strong>Publisher:</strong> 4Divinity</li>
  <li><strong>Platforms:</strong> PC, PS5</li>
  <li><strong>Demo:</strong> Free on Steam</li>
</ul>
<p>A soulslike first-person shooter set in an apocalyptic Western from the legendary Viktor Antonov. Study your enemies, count every bullet, and build your own style with &ldquo;gunpowder and prayers,&rdquo; either solo or in co-op. If you like your shooters tough and your deserts full of horrors, this is the one to watch.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/indie-december-2026/guns-of-eschaton.jpg" alt="A strange creature looming over a desert church in Guns of Eschaton" loading="lazy" width="1100" height="619">
    <figcaption>Image: Eschatology Entertainment / 4Divinity</figcaption>
  </figure>
  <figure>
    <div class="post-video">
      <iframe src="https://www.youtube-nocookie.com/embed/s0Oy3C-9bXE" title="Guns of Eschaton release date trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
    <figcaption>Release date trailer. Video: 4Divinity</figcaption>
  </figure>
</div>
<p><a class="post-play-btn" href="https://store.steampowered.com/app/3734220/" target="_blank" rel="noopener">Try the demo on Steam</a></p>

<h2 id="four-am">4:AM</h2>
<ul class="post-game-meta">
  <li><strong>Release:</strong> December 10</li>
  <li><strong>Developer and publisher:</strong> Dark Zone Studios</li>
  <li><strong>Platforms:</strong> PC</li>
</ul>
<p>Hide. Solve. Run. Survive. In 4:AM you guide Aila through a world ravaged by the mysterious Yellow, avoiding detection and using nanobots to duplicate objects and find clever solutions to every puzzle. It is a moody, cinematic adventure with a really fun puzzle hook.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/indie-december-2026/4am.jpg" alt="A lone figure crossing a dark, misty landscape lit by distant lights in 4:AM" loading="lazy" width="1100" height="619">
    <figcaption>Image: Dark Zone Studios</figcaption>
  </figure>
  <figure>
    <div class="post-video">
      <iframe src="https://www.youtube-nocookie.com/embed/TZSMlxkv3rE" title="4:AM official launch trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
    <figcaption>Launch trailer. Video: Dark Zone Studios</figcaption>
  </figure>
</div>
<p><a class="post-play-btn" href="https://store.steampowered.com/app/2537270/" target="_blank" rel="noopener">Wishlist 4:AM on Steam</a></p>

<h2 id="hookeye">Hookeye</h2>
<ul class="post-game-meta">
  <li><strong>Release:</strong> Delayed to Q1 2027</li>
  <li><strong>Developers:</strong> Mallorian and FloralNoise</li>
  <li><strong>Platforms:</strong> PC</li>
  <li><strong>Demo:</strong> Free on Steam</li>
</ul>
<p>Fishing games are relaxing, right? Not this one. &ldquo;It&rsquo;s the end of the line,&rdquo; and in Hookeye you resist the madness and use questionable bait to just keep fishing, sacrificing everything for a bigger catch. It is a dark, unsettling twist on a cozy genre, and the free demo is a great way to see if you have the nerve for it.</p>
<div class="post-tip"><p><strong>Update:</strong> Hookeye has been delayed since we published this article. Its Steam page now lists Q1 2027, and the free demo is still available.</p></div>
<div class="post-grid">
  <figure>
    <img src="/blog/images/indie-december-2026/hookeye.jpg" alt="A freshly caught fish laid out on a wooden cutting board in Hookeye" loading="lazy" width="1100" height="619">
    <figcaption>Image: Mallorian</figcaption>
  </figure>
  <figure>
    <div class="post-video">
      <iframe src="https://www.youtube-nocookie.com/embed/XStW1J5wsOM" title="Hookeye demo release trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
    <figcaption>Demo release trailer. Video: Mallorian</figcaption>
  </figure>
</div>
<p><a class="post-play-btn" href="https://store.steampowered.com/app/4670350/" target="_blank" rel="noopener">Try the demo on Steam</a></p>

<div class="post-tip"><p><strong>Delayed:</strong> some sites still list <strong>The Road of Dust and Sorrow</strong>, a &rsquo;90s-inspired pixel art horror game, for early December. Its Steam page now says <strong>February 19, 2027</strong>. The good news is that its free demo is already out, so you can try it while you wait. <a href="https://store.steampowered.com/app/3895110/" target="_blank" rel="noopener">See it on Steam</a></p></div>

<div class="post-callout">
  <figure>
    <img src="/blog/images/indie-picks-nov-2026/imprecision.jpg" alt="First-person view of a bow aimed at an archery target in Imprecision&rsquo;s voxel world" loading="lazy" width="800" height="450">
  </figure>
  <div>
    <h3>Something to play while you wait</h3>
    <p>Need an indie game right now? <strong>Imprecision</strong>, our own action-adventure roguelite set in the Middle Ages, is out now on Steam for $4.99. Grab your bow and take on King Bj&oslash;rn the Bloodthirsty.</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/2466820/" target="_blank" rel="noopener">Imprecision on Steam</a></p>
  </div>
</div>

<h2>Your turn!</h2>
<p>Which December indie are you most excited for? Did we miss one on your wishlist? Let us know in the comments below. Happy gaming!</p>

<div class="post-sources">
  <h2>Sources</h2>
  <ul>
    <li>Steam store pages: <a href="https://store.steampowered.com/app/3161310/" target="_blank" rel="noopener">Hela: of Mice &amp; Magic</a>, <a href="https://store.steampowered.com/app/4110770/" target="_blank" rel="noopener">Apple Crumble</a>, <a href="https://store.steampowered.com/app/3734220/" target="_blank" rel="noopener">Guns of Eschaton</a>, <a href="https://store.steampowered.com/app/2537270/" target="_blank" rel="noopener">4:AM</a>, <a href="https://store.steampowered.com/app/4670350/" target="_blank" rel="noopener">Hookeye</a>, <a href="https://store.steampowered.com/app/3895110/" target="_blank" rel="noopener">The Road of Dust and Sorrow</a></li>
    <li><a href="https://www.gamesradar.com/upcoming-indie-games/" target="_blank" rel="noopener">GamesRadar: Upcoming indie games</a></li>
  </ul>
  <p>Release dates, developers and demos are from each game&rsquo;s Steam store page at the time of writing, and release dates can still change. Screenshots and trailers belong to each game&rsquo;s developer and publisher.</p>
</div>

</div>'
);
