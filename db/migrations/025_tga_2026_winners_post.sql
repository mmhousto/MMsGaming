-- Blog post: The Game Awards 2026 winners.
--
-- Safe to run more than once: it removes any earlier copy of this post, then
-- inserts the current version. "posted" (a DATE) is set to the day you run it,
-- in US Central time (CST, UTC-6; change '-06:00' to '-05:00' during CDT).
--
-- Images live in /blog/images/tga-2026-winners/ (Steam screenshots and a
-- feature graphic) and reuse /blog/images/tga-2026-indie/ and /blog/images/gta-vi/.
DELETE FROM posts WHERE href = 'Game-Awards-2026-Winners.php';

INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES (
  'The Game Awards 2026 Winners: GTA VI Wins Game of the Year, Mina the Hollower Takes Best Indie',
  'What a night! Grand Theft Auto VI won Game of the Year and eight awards in total, Mina the Hollower won Best Independent Game, Orbitals took Best Debut Indie and Big Walk won two. Here is every winner from The Game Awards 2026, plus the biggest reveals.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/tga-2026-winners/tga-2026-winners-feature.jpg',
  'The Game Awards 2026 winners',
  'Game-Awards-2026-Winners.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">The Game Awards 2026 are in the books, and what a show it was! <strong>Grand Theft Auto VI</strong> swept to Game of the Year, <strong>Mina the Hollower</strong> won the big indie prize, and Geoff Keighley packed the night with surprise reveals. Here is every winner, with a little extra love for the indies.</p>

<ul class="post-game-meta">
  <li><strong>When:</strong> December 10, 2026</li>
  <li><strong>Where:</strong> Peacock Theater, Los Angeles</li>
  <li><strong>Game of the Year:</strong> Grand Theft Auto VI</li>
  <li><strong>Most awards:</strong> GTA VI (8)</li>
</ul>

<ol class="post-toc">
  <li><a href="#goty">Game of the Year: GTA VI</a></li>
  <li><a href="#indie">The indie winners</a></li>
  <li><a href="#highlights">More highlights</a></li>
  <li><a href="#all-winners">Every winner</a></li>
  <li><a href="#reveals">The biggest reveals</a></li>
</ol>

<h2 id="goty">Game of the Year: Grand Theft Auto VI</h2>
<p>No surprise here, but what a moment. <strong>Grand Theft Auto VI</strong> won <strong>eight of its nine nominations</strong>, including Game of the Year, Best Game Direction, Best Narrative, Best Score and Music, Best Audio Design, Best Action/Adventure Game and the fan-voted Players&rsquo; Voice. The only award it missed was Best Art Direction, which went to <em>The Legend of Zelda: Ocarina of Time</em>.</p>
<p>It is Rockstar&rsquo;s first ever Game of the Year win at The Game Awards, and only the second time a game has won both Game of the Year and Players&rsquo; Voice, after Baldur&rsquo;s Gate 3 in 2023. <strong>Manni L. Perez</strong> also took Best Performance for playing Lucia Caminos. Fun fact: her nomination was the first official confirmation of her role in the game!</p>
<figure>
  <img src="/blog/images/gta-vi/gta-vi-jason-lucia.jpg" alt="Jason and Lucia from Grand Theft Auto VI" loading="lazy" width="1400" height="788">
  <figcaption>Lucia and Jason took home a lot of hardware. Image: Rockstar Games</figcaption>
</figure>
<p>Still exploring Leonida? Check out our <a href="/blog/GTA-VI-First-Mission-Things-You-Missed.php">first mission guide</a> and our <a href="/blog/GTA-VI-Easter-Eggs-Guide.php">GTA VI easter eggs guide</a>.</p>

<h2 id="indie">The indie winners</h2>
<div class="post-callout">
  <figure>
    <img src="/blog/images/tga-2026-indie/mina.jpg" alt="Mina the Hollower gameplay: Mina whips an enemy on a castle bridge" loading="lazy" width="1100" height="619">
  </figure>
  <div>
    <h3>Best Independent Game: Mina the Hollower</h3>
    <p>Yacht Club Games did it! The studio behind Shovel Knight took the top indie award with its gorgeous 8-bit-style action adventure, beating Big Walk, Cairn, Denshattack! and Mewgenics.</p>
    <p><a class="post-play-btn" href="https://store.steampowered.com/app/1875580/" target="_blank" rel="noopener">Mina the Hollower on Steam</a></p>
  </div>
</div>
<p>Confession time: in our <a href="/blog/Game-Awards-2026-Best-Independent-Game-Nominees.php">Best Independent Game nominees guide</a>, we picked Big Walk to win. We got that one wrong, and we could not be happier for Yacht Club. Mina is a stunner, and if you have not played it yet, now is the perfect time.</p>
<figure>
  <div class="post-video">
    <iframe src="https://www.youtube-nocookie.com/embed/-Kx17VN7x9A" title="Mina the Hollower launch trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
  <figcaption>Mina the Hollower launch trailer. Video: Nintendo of America</figcaption>
</figure>
<p>Big Walk still had a great night, winning <strong>two awards</strong>: Best Multiplayer Game and Games for Impact. House House&rsquo;s chatty co-op hiking game clearly struck a chord.</p>
<figure>
  <img src="/blog/images/tga-2026-indie/big-walk.jpg" alt="Big Walk: two hikers resting at a hilltop shelter at sunset" loading="lazy" width="1100" height="619">
  <figcaption>Big Walk won Best Multiplayer Game and Games for Impact. Image: House House / Steam</figcaption>
</figure>
<p>And <strong>Orbitals</strong> from Shapefarm and Kepler Interactive won <strong>Best Debut Indie Game</strong>, beating Dressmaker, Esoteric Ebb, Replaced and Silver Pines. Congrats to the whole team on a fantastic first game!</p>

<h2 id="highlights">More highlights</h2>
<ul>
  <li><strong>Pok&eacute;mon Pokopia</strong> won two awards, Best Family Game and Best Sim/Strategy Game. It is only the second Pok&eacute;mon game ever to win a Game Award, after Pok&eacute;mon Go in 2016.</li>
  <li><strong>The Witcher 3: Wild Hunt</strong> won Best Ongoing Game, its first award in ten years, and <strong>The Witcher IV</strong> won Most Anticipated Game. Big night for CD Projekt Red!</li>
  <li><strong>Insomniac Games</strong> finally won its first Game Award after 29 nominations, taking Innovation in Accessibility for Marvel&rsquo;s Wolverine.</li>
  <li><strong>Star Wars: Galactic Racer</strong> won Best Sports/Racing Game, the first time Forza has lost the category since 2015.</li>
  <li>The <strong>Resident Evil</strong> movie became the first film to win Best Adaptation.</li>
  <li>The brand-new <strong>Best User Creation</strong> award went to A Dream of Silence ReVamped, a Baldur&rsquo;s Gate 3 mod by Lizardphunk.</li>
</ul>
<div class="post-grid">
  <figure>
    <img src="/blog/images/tga-2026-winners/dawnwalker.jpg" alt="The Blood of Dawnwalker screenshot" loading="lazy" width="1100" height="619">
    <figcaption>The Blood of Dawnwalker: Best RPG. Image: Rebel Wolves / Steam</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/tga-2026-winners/phantom-blade-zero.jpg" alt="Phantom Blade Zero screenshot" loading="lazy" width="1100" height="619">
    <figcaption>Phantom Blade Zero: Best Action Game. Image: S-Game / Steam</figcaption>
  </figure>
</div>

<h2 id="all-winners">Every winner</h2>
<table class="post-table">
  <thead><tr><th>Category</th><th>Winner</th></tr></thead>
  <tbody>
    <tr><td>Game of the Year</td><td>Grand Theft Auto VI</td></tr>
    <tr><td>Best Game Direction</td><td>Grand Theft Auto VI</td></tr>
    <tr><td>Best Narrative</td><td>Grand Theft Auto VI</td></tr>
    <tr><td>Best Art Direction</td><td>The Legend of Zelda: Ocarina of Time</td></tr>
    <tr><td>Best Score and Music</td><td>Grand Theft Auto VI</td></tr>
    <tr><td>Best Audio Design</td><td>Grand Theft Auto VI</td></tr>
    <tr><td>Best Performance</td><td>Manni L. Perez as Lucia Caminos, Grand Theft Auto VI</td></tr>
    <tr><td>Games for Impact</td><td>Big Walk</td></tr>
    <tr><td>Best Independent Game</td><td>Mina the Hollower</td></tr>
    <tr><td>Best Debut Indie Game</td><td>Orbitals</td></tr>
    <tr><td>Best Ongoing Game</td><td>The Witcher 3: Wild Hunt</td></tr>
    <tr><td>Best Community Support</td><td>Crimson Desert</td></tr>
    <tr><td>Best Mobile Game</td><td>Where Winds Meet</td></tr>
    <tr><td>Best VR/AR Game</td><td>Little Nightmares VR: Altered Echoes</td></tr>
    <tr><td>Best Action Game</td><td>Phantom Blade Zero</td></tr>
    <tr><td>Best Action/Adventure Game</td><td>Grand Theft Auto VI</td></tr>
    <tr><td>Best Role Playing Game</td><td>The Blood of Dawnwalker</td></tr>
    <tr><td>Best Fighting Game</td><td>Marvel T&#333;kon: Fighting Souls</td></tr>
    <tr><td>Best Family Game</td><td>Pok&eacute;mon Pokopia</td></tr>
    <tr><td>Best Sim/Strategy Game</td><td>Pok&eacute;mon Pokopia</td></tr>
    <tr><td>Best Sports/Racing Game</td><td>Star Wars: Galactic Racer</td></tr>
    <tr><td>Best Multiplayer Game</td><td>Big Walk</td></tr>
    <tr><td>Innovation in Accessibility</td><td>Marvel&rsquo;s Wolverine</td></tr>
    <tr><td>Most Anticipated Game</td><td>The Witcher IV</td></tr>
    <tr><td>Best User Creation</td><td>A Dream of Silence ReVamped (Baldur&rsquo;s Gate 3 mod)</td></tr>
    <tr><td>Players&rsquo; Voice</td><td>Grand Theft Auto VI</td></tr>
    <tr><td>Best Adaptation</td><td>Resident Evil (film)</td></tr>
    <tr><td>Best Esports Game</td><td>League of Legends</td></tr>
    <tr><td>Best Esports Athlete</td><td>Ilya &ldquo;Yatoro&rdquo; Mulyarchuk (Team Spirit)</td></tr>
    <tr><td>Best Esports Team</td><td>Team Vitality (Counter-Strike 2)</td></tr>
    <tr><td>Content Creator of the Year</td><td>IShowSpeed</td></tr>
  </tbody>
</table>

<h2 id="reveals">The biggest reveals</h2>
<p>As always, the awards were only half the fun. Brand-new games announced during the show included:</p>
<ul class="post-checklist">
  <li><strong>It Takes Another Two</strong></li>
  <li><strong>BioShock Memento Mori</strong></li>
  <li><strong>Armored Core Prisoner&rsquo;s Vigil</strong></li>
  <li><strong>Ace Attorney: Next Chapter</strong></li>
  <li><strong>Injustice 3</strong></li>
  <li><strong>The Simpsons: Hit &amp; Run</strong> (yes, really!)</li>
  <li><strong>Tales of the Abyss Reprise</strong></li>
  <li><strong>The Lord of the Rings: Legolas</strong></li>
  <li><strong>Besiege Together</strong></li>
</ul>
<p>There were also new looks at games like <strong>The Witcher IV</strong>, <strong>Kingdom Hearts IV</strong>, <strong>Persona 6</strong>, <strong>Final Fantasy VII Revelation</strong>, <strong>Metro 2039</strong> and <strong>Star Wars: Knights of the Old Republic Remake</strong>. We will dig into the best indie reveals in a future post.</p>

<div class="post-tip"><p><strong>Indie love:</strong> want to support small studios? Our own games, <a href="/ZombCube/">ZombCube</a> and <a href="/Imprecision/">Imprecision</a>, are made by a tiny team, and a wishlist or review means the world to us.</p></div>

<p>Did your favorite win? Who got robbed? Tell us in the comments below!</p>

<div class="post-sources">
  <h2>Sources</h2>
  <ul>
    <li><a href="https://en.wikipedia.org/wiki/The_Game_Awards_2026" target="_blank" rel="noopener">Wikipedia: The Game Awards 2026</a></li>
    <li><a href="https://www.npr.org/2026/12/10/g-s1-158848/game-awards-2026-winners-nominees" target="_blank" rel="noopener">NPR: The Game Awards, all 2026 winners and nominees</a></li>
    <li><a href="https://www.thegamer.com/every-winner-at-the-game-awards-2026/" target="_blank" rel="noopener">TheGamer: Every winner at The Game Awards 2026</a></li>
    <li><a href="https://thegameawards.com/" target="_blank" rel="noopener">The Game Awards official site</a></li>
  </ul>
  <p>Game images are official media from each game&rsquo;s publisher via Steam and Rockstar Games.</p>
</div>

</div>'
);
