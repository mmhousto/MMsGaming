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
  'Indie Spotlight: AITHERAXIS: KATABASIS, the Sci-Fi Shoot ''em Up Where the Battlefield Shifts',
  'Built entirely by one developer in Seville, Spain, AITHERAXIS: KATABASIS blends classic arcade shooting with cinematic sci-fi: stages that turn from side-scrolling to top-down to 3D in real time, ten multi-phase bosses, a ship that evolves through nine forms, and SQUADRON, local multiplayer for up to four players. Targeting summer 2027, with a demo first.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/aitheraxis-katabasis/aitheraxis-feature.jpg',
  'AITHERAXIS: KATABASIS key art: a silver starfighter flies over a glowing spiral galaxy',
  'AITHERAXIS-KATABASIS-Indie-Spotlight.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">Some shoot &rsquo;em ups ask you to master a screen. <strong>AITHERAXIS: KATABASIS</strong> asks you to master a screen that refuses to stay still. One moment you are threading bullets in a classic side-scroller, the next an energy tunnel folds the camera ninety degrees and you are diving top-down through an asteroid field, and then the floor drops away into a full 3D set piece. It is the arcade shooter you grew up on, rebuilt with the ambition of a sci-fi film, and every part of it is being made by one person.</p>

<div class="post-facts">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/aitheraxis-key-art-vertical.jpg" alt="AITHERAXIS: KATABASIS portrait key art: a starfighter climbing past the game logo through a neon nebula" loading="lazy" width="600" height="800">
  </figure>
  <div>
    <h3>Quick facts</h3>
    <ul>
      <li><strong>Developer:</strong> PE Studio (Diego Ceballos, solo developer)</li>
      <li><strong>Based in:</strong> Seville, Spain</li>
      <li><strong>Genre:</strong> Sci-fi shoot &rsquo;em up</li>
      <li><strong>Players:</strong> 1 (campaign) &middot; 1&ndash;4 local (SQUADRON)</li>
      <li><strong>Platforms:</strong> PC (Windows) first, with Nintendo Switch, PlayStation and Xbox in the works</li>
      <li><strong>Release window:</strong> Targeting summer 2027 (Q3), with a playable demo planned before launch</li>
      <li><strong>Languages:</strong> English, Spanish</li>
      <li><strong>Official site:</strong> <a href="https://pestudio.eu/" target="_blank" rel="noopener">pestudio.eu</a></li>
    </ul>
  </div>
</div>

<ol class="post-toc">
  <li><a href="#trailer">Watch the trailer</a></li>
  <li><a href="#shift">The battlefield shifts</a></li>
  <li><a href="#descent">Ten sectors down: the story</a></li>
  <li><a href="#bosses">Custodians: multi-phase boss battles</a></li>
  <li><a href="#ship">A ship that evolves</a></li>
  <li><a href="#squadron">SQUADRON: four pilots, one screen</a></li>
  <li><a href="#developer">One developer, one galaxy</a></li>
  <li><a href="#release">Release, demo and platforms</a></li>
</ol>

<h2 id="trailer">Watch the trailer</h2>
<p>The quickest way to understand AITHERAXIS is to see it move. PE Studio&rsquo;s official gameplay trailer shows the camera shifts, the bosses and the ship in action.</p>
<figure>
  <div class="post-video">
    <iframe src="https://www.youtube-nocookie.com/embed/XsUHcWGqvVQ" title="AITHERAXIS: KATABASIS Official Gameplay Trailer" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
  <figcaption>AITHERAXIS: KATABASIS official gameplay trailer. Footage from a game in development; content may change before release. Video: PE Studio</figcaption>
</figure>

<h2 id="shift">The battlefield shifts</h2>
<p>Classic shmups are defined by their perspective. Side-scrollers and vertical shooters have always been separate families, each with its own rhythm and its own fans. AITHERAXIS: KATABASIS refuses to pick a side. Its signature idea is that <strong>the battlefield itself shifts in real time</strong>: energy tunnels fold the camera in the middle of a fight, so a single stage can move from <strong>side-scrolling</strong> to <strong>top-down</strong> to short <strong>3D sequences</strong> without a loading screen or a cutaway.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/orion.jpg" alt="Side-scrolling combat over storm clouds, with the player ship firing into a formation of red enemy fighters amid explosions" loading="lazy" width="1200" height="675">
    <figcaption>Side view: a classic horizontal dogfight above the clouds.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/topdown.jpg" alt="Top-down view of the player ship climbing through clouds toward red enemy fighters" loading="lazy" width="1200" height="675">
    <figcaption>Top-down: the same skies, turned ninety degrees.</figcaption>
  </figure>
</div>
<p>The result is a stage that plays like several different games stitched together by momentum. You read bullet patterns, slip through gaps and line up shots, and then the world rotates and you have to re-read everything from a new angle. It is a genuinely fresh twist on a genre that has been around since the arcade golden age, and it keeps the moment-to-moment action from ever settling into autopilot.</p>
<figure>
  <img src="/blog/images/aitheraxis-katabasis/tunnel.jpg" alt="The player ship races down a neon quantum tunnel as a red X-shaped laser barrier closes in, with a boss health bar at the top" loading="lazy" width="1200" height="675">
  <figcaption>Quantum tunnels turn transitions into set pieces of their own.</figcaption>
</figure>
<p>The cinematic side goes further than camera angles. The campaign includes <strong>quantum tunnels, a fall into a rift and a portal crossing in full 3D</strong>, with quick-time moments that give the descent the feel of a sci-fi movie, while your hands stay firmly on the controls.</p>
<div class="post-tip"><p><strong>Combat in a nutshell:</strong> attack barrel rolls that cut straight through enemies, last-second dodges, and a laser you have to keep cool. Push it too hard and it overheats, so managing your fire is as important as dodging it.</p></div>

<h2 id="descent">Ten sectors down: the story</h2>
<p><em>Katabasis</em> is the ancient Greek word for a descent, and that is exactly what this is. <strong>Iason Vale</strong>, a pilot from Earth, crashes into <strong>Akryon</strong>, a galaxy full of dead civilizations, stranded under a sky full of stars he does not recognise. His only guide is <strong>LYRA</strong>, his ship&rsquo;s AI. To find a way forward, he has to fight his way down through ten hand-crafted sectors.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/asteroids.jpg" alt="The player ship, wrapped in a shield bubble, weaves through an asteroid belt against the Milky Way" loading="lazy" width="1200" height="675">
    <figcaption>Sector 2: the Asteroid Belt.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/kefra.jpg" alt="The player ship flies past a huge blue-white planet and a metal station tower" loading="lazy" width="1200" height="675">
    <figcaption>Sector 3: Kefra Station.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/nebula.jpg" alt="Enemy fighters and a shielded explosion inside a red and purple nebula" loading="lazy" width="1200" height="675">
    <figcaption>Sector 4: the Crimson Nebula.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/graveyard.jpg" alt="A wrecked capital ship drifts past a bright sun in the Orbital Graveyard" loading="lazy" width="1200" height="675">
    <figcaption>Sector 5: the Orbital Graveyard.</figcaption>
  </figure>
</div>
<p>The story is told in a way that suits the genre: an <strong>animated comic prologue</strong> sets the scene, and <strong>LYRA&rsquo;s logs</strong> before each sector reveal what happened, and hint at what is still hidden. It never gets in the way of the shooting, but it gives every stage a reason to exist.</p>
<figure>
  <img src="/blog/images/aitheraxis-katabasis/comic.jpg" alt="Comic panels from the prologue: LYRA reports engines at 40 percent, Iason in his flight helmet, a star chart of the Orion Sector and a teal planet" loading="lazy" width="1200" height="672">
  <figcaption>&ldquo;I don&rsquo;t recognise a single star in this sky.&rdquo; The story unfolds in comic pages.</figcaption>
</figure>
<blockquote>
  <p>&ldquo;When the eight lights gather again, the way to him will open.&rdquo;</p>
  <cite>The prophecy at the heart of AITHERAXIS: KATABASIS</cite>
</blockquote>

<h2 id="bosses">Custodians: multi-phase boss battles</h2>
<p>Every sector ends with a <strong>Custodian</strong>, and these are the showpieces of the game. Each is a <strong>multi-phase boss that changes its attacks as it breaks apart</strong>, so the fight you start is never the fight you finish. Knock off a section of armour and the bullet patterns change; push it to its final phase and the whole encounter shifts gear. Ten sectors means ten of them, from ORION in the opening sector through KRUX, NEXUS, ARACHNE, CHARON, HELIOSTAT, NULL, PROMETHEUS and JANUS, to a final guardian whose name is still being kept secret.</p>
<div class="post-grid">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/boss-nulo.jpg" alt="A crackling purple energy boss tears through a crystalline cavern in the Void Anomaly" loading="lazy" width="1200" height="672">
    <figcaption>NULL, Custodian of the Void Anomaly.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/heliostato.jpg" alt="A glowing gold title card announcing a Colossus-class Custodian" loading="lazy" width="1200" height="675">
    <figcaption>HELIOSTAT gets the full Colossus-class introduction.</figcaption>
  </figure>
</div>
<figure>
  <img src="/blog/images/aitheraxis-katabasis/horizon.jpg" alt="The player ship fights near a swirling portal ringed with blue energy inside a violet cosmic storm" loading="lazy" width="1200" height="675">
  <figcaption>Sector 9: Black Horizon, guarded by JANUS.</figcaption>
</figure>

<h2 id="ship">A ship that evolves</h2>
<p>Progression here is tied directly to the story. Each Custodian guards a <strong>Squixi</strong>, and every one you free lights up a new gem in your ship&rsquo;s circuit and gives your ship a <strong>new form</strong>. Across the campaign your craft <strong>evolves through nine forms</strong>, so by the final sectors you are flying something very different from the battered fighter that crashed into Akryon. It is a satisfying spin on the classic shmup power-up: rather than collecting and losing upgrades, your ship grows alongside the story.</p>

<h2 id="squadron">SQUADRON: four pilots, one screen</h2>
<figure>
  <img src="/blog/images/aitheraxis-katabasis/squadron-key-art.jpg" alt="SQUADRON promotional artwork: three starfighters race toward the viewer beneath the AITHERAXIS logo" loading="lazy" width="1200" height="675">
  <figcaption>SQUADRON is included with the game.</figcaption>
</figure>
<p>If the campaign is a solo descent, <strong>SQUADRON</strong> is the party on the couch. Included with the game, it is a <strong>local split-screen mode for up to four players</strong>. In the fiction, LYRA&rsquo;s combat simulators rebuild the ships and battlefields of Akryon so you and your friends can fight in <strong>free-flight 3D arenas</strong>. Short matches, instant rematches, and no online connection required: exactly the kind of local multiplayer that is getting harder and harder to find.</p>
<ul class="post-checklist">
  <li><strong>Battle</strong> (2&ndash;4 players): free-for-all knockouts, survival or two-versus-two teams</li>
  <li><strong>Colossus Hunt</strong> (1&ndash;4 players): team up against the HELIOSTAT, break its weak points and survive its phases</li>
  <li><strong>Siege</strong> (1&ndash;4 players): ever harder enemy waves, with a boss every five</li>
</ul>
<div class="post-grid">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/squadron-modes.jpg" alt="SQUADRON game mode select screen showing Battle, Colossus Hunt and Siege" loading="lazy" width="1200" height="672">
    <figcaption>Three modes: Battle, Colossus Hunt and Siege.</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/squadron-hangar.jpg" alt="SQUADRON hangar with four player slots, P1 selecting a ship and its stats" loading="lazy" width="1200" height="672">
    <figcaption>Everyone picks at once: press a button to join.</figcaption>
  </figure>
</div>
<p>There are <strong>22 ships</strong>, and none of them is the &ldquo;best&rdquo; one. Each has its own weapon, special ability and five stats (speed, handling, armor, power and boost), and each wins at something while paying for it somewhere else. Three arenas, the open space of the <strong>Krux Belt</strong>, low-level flying over <strong>Helios Port</strong> and the broken hulls of the <strong>Orbital Graveyard</strong>, each come with their own hazard that you can switch on or off. Loops, quick U-turns to shake a pursuer and barrel rolls that deflect incoming fire round out a proper dogfighting toolkit.</p>
<figure>
  <img src="/blog/images/aitheraxis-katabasis/squadron-arenas.jpg" alt="SQUADRON arena select screen showing Krux Belt, Helios Port, Orbital Graveyard and Random" loading="lazy" width="1200" height="672">
  <figcaption>Three arenas, three ways to fly.</figcaption>
</figure>

<h2 id="developer">One developer, one galaxy</h2>
<p>Here is what makes all of this even more impressive: AITHERAXIS: KATABASIS is an <strong>independent game made by a solo developer</strong>. <strong>PE Studio</strong> is an independent game studio based in Spain, run by one person, <strong>Diego Ceballos</strong>, a computer engineer from <strong>Seville</strong> who designs, codes and builds every part of his games himself. Ten sectors, ten multi-phase bosses, a story told in comic pages, a nine-stage ship evolution and a 22-ship local multiplayer mode: all of it from a single developer.</p>
<p>As fellow indie developers ourselves, we know how much work hides behind every screenshot here. AITHERAXIS has taken a lot of love, hard work and countless hours to bring to life, and it shows. It is not PE Studio&rsquo;s first game, either: Diego also made <strong>Sheep or Lead</strong>, a cartoon arcade shooter available now for Android on Google Play.</p>

<h2 id="release">Release, demo and platforms</h2>
<p>AITHERAXIS: KATABASIS is currently targeting <strong>summer 2027 (Q3)</strong> for the full game, with a <strong>playable demo planned ahead of release</strong>. It is coming to <strong>PC</strong> first. The Steam store page is not live yet, so keep an eye out for it, and Diego is also working towards console releases, particularly <strong>Nintendo Switch</strong>, <strong>PlayStation</strong> and <strong>Xbox</strong>.</p>
<p>Until then, the best place to follow the game is the official website, and the YouTube channel for new footage.</p>
<p>
  <a class="post-play-btn" href="https://pestudio.eu/" target="_blank" rel="noopener">Visit the official website</a>
  <a class="post-play-btn" href="https://www.youtube.com/@PEStudioGamesEU" target="_blank" rel="noopener">PE Studio on YouTube</a>
</p>

<div class="post-callout">
  <figure>
    <img src="/blog/images/aitheraxis-katabasis/aitheraxis-key-art.jpg" alt="AITHERAXIS: KATABASIS landscape key art: a silver starfighter over a neon spiral galaxy" loading="lazy" width="1200" height="675">
  </figure>
  <div>
    <h3>Our take</h3>
    <p>AITHERAXIS: KATABASIS takes what shoot &rsquo;em up fans love most (pure, readable arcade action) and wraps it in real-time perspective shifts, cinematic set pieces and bosses that evolve mid-fight. Add a ship that grows with the story and a couch multiplayer mode for four, and you have one of the most ambitious solo-developed shooters we have seen. We cannot wait to get our hands on the demo.</p>
    <p><a class="post-play-btn" href="https://pestudio.eu/" target="_blank" rel="noopener">Follow AITHERAXIS</a></p>
  </div>
</div>

<p>Are you an indie developer with a game to show off? Our <a href="/#studio">Spotlight Combo</a> gets your game a feature article on this blog and a post on X. This article is one of them: PE Studio is our Spotlight partner, and all images and footage come from the official press kit.</p>

<div class="post-sources">
  <h2>Sources and further reading</h2>
  <ul>
    <li><a href="https://pestudio.eu/" target="_blank" rel="noopener">AITHERAXIS: KATABASIS official website</a> (PE Studio)</li>
    <li><a href="https://pestudio.eu/press/" target="_blank" rel="noopener">AITHERAXIS: KATABASIS press kit</a> (PE Studio)</li>
    <li><a href="https://www.youtube.com/watch?v=XsUHcWGqvVQ" target="_blank" rel="noopener">Official gameplay trailer</a> (YouTube)</li>
    <li><a href="https://arsaplay.com/es/juegos/aitheraxis-katabasis/noticias/diego-ceballos-aitheraxis-katabasis-matamarcianos-en-solitario/" target="_blank" rel="noopener">Developer interview with Diego Ceballos</a> (ArsaPlay, in Spanish)</li>
    <li><a href="https://errekgamer.com/2026/12/17/aitheraxis-indie-nuevo-prepara-demo/" target="_blank" rel="noopener">AITHERAXIS: KATABASIS featured in ErreKGamer</a> (in Spanish)</li>
    <li><a href="https://nightshiftarcades.com/games/aitheraxis-katabasis-1239" target="_blank" rel="noopener">AITHERAXIS: KATABASIS on NightShiftArcade</a></li>
  </ul>
</div>

<p><small>Screenshots and artwork courtesy of PE Studio. AITHERAXIS: KATABASIS is in development; images and footage are work in progress.</small></p>

</div>'
);
