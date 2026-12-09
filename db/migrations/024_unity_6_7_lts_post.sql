-- Blog post: Unity 6.7 LTS released, plus corrections to the Unity 7 post.
--
-- Safe to run more than once.
--
-- Part 1 updates the Unity 7 post (023): ECS for All shipped in Unity 6.7 LTS,
-- not Unity 7, and 6.7 LTS is now out (links to the new post). Each REPLACE
-- does nothing once applied.
--
-- Part 2 removes any earlier copy of the 6.7 LTS post, then inserts it.
-- "posted" (a DATE) is set to the day you run it, in US Central time
-- (CST, UTC-6; change '-06:00' to '-05:00' during CDT).
--
-- Images live in /blog/images/unity-6-7-lts/ (Unity's 6.7 LTS announcement art
-- and Unite Tokyo 2026 roadmap slides) and /blog/images/unity-7/.

-- Part 1: Unity 7 post corrections
UPDATE posts SET content = REPLACE(content, '<p>Even better, a lot of Unity 7 is already shipping in pieces. Unity is testing the big foundations inside Unity 6.x first, and many features arrive early in <strong>Unity 6.7 LTS</strong>.</p>', '<p>Even better, a lot of Unity 7 is already shipping in pieces. Unity is testing the big foundations inside Unity 6.x first, and many features arrive early in <strong>Unity 6.7 LTS</strong>, which is <a href="/blog/Unity-6-7-LTS-Released.php">out now</a>.</p>')
WHERE href = 'Unity-7-What-Game-Developers-Need-To-Know.php';

UPDATE posts SET content = REPLACE(content, '<p>Unity 7 puts <strong>Entities at the heart of the engine</strong>. Under &ldquo;ECS for All,&rdquo; every GameObject gets an entity behind the scenes', '<p>Unity is putting <strong>Entities at the heart of the engine</strong>, and this one arrived early: as of Unity 6.7 LTS, every GameObject is also an entity. Under &ldquo;ECS for All,&rdquo; every GameObject gets an entity behind the scenes')
WHERE href = 'Unity-7-What-Game-Developers-Need-To-Know.php';

UPDATE posts SET content = REPLACE(content, '<figcaption>ECS for All in Unity 7. Image: Unity, Unite Tokyo 2026 roadmap</figcaption>', '<figcaption>ECS for All, shipping in Unity 6.7 LTS. Image: Unity, Unite Tokyo 2026 roadmap</figcaption>')
WHERE href = 'Unity-7-What-Game-Developers-Need-To-Know.php';

UPDATE posts SET content = REPLACE(content, '<tr><td>ECS for All</td><td>Unity 7</td></tr>', '<tr><td>ECS for All</td><td>Unity 6.7 LTS</td></tr>')
WHERE href = 'Unity-7-What-Game-Developers-Need-To-Know.php';

UPDATE posts SET content = REPLACE(content, '<li><strong>Get on Unity 6.7 LTS</strong> when it lands. Unity&rsquo;s upgrade path runs from 6.7 to 7.0.</li>', '<li><strong>Get on Unity 6.7 LTS</strong>, out now. Unity&rsquo;s upgrade path runs from 6.7 to 7.0.</li>')
WHERE href = 'Unity-7-What-Game-Developers-Need-To-Know.php';

-- Part 2: Unity 6.7 LTS post
DELETE FROM posts WHERE href = 'Unity-6-7-LTS-Released.php';

INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES (
  'Unity 6.7 LTS Is Out: Real-Time GI, ECS for All, Method Reload and Your Bridge to Unity 7',
  'Unity 6.7 LTS is available now! It brings real-time Surface Cache GI, ECS for every GameObject, Method Reload, the Unity CLI, Project Auditor upgrade workflows and native Dictionary serialization, with two years of support. Here is everything game developers need to know.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/unity-6-7-lts/unity-6-7-lts-feature.jpg',
  'Unity 6.7 LTS now available',
  'Unity-6-7-LTS-Released.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">It is here! <strong>Unity 6.7 LTS</strong> launched today, completing the Unity 6 family, and Unity is calling it &ldquo;the best Unity to date.&rdquo; Real-time global illumination with no baking, every GameObject as an entity, live code reloading on device and a whole lot more. If you are on Unity 6, this is the version to be on, and it is the smoothest road to <a href="/blog/Unity-7-What-Game-Developers-Need-To-Know.php">Unity 7</a> in early 2027.</p>

<ul class="post-game-meta">
  <li><strong>Version:</strong> 6000.7.0f1</li>
  <li><strong>Released:</strong> December 9, 2026</li>
  <li><strong>Support:</strong> 2 years of LTS patches</li>
  <li><strong>Get it:</strong> Unity Hub</li>
</ul>

<ol class="post-toc">
  <li><a href="#top-picks">Our top picks</a></li>
  <li><a href="#graphics">Graphics</a></li>
  <li><a href="#code">CoreCLR, ECS and faster iteration</a></li>
  <li><a href="#cli">Unity CLI and build tools</a></li>
  <li><a href="#multiplayer">Multiplayer and security</a></li>
  <li><a href="#tools">Tools, 2D and UI</a></li>
  <li><a href="#platforms">Platforms</a></li>
  <li><a href="#upgrade">Should you upgrade?</a></li>
</ol>

<h2 id="top-picks">Our top picks</h2>
<ul class="post-checklist">
  <li><strong>Surface Cache GI:</strong> real-time bounce lighting in URP with no baking and no lightmap UVs</li>
  <li><strong>ECS for All:</strong> every GameObject is now also an entity</li>
  <li><strong>Method Reload:</strong> edit a method, hit Save, and your running game updates, even on device</li>
  <li><strong>Unity CLI:</strong> script and automate everything from your terminal, CI or AI agent</li>
  <li><strong>Project Auditor:</strong> a checklist of what to fix before moving to Unity 7</li>
  <li><strong>Native Dictionary serialization:</strong> edit Dictionary fields right in the Inspector, no wrappers needed</li>
</ul>
<p>That last one might be the most-requested quality of life fix in Unity history. Goodbye, custom SerializableDictionary scripts!</p>

<h2 id="graphics">Graphics</h2>
<p>Unity 6.7 LTS is a huge release for the Universal Render Pipeline (URP).</p>
<p><strong>Surface Cache GI</strong> is Unity&rsquo;s first step toward fully dynamic global illumination in URP. Light a scene and see the result right away, with no baking. It handles procedural levels, objects that are built or destroyed at runtime, and time of day, and it scales from high-end hardware down to mobile. Unity&rsquo;s new <strong>Atrio</strong> sample project shows it off, and you can download it now.</p>
<figure>
  <img src="/blog/images/unity-7/surface-cache-gi.jpg" alt="Unity slide: Surface Cache GI adds real-time indirect lighting to the Atrio courtyard demo" loading="lazy" width="1200" height="675">
  <figcaption>Surface Cache GI in the Atrio sample. Image: Unity, Unite Tokyo 2026 roadmap</figcaption>
</figure>
<p>There is plenty more for your visuals:</p>
<ul>
  <li><strong>Screen Space Reflections</strong> in URP: real-time glossy reflections with minimal setup, and they scale to mobile</li>
  <li><strong>Ground Truth Ambient Occlusion (GTAO):</strong> more grounded contact shadows with less over-darkening, now blendable through the Volume system</li>
  <li><strong>Stencil support in Shader Graph:</strong> portals and see-through walls with no layers, Render Objects or hand-written shaders</li>
  <li><strong>Light Falloff Mode:</strong> set it to Quadratic and URP lights match Built-In, which makes migrating much easier</li>
  <li><strong>One Upscaling Framework:</strong> STP, DLSS 4.5, FSR 2, 3 and 4, MetalFX, console upscalers and Qualcomm&rsquo;s ANF in a single priority list</li>
  <li><strong>Neural Texture Compression:</strong> near-lossless texture compression that cuts runtime memory and download size</li>
</ul>
<div class="post-grid">
  <figure>
    <img src="/blog/images/unity-6-7-lts/shader-graph-stencil.jpg" alt="Unity slide: stencil support in Shader Graph keeps characters visible behind walls" loading="lazy" width="1200" height="675">
    <figcaption>Stencil effects in Shader Graph</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/unity-6-7-lts/gtao.jpg" alt="Unity slide: Ground Truth Ambient Occlusion in the Atrio courtyard demo" loading="lazy" width="1200" height="675">
    <figcaption>Ground Truth Ambient Occlusion</figcaption>
  </figure>
</div>

<h2 id="code">CoreCLR, ECS and faster iteration</h2>
<p><strong>Method Reload</strong> is the feature we cannot stop talking about. Edit a method, hit Save, and your running game picks up the change with no domain reload, no restart and no lost game state. After one development build, changes go <strong>straight to your device</strong>, because a runtime C# interpreter runs your updated code on IL2CPP platforms. You add the MethodReload attribute one method at a time, with a safe fallback for anything not yet supported. It comes with the Unity Pipeline package.</p>
<figure>
  <img src="/blog/images/unity-7/method-reload.jpg" alt="Unity slide: Method Reload, edit code while your game runs and push changes to devices with no rebuild" loading="lazy" width="1200" height="675">
  <figcaption>Method Reload. Image: Unity, Unite Tokyo 2026 roadmap</figcaption>
</figure>
<p><strong>ECS for All</strong> arrived early: in 6.7, every GameObject is also an entity. That means you can make targeted ECS optimizations without redesigning your whole game. In Unity&rsquo;s space demo, moving one MonoBehaviour into an ECS system took the game from <strong>24.5 to 58.4 FPS</strong>.</p>
<p>You also get an early look at <strong>CoreCLR</strong>, the foundation of Unity 7. It is available as an experimental scripting backend for the Desktop Player and the IL2CPP iOS Player. Fast Enter Play Mode stays the default for new projects.</p>
<figure>
  <img src="/blog/images/unity-6-7-lts/project-auditor.jpg" alt="Unity slide: Project Auditor upgrade workflows for moving to Unity 7, URP and CoreCLR" loading="lazy" width="1200" height="675">
  <figcaption>Project Auditor now runs upgrade workflows. Image: Unity, Unite Tokyo 2026 roadmap</figcaption>
</figure>
<p><strong>Project Auditor</strong> now runs targeted upgrade workflows. It flags code that relies on Mono-specific behavior before you move to CoreCLR, and it has a workflow for moving from Built-In to URP too. Your future migration becomes a visible checklist today.</p>

<h2 id="cli">Unity CLI and build tools</h2>
<p>The <strong>Unity CLI</strong> brings Unity to your terminal, CI pipeline and AI agents. Installing editors, creating projects, building, running tests and even editing scenes can all be scripted. It ships with best practices and expert-written skills for agents, plus plug-ins for popular coding agents including Claude Code, Codex and Grok.</p>
<figure>
  <img src="/blog/images/unity-6-7-lts/unity-cli.jpg" alt="Unity slide: Unity CLI for terminal, CI and AI agent workflows" loading="lazy" width="1200" height="675">
  <figcaption>Unity CLI. Image: Unity, Unite Tokyo 2026 roadmap</figcaption>
</figure>
<ul>
  <li><strong>Content Directories:</strong> a more flexible way to organize and load content, with faster single-pass builds and a dependency tree</li>
  <li><strong>Build Automation:</strong> now builds for Nintendo Switch and Switch 2 (for authorized developers), with Boost Disks up to 50% faster</li>
  <li><strong>Build Profiles:</strong> destination overrides send any build to a custom folder from the command line or scripts</li>
  <li><strong>Accelerator v2:</strong> Unity-hosted caching for faster reimports, included with DevOps licenses</li>
  <li><strong>Merge Requests</strong> in Unity Version Control: code reviews, merge rules and mergebots in one place</li>
</ul>

<h2 id="multiplayer">Multiplayer and security</h2>
<ul>
  <li><strong>Unified Netcode:</strong> Netcode for GameObjects and Netcode for Entities are now one package, with prediction, delta compression and massive scale built in.</li>
  <li><strong>CloudBehaviours:</strong> Unity scripts that run in the cloud. Perfect for card games, turn-based games and idle games, with pay-for-what-you-use pricing and local debugging.</li>
  <li><strong>Web Requests Profiler:</strong> see every network request live, with timing, errors and a bandwidth graph.</li>
  <li><strong>Package security settings:</strong> new projects only add packages that meet Unity Core Standards by default. You can change this in Project Settings &gt; Package Manager.</li>
</ul>
<div class="post-tip"><p><strong>Heads up:</strong> if a package you rely on will not install in a new 6.7 project, check those package security settings first.</p></div>

<h2 id="tools">Tools, 2D and UI</h2>
<ul>
  <li><strong>Graph Toolkit State Machines:</strong> build state machine graphs and debug them visually in Play mode</li>
  <li><strong>Scriptable Audio Pipeline:</strong> write your own Burst-compiled audio generators and effects, with almost no main thread stalls</li>
  <li><strong>NavWorld:</strong> query the NavMesh from jobs and move lots of NPCs in parallel</li>
  <li><strong>Input System:</strong> set action priority for overlapping bindings, plus location, compass and orientation sensors</li>
  <li><strong>2D:</strong> custom 2D light and shadow materials, soft shadows, RenderSprite APIs, new Physics Core 2D components and a full set of 2D profilers</li>
  <li><strong>UI Toolkit:</strong> author UI in the Scene view, animate menus and GameObjects with one Animation Clip, and use new USS effects like backdrop blur and drop shadows</li>
  <li><strong>Text and localization:</strong> the Advanced Text Generator is the default at runtime (up to 40% faster), and localization is now built into the engine</li>
</ul>
<div class="post-grid">
  <figure>
    <img src="/blog/images/unity-6-7-lts/graph-toolkit.jpg" alt="Unity slide: Graph Toolkit state machines with live debugging" loading="lazy" width="1200" height="675">
    <figcaption>Graph Toolkit state machines</figcaption>
  </figure>
  <figure>
    <img src="/blog/images/unity-6-7-lts/ui-toolkit-scene.jpg" alt="Unity slide: UI Toolkit in 6.7 LTS, authoring a game menu in the Scene view with keyframe animation" loading="lazy" width="1200" height="675">
    <figcaption>UI Toolkit in the Scene view</figcaption>
  </figure>
</div>
<figure>
  <img src="/blog/images/unity-7/2d-graphics.jpg" alt="Unity slide: 2D graphics in 6.7 LTS with custom 2D lights, shown in the Bunny Blitz sample" loading="lazy" width="1200" height="675">
  <figcaption>New 2D graphics tools in the Bunny Blitz sample. Image: Unity, Unite Tokyo 2026 roadmap</figcaption>
</figure>

<h2 id="platforms">Platforms</h2>
<ul>
  <li><strong>Steam build profiles</strong> for Windows, macOS and Linux, so you can set up shipping to Steam right in the Editor</li>
  <li><strong>Mobile:</strong> leaner Android and iOS builds, the new External Dependency Manager, startup timing with ApplicationStartInfo, and rumble and digital trigger support for controllers</li>
  <li><strong>XR:</strong> official support for Meta VR Glasses and XREAL AURA, 7.1.4 spatial audio, and 2D App Spatialization for mobile URP games</li>
  <li><strong>Platform Toolkit:</strong> one API for leaderboards, accounts, achievements and saves, now with Meta Quest 3 and 3S</li>
</ul>

<h2 id="upgrade">Should you upgrade?</h2>
<p>If you are on Unity 6, yes! As an LTS release, 6.7 gets <strong>two years</strong> of bug fixes and platform updates, and Unity says it is the smoothest path to Unity 7. Even studios agree the Unity 6 series has been easy to move between. Stunlock Studios, who have worked with Unity since 2015, said it &ldquo;has definitely been the easiest to upgrade between versions, both major and minor.&rdquo;</p>
<ul class="post-checklist">
  <li>Back up your project or commit everything to version control</li>
  <li>Follow Unity&rsquo;s upgrade guide and open your project in 6000.7.0f1</li>
  <li>Run Project Auditor&rsquo;s CoreCLR workflow to get ready for Unity 7</li>
  <li>Check package security settings if a package will not install</li>
  <li>Try Surface Cache GI and Method Reload, and enjoy!</li>
</ul>

<div class="post-callout">
  <figure>
    <img src="/blog/images/unity-6-7-lts/unity-6-7-lts-feature.jpg" alt="Unity 6.7 LTS now available" loading="lazy" width="1200" height="630">
  </figure>
  <div>
    <h3>Upgrading our own games</h3>
    <p>We make <a href="/ZombCube/">ZombCube</a> and <a href="/Imprecision/">Imprecision</a> in Unity, and real-time GI and Method Reload look like game changers for us. Want the bigger picture? Read our guide to <a href="/blog/Unity-7-What-Game-Developers-Need-To-Know.php">what is coming in Unity 7</a>.</p>
  </div>
</div>

<p>Are you upgrading to 6.7 LTS today? Which feature are you trying first? Tell us in the comments below!</p>

<div class="post-sources">
  <h2>Sources</h2>
  <ul>
    <li><a href="https://unity.com/blog/unity-6.7-lts-is-now-available" target="_blank" rel="noopener">Unity Blog: Unity 6.7 LTS, the best Unity to date, and a bridge to Unity 7</a></li>
    <li><a href="https://discussions.unity.com/t/unity-6-7-is-now-available/1743329" target="_blank" rel="noopener">Unity Discussions: Unity 6.7 is now available</a></li>
    <li><a href="https://unity.com/releases/editor/whats-new/6000.7.0" target="_blank" rel="noopener">Unity 6000.7.0f1 release notes</a></li>
    <li><a href="https://unity.com/roadmap" target="_blank" rel="noopener">Unity Roadmap (Unite Tokyo 2026)</a></li>
  </ul>
  <p>Images are from Unity&rsquo;s 6.7 LTS announcement and Unite Tokyo 2026 roadmap presentation.</p>
</div>

</div>'
);
