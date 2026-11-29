-- Blog post: ZombCube v1.0 and v1.1 release.
--
-- Safe to run more than once: it removes any earlier copy of this post, then
-- inserts the current version. "posted" (a DATE) is set to the day you run it,
-- in US Central time (CST, UTC-6; change '-06:00' to '-05:00' during CDT).
--
-- Images live in /blog/images/zombcube-v1-1/ (from ZombCube's Steam page and
-- its v1.0 and v1.1 announcements).
DELETE FROM posts WHERE href = 'ZombCube-v1-0-and-v1-1-Update.php';

INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES (
  'ZombCube v1.0 and v1.1 Are Out: New Maps, New Modes and Big Quality of Life Upgrades',
  'Two big updates in one week! ZombCube v1.0 brings the Spaceship and Theatre maps, leaderboards, achievements and new cosmetics, and v1.1 adds Hardcore Party and Chill Co-op modes plus a pile of quality of life upgrades.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/zombcube-v1-1/zombcube-update-feature.jpg',
  'ZombCube v1.0 and v1.1 out now',
  'ZombCube-v1-0-and-v1-1-Update.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">The cubes are back, and they brought friends! We just shipped not one but <strong>two</strong> big updates for ZombCube: <strong>v1.0</strong> on November 25 and <strong>v1.1</strong> on November 28. New maps, new modes, leaderboards, achievements and a whole lot of quality of life fixes. Here is everything that is new.</p>

<p>New to ZombCube? It is our first-person, cross-platform zombie survival game. Survive wave after wave of evil ZombCubes solo or with friends from all over the world, use teamwork and skill to stay alive, and climb the leaderboards. It is <strong>free on Steam</strong> and also available on <strong>Xbox</strong> and <strong>iOS</strong>.</p>

<figure>
  <div class="post-video">
    <iframe src="https://www.youtube-nocookie.com/embed/e2GCcN4HcZ8" title="ZombCube trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
  <figcaption>ZombCube trailer. Video: MM&rsquo;s Gaming Co.</figcaption>
</figure>

<ol class="post-toc">
  <li><a href="#v1-0">What&rsquo;s new in v1.0</a>: new maps, cosmetics, leaderboards and achievements</li>
  <li><a href="#v1-1">What&rsquo;s new in v1.1</a>: Hardcore and Chill modes, more ammo, faster pickups</li>
  <li><a href="#play">Where to play</a></li>
</ol>

<h2 id="v1-0">What&rsquo;s new in v1.0</h2>
<p>Version 1.0 is a milestone for us. Here is what it adds:</p>
<ul class="post-checklist">
  <li><strong>Two new maps:</strong> the Spaceship and the Theatre</li>
  <li><strong>New cosmetics:</strong> new blasters and skins in the store</li>
  <li><strong>Coins through Steam:</strong> you can now buy coins right through Steam</li>
  <li><strong>In-game leaderboards</strong> to see how you stack up</li>
  <li><strong>In-game achievements</strong> to chase</li>
  <li><strong>Updated stats screen</strong></li>
  <li><strong>New loading screens</strong>, made by hand</li>
  <li><strong>Multiplayer fixes</strong> and plenty of other bug fixes</li>
</ul>

<h3>The new maps</h3>
<div class="post-grid">
  <figure>
    <img src="/blog/images/zombcube-v1-1/spaceship-map.jpg" alt="The Spaceship map in ZombCube, a dark corridor lit with blue lights and a bright yellow door" loading="lazy" width="900" height="900">
    <figcaption>The Spaceship</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/zombcube-v1-1/theatre-map.jpg" alt="The Theatre map in ZombCube, rows of red seats facing a glowing screen" loading="lazy" width="900" height="900">
    <figcaption>The Theatre</figcaption>
  </figure>
</div>
<p>The Spaceship takes the fight into tight, neon-lit corridors, while the Theatre puts you between rows of red seats in front of one big glowing screen. Two brand-new places to make your last stand!</p>

<h2 id="v1-1">What&rsquo;s new in v1.1</h2>
<p>Just three days later, v1.1 landed with two brand-new ways to play and a big round of quality of life upgrades.</p>

<h3>Two new modes</h3>
<div class="post-grid">
  <div class="post-tip"><p><strong>Hardcore Party:</strong> one player dies, you all lose. Every life matters, so stick together and watch each other&rsquo;s backs.</p></div>
  <div class="post-tip"><p><strong>Chill Co-op:</strong> everyone has to die before you lose. Perfect for playing with friends who are still learning the ropes.</p></div>
</div>
<p>Both modes have their own <strong>leaderboards</strong>, so you can chase the top spot in whichever style you like. In Party, players now <strong>keep their points when they respawn</strong>, and the score <strong>multiplier is synced</strong> for everyone.</p>
<figure>
  <img src="/blog/images/zombcube-v1-1/party-lobby.jpg" alt="The ZombCube party lobby, with players getting ready inside a glowing red ring" loading="lazy" width="1100" height="619">
  <figcaption>Gather your squad in the party lobby.</figcaption>
</figure>

<h3>More ammo for every blaster</h3>
<p>Every gun now starts with more ammo, and refills give you even more:</p>
<table class="post-table">
  <thead><tr><th>Blaster</th><th>Starting ammo</th><th>Refill</th></tr></thead>
  <tbody>
    <tr><td>Shotblaster</td><td>50 + 5</td><td>60 + 5</td></tr>
    <tr><td>Sniper</td><td>50 + 5</td><td>60 + 5</td></tr>
    <tr><td>Assault Blaster</td><td>300 + 30</td><td>360 + 30</td></tr>
    <tr><td>Sub Machine Blaster</td><td>300 + 30</td><td>360 + 30</td></tr>
  </tbody>
</table>

<h3>Quality of life upgrades</h3>
<ul>
  <li><strong>Faster pickups:</strong> lower hold time to interact</li>
  <li><strong>Guns and ammo come back faster:</strong> they now reset in 5 seconds</li>
  <li><strong>Health packs:</strong> they now reset in 30 seconds and heal 50</li>
  <li><strong>Power-up indicators</strong> so you always know what is active</li>
  <li><strong>Unlimited ammo</strong> during the Fire Rate power-up</li>
  <li>Power-ups now despawn correctly</li>
  <li>Patched the safe spots on the Spaceship and Theatre maps (nice try!)</li>
</ul>
<div class="post-grid">
  <figure>
    <img src="/blog/images/zombcube-v1-1/powerups.jpg" alt="A ZombCube player firing at a wave of cubes with a power-up active" loading="lazy" width="1100" height="619">
    <figcaption>Power up and blast away.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/zombcube-v1-1/blasters.jpg" alt="A ZombCube player firing a blaster at incoming cubes" loading="lazy" width="1100" height="619">
    <figcaption>More ammo means more cubes cleared.</figcaption>
  </figure>
</div>

<h2 id="play">Where to play</h2>
<p>ZombCube is <strong>free on Steam</strong> for PC and Mac, and it is also on <strong>Xbox</strong> and <strong>iOS</strong>. It supports cross-platform multiplayer, so you can team up with friends no matter where they play.</p>
<p>
  <a class="post-play-btn" href="https://store.steampowered.com/app/3035180/ZombCube/" target="_blank" rel="noopener">Play free on Steam</a>
  <a class="post-play-btn" href="https://www.xbox.com/en-us/games/store/zombcube/9pd5qmlqxw5j" target="_blank" rel="noopener">Get it on Xbox</a>
  <a class="post-play-btn" href="https://apps.apple.com/us/app/zombcube/id1606013960" target="_blank" rel="noopener">Get it on iOS</a>
</p>

<div class="post-callout">
  <figure>
    <img src="/blog/images/zombcube-v1-1/zombcube-key-art.jpg" alt="ZombCube key art: players standing in a glowing red ring surrounded by cubes" loading="lazy" width="800" height="450">
  </figure>
  <div>
    <h3>Tell us what you think!</h3>
    <p>We read every bit of feedback. Found a bug, have an idea for the next map, or just want to brag about your leaderboard score? <a href="/contactform.html">Get in touch</a>, and if you are enjoying the game, a review on Steam helps us a ton.</p>
    <p><a class="post-play-btn" href="/ZombCube/">Visit the ZombCube page</a></p>
  </div>
</div>

<p>Thank you to everyone who has played ZombCube so far. Grab your squad, pick a mode, and we will see you on the leaderboards!</p>

<div class="post-sources">
  <h2>Patch notes</h2>
  <ul>
    <li><a href="https://store.steampowered.com/news/app/3035180/view/712293302073819180?l=english" target="_blank" rel="noopener">ZombCube v1.0 on Steam</a></li>
    <li><a href="https://store.steampowered.com/news/app/3035180/view/712293302073820993?l=english" target="_blank" rel="noopener">ZombCube v1.1 on Steam</a></li>
  </ul>
</div>

</div>'
);
