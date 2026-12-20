-- Blog post (Spotlight Combo): AITHERAXIS: KATABASIS by PE Studio.
--
-- Safe to run more than once: it removes any earlier copy of this post, then
-- inserts the current version. "posted" (a DATE) is set to the day you run it,
-- in US Central time (CST, UTC-6; change '-06:00' to '-05:00' during CDT).
--
-- Images live in /blog/images/aitheraxis-katabasis/, taken from PE Studio's
-- official press kit (https://pestudio.eu/press/).
DELETE FROM posts WHERE href = 'AITHERAXIS-KATABASIS-Indie-Spotlight.php';

INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES (
  'Indie Spotlight: AITHERAXIS: KATABASIS Is a Shoot ''em Up That Won''t Sit Still',
  'A sci-fi shoot ''em up (shmup) that flips between side-scroller, top-down and 3D mid-game, with bosses that keep changing, a ship that levels up with the story and four-player couch multiplayer. Here is a look at AITHERAXIS: KATABASIS developed by Diego Ceballos, owner of PE Studio.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/aitheraxis-katabasis/aitheraxis-feature.jpg',
  'AITHERAXIS: KATABASIS key art: a silver starfighter flies over a glowing spiral galaxy',
  'AITHERAXIS-KATABASIS-Indie-Spotlight.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">If you grew up pumping quarters into arcade shooters, <strong>AITHERAXIS: KATABASIS</strong> is going to feel familiar for about ten seconds. Then the camera swings around, your <strong>side-scroller</strong> turns into a <strong>top-down</strong> shooter, and a minute later you are flying through a <strong>3D</strong> tunnel. It is an old-school <strong>shoot &rsquo;em up</strong> with a big <strong>cinematic sci-fi</strong> streak, and we have been having fun digging into it.</p>

<ul class="post-game-meta">
  <li><strong>Studio:</strong> PE Studio (Spain)</li>
  <li><strong>Genre:</strong> Sci-fi shoot &rsquo;em up</li>
  <li><strong>Players:</strong> 1 in the campaign, up to 4 locally in SQUADRON</li>
  <li><strong>Platforms:</strong> PC, with consoles in the works</li>
  <li><strong>Release:</strong> Aiming for summer 2027, with a demo before that</li>
</ul>

<h2>Watch it in action</h2>
<p>Honestly, the trailer explains the hook better than we can. Keep an eye on the camera.</p>
<figure>
  <div class="post-video">
    <iframe src="https://www.youtube-nocookie.com/embed/XsUHcWGqvVQ" title="AITHERAXIS: KATABASIS Official Gameplay Trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
  <figcaption>Official gameplay trailer. The game is still in development, so things may change. Video: PE Studio</figcaption>
</figure>

<h2>The camera keeps moving</h2>
<p>Most shmups pick a direction and stick with it. This one doesn&rsquo;t. As PE Studio puts it, &ldquo;<strong>the battlefield itself shifts</strong>.&rdquo; You will be dodging bullets in a horizontal stage when you hit an energy tunnel, the whole view rotates <strong>in real time</strong>, and suddenly you are playing a vertical shooter. Some sections go full 3D for a quick set piece: <strong>&ldquo;quantum tunnels, a fall into a rift and a portal crossing in full 3D&rdquo;</strong>.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/orion.jpg" alt="Side-scrolling combat over storm clouds, with the player ship firing into a formation of red enemy fighters amid explosions" loading="lazy" width="1200" height="675">
    <figcaption>Side-scroller...</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/topdown.jpg" alt="Top-down view of the player ship climbing through clouds toward red enemy fighters" loading="lazy" width="1200" height="675">
    <figcaption>...then top-down, in the same stage.</figcaption>
  </figure>
</div>
<p>It keeps you on your toes in a good way. Just when you have a bullet pattern figured out, you are looking at it from a new angle. Your toolkit is simple but satisfying: <strong>attack barrel rolls</strong> that slice through enemies, <strong>last-second dodges</strong>, and &ldquo;<strong>a laser you have to keep cool</strong>&rdquo; if you get trigger-happy.</p>
<figure>
  <img src="/blog/images/aitheraxis-katabasis/tunnel.jpg" alt="The player ship races down a neon tunnel as a red X-shaped laser barrier closes in, with a boss health bar at the top" loading="lazy" width="1200" height="675">
  <figcaption>The tunnel sections look great in motion.</figcaption>
</figure>

<h2>A quick bit of story</h2>
<p>You play <strong>Iason Vale</strong>, a pilot from Earth who crash-lands in <strong>Akryon</strong>, &ldquo;a galaxy full of dead civilizations&rdquo;, with only his ship&rsquo;s AI, <strong>LYRA</strong>, for company. The only way forward is down, through <strong>ten hand-crafted sectors</strong>. The story comes in an <strong>animated comic prologue</strong> and LYRA&rsquo;s logs between stages, so it adds flavour without slowing down the shooting.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/asteroids.jpg" alt="The player ship, wrapped in a shield bubble, weaves through an asteroid belt" loading="lazy" width="1200" height="675">
    <figcaption>The Asteroid Belt.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/comic.jpg" alt="Comic panels from the prologue showing LYRA, Iason in his flight helmet, a star chart and a teal planet" loading="lazy" width="1200" height="672">
    <figcaption>The story plays out in comic panels.</figcaption>
  </figure>
</div>

<h2>Bosses that don&rsquo;t stay the same</h2>
<p>Every sector ends with a <strong>Custodian</strong>: &ldquo;<strong>a multi-phase boss that changes its attacks as it breaks apart</strong>.&rdquo; Break off a piece and it starts fighting differently, so you can&rsquo;t just learn one pattern and coast. There are <strong>ten of them</strong>, and the last one is still a secret.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/boss-nulo.jpg" alt="A crackling purple energy boss tears through a crystalline cavern" loading="lazy" width="1200" height="672">
    <figcaption>NULL, one of the ten bosses.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/horizon.jpg" alt="The player ship fights near a swirling portal inside a violet cosmic storm" loading="lazy" width="1200" height="675">
    <figcaption>Things get colourful later on.</figcaption>
  </figure>
</div>

<h2>Your ship grows with you</h2>
<p>Beating bosses upgrades your ship for good. Each win frees a Squixi and unlocks a new form: it&rsquo;s &ldquo;<strong>a ship that evolves through nine forms</strong>&rdquo;, so the ship you finish with looks and plays very differently from the one you crashed in. We like this a lot more than the usual power-ups you lose the second you get hit.</p>

<h2>SQUADRON: grab three friends</h2>
<figure>
  <img src="/blog/images/aitheraxis-katabasis/squadron-key-art.jpg" alt="SQUADRON promotional artwork: three starfighters race toward the viewer" loading="lazy" width="1200" height="675">
  <figcaption>SQUADRON comes with the game.</figcaption>
</figure>
<p>This might be our favourite part. <strong>SQUADRON</strong> is a <strong>local split-screen</strong> mode: &ldquo;<strong>Up to four pilots. One screen.</strong>&rdquo; You fly around <strong>free-flight 3D arenas</strong>, and there is no online needed, just pass out the controllers. There are three ways to play:</p>
<ul class="post-checklist">
  <li><strong>Battle:</strong> everyone for themselves, or two against two</li>
  <li><strong>Colossus Hunt:</strong> team up and take down a giant boss together</li>
  <li><strong>Siege:</strong> hold out against waves that keep getting tougher</li>
</ul>
<p>You pick from <strong>22 ships</strong>, with &ldquo;no &lsquo;best&rsquo; one&rdquo;: each has its own weapon, special ability and strengths and weaknesses, so it comes down to play style rather than one obvious pick. There are <strong>three arenas</strong> to fight in, and they all have optional hazards to make things messier.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/squadron-modes.jpg" alt="SQUADRON game mode select screen showing Battle, Colossus Hunt and Siege" loading="lazy" width="1200" height="672">
    <figcaption>Pick a mode...</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/squadron-hangar.jpg" alt="SQUADRON hangar with four player slots and ship stats" loading="lazy" width="1200" height="672">
    <figcaption>...and a ship.</figcaption>
  </figure>
</div>

<h2>Who is making it</h2>
<p>AITHERAXIS comes from PE Studio, a small indie studio in Seville, Spain, and it is a one-person show: <strong>Diego Ceballos</strong> is building the whole thing on his own. Knowing that makes everything above even more impressive.</p>

<h2>When can you play it?</h2>
<p>The plan is a <strong>summer 2027</strong> release on <strong>PC</strong>, with a <strong>demo</strong> landing before that. There is no Steam page yet, and console versions are in the works too. For now, the official site is the best place to keep up.</p>
<p>
  <a class="post-play-btn" href="https://pestudio.eu/" target="_blank" rel="noopener">Official website</a>
  <a class="post-play-btn" href="https://www.youtube.com/@PEStudioGamesEU" target="_blank" rel="noopener">PE Studio on YouTube</a>
</p>

<div class="post-callout">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/aitheraxis-key-art.jpg" alt="AITHERAXIS: KATABASIS key art: a silver starfighter over a neon spiral galaxy" loading="lazy" width="1200" height="675">
  </figure>
  <div>
    <h3>Our take</h3>
    <p>Classic shmup action, a camera that keeps you guessing, bosses that change things up and a couch multiplayer mode for four. We are keen to try the demo when it lands.</p>
    <p><a class="post-play-btn" href="https://pestudio.eu/" target="_blank" rel="noopener">Follow AITHERAXIS</a></p>
  </div>
</div>

<p>Got an indie game you want people to see? Our <a href="/#studio">Spotlight Combo</a> gets you a write-up like this one plus a post on X. This article is part of it, and the images and trailer come from PE Studio&rsquo;s press kit.</p>

<div class="post-sources">
  <h2>Sources</h2>
  <ul>
    <li><a href="https://pestudio.eu/" target="_blank" rel="noopener">AITHERAXIS: KATABASIS official website</a></li>
    <li><a href="https://pestudio.eu/press/" target="_blank" rel="noopener">PE Studio press kit</a></li>
    <li><a href="https://www.youtube.com/watch?v=XsUHcWGqvVQ" target="_blank" rel="noopener">Official gameplay trailer</a> (YouTube)</li>
  </ul>
</div>

</div>'
);
