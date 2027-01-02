-- Blog post: Unity tutorial 2, the five main Editor windows, the Play mode
-- trap and Playmode tint. Goes with the MM's Gaming Co. YouTube video
-- https://www.youtube.com/watch?v=Z9vad62gfAM
--
-- Safe to run more than once: it removes any earlier copy of this post, then
-- inserts the current version. "posted" (a DATE) is set to the day you run it,
-- in US Central time (CST, UTC-6; change '-06:00' to '-05:00' during CDT).
DELETE FROM posts WHERE href = 'Unity-Editor-Windows-Play-Mode-Trap.php';

INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES (
  'The 5 Unity Editor Windows Every Beginner Needs, and the Play Mode Trap That Deletes Your Work',
  'Lost in Unity? You only need five windows: the Hierarchy, Scene view, Inspector, Project window and Console. Here is what each one does in more detail, why Unity throws away changes you make in Play mode, how to keep them, and the one setting that makes Play mode impossible to miss.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/unity-editor-windows-play-mode/unity-editor-windows-feature.jpg',
  'Unity deleted your work: the Unity Editor in Play mode, darkened, with a tall cube in the Game view',
  'Unity-Editor-Windows-Play-Mode-Trap.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">Opened Unity for the first time and felt totally lost? You are not alone! The good news: you only need <strong>five windows</strong> to get going. Part 2 of our Unity for Beginners series tours all five, then shows you the <strong>trap</strong> that makes Unity &ldquo;delete&rdquo; your work, and how to beat it. Here is everything from the video in more detail.</p>

<ul class="post-game-meta">
  <li><strong>Video:</strong> Unity DELETED My Work?! 5 Windows + 1 Trap Every Beginner Must Know</li>
  <li><strong>Length:</strong> 1 minute 28 seconds</li>
  <li><strong>Unity version:</strong> Unity 6.7 LTS</li>
  <li><strong>Level:</strong> Total beginner</li>
  <li><strong>Series:</strong> Part 2 of our Unity for Beginners tutorials</li>
</ul>

<figure>
  <div class="post-video">
    <iframe src="https://www.youtube-nocookie.com/embed/Z9vad62gfAM" title="Unity DELETED My Work?! 5 Windows + 1 Trap Every Beginner Must Know" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
  <figcaption>Watch the full tutorial on the MM&rsquo;s Gaming Co. YouTube channel.</figcaption>
</figure>

<p>Just installed Unity? If you have not set up a project yet, start with <a href="/blog/Unity-6-7-Install-Template-First-Script.php">Part 1: installing Unity 6.7 and running your first script</a>.</p>

<ol class="post-toc">
  <li><a href="#hierarchy">1. The Hierarchy</a></li>
  <li><a href="#scene">2. The Scene view</a></li>
  <li><a href="#inspector">3. The Inspector</a></li>
  <li><a href="#project">4. The Project window</a></li>
  <li><a href="#console">5. The Console</a></li>
  <li><a href="#trap">The trap: why Unity deletes your work</a></li>
  <li><a href="#keep">How to keep a change made in Play mode</a></li>
  <li><a href="#tint">Pro tip: Playmode tint</a></li>
</ol>

<h2 id="hierarchy">1. The Hierarchy</h2>
<p>The <strong>Hierarchy</strong> lists <strong>everything in your scene</strong>: the camera, the lights, the player, every wall and every coin. Click a name to select that object.</p>
<ul>
  <li>Drag one object onto another to make it a <strong>child</strong>. Children move, rotate and scale with their parent, which is how you build things like a player holding a sword.</li>
  <li>Right click an empty spot to create new objects, like a <strong>3D Object, Cube</strong>.</li>
  <li>Double click a name to zoom the Scene view straight to it.</li>
</ul>

<h2 id="scene">2. The Scene view</h2>
<p>The <strong>Scene view</strong> is where you <strong>build</strong>. Select something and drag its colored arrows to move it. Red is X, green is Y (up) and blue is Z.</p>
<p>To get around:</p>
<table class="post-table">
  <thead>
    <tr><th>Do this</th><th>To</th></tr>
  </thead>
  <tbody>
    <tr><td>Hold the right mouse button and move the mouse</td><td>Look around</td></tr>
    <tr><td>Hold the right mouse button and press W, A, S, D</td><td>Fly around, like in a game</td></tr>
    <tr><td>Scroll the mouse wheel</td><td>Zoom in and out</td></tr>
    <tr><td>Press F with an object selected</td><td>Frame (focus on) that object</td></tr>
    <tr><td>Press W, E or R (without holding the right mouse button)</td><td>Switch to the Move, Rotate or Scale tool</td></tr>
  </tbody>
</table>
<div class="post-tip"><p><strong>Tip:</strong> got lost in empty space? Double click any object in the Hierarchy, or select it and press <strong>F</strong>, and the camera jumps right back to it.</p></div>

<h2 id="inspector">3. The Inspector</h2>
<p>The <strong>Inspector</strong> shows the settings of <strong>whatever you have selected</strong>. Every object has a <strong>Transform</strong> at the top with its Position, Rotation and Scale. In the video, setting <strong>Scale Y</strong> to <strong>2</strong> makes the cube twice as tall.</p>
<p>Below the Transform are the object&rsquo;s other <strong>components</strong>, like its mesh, its collider and your scripts. Remember the TestScript from Part 1? This is where it showed up after you dragged it onto the camera. We go deep on components in a later video.</p>

<h2 id="project">4. The Project window</h2>
<p>The <strong>Project</strong> window holds <strong>your files</strong>: scenes, scripts, art, sounds and everything else your game uses. It is a view of the <strong>Assets</strong> folder on your computer.</p>
<ul class="post-checklist">
  <li>Make folders early (Scripts, Scenes, Materials, Prefabs) so you can find things later.</li>
  <li>Rename and move files here in Unity, not in your computer&rsquo;s file browser. That keeps Unity&rsquo;s links between files intact.</li>
  <li>Save your scene with Ctrl+S (Cmd+S on Mac). An asterisk next to the scene name means there are unsaved changes.</li>
</ul>

<h2 id="console">5. The Console</h2>
<p>The <strong>Console</strong> is where <strong>messages and errors</strong> land. Game broken? <strong>Look here first.</strong></p>
<ul>
  <li>White messages come from your own <code>Debug.Log</code> lines.</li>
  <li>Yellow warnings are worth a look, but the game still runs.</li>
  <li>Red errors are problems to fix. Double click one to jump straight to the line of code.</li>
  <li><strong>Clear</strong> empties the list, and <strong>Collapse</strong> groups repeated messages together.</li>
</ul>
<p>If you cannot see the Console, open it from <strong>Window, General, Console</strong>.</p>

<h2 id="trap">The trap: why Unity deletes your work</h2>
<p>Here is the one that gets <strong>every</strong> beginner. Press <strong>Play</strong>, and the Editor goes a little darker. That darker look means <strong>every change you make to your scene now is temporary</strong>.</p>
<p>Try it, just like in the video:</p>
<ol>
  <li>Press Play.</li>
  <li>Select the cube and set <strong>Scale Y</strong> to <strong>3</strong>. The cube grows.</li>
  <li>Press <strong>Stop</strong>.</li>
</ol>
<p>Unity puts everything back the way it was before you pressed Play, and your change is <strong>gone</strong>. It is not a bug. Play mode is a test run, so you can experiment and break things without wrecking your real scene. The trap is forgetting you are in it, then tweaking things for ten minutes and losing it all.</p>
<div class="post-tip"><p><strong>Good to know:</strong> this reset is for objects in your scene. Changes you make to files in the Project window, like a material&rsquo;s color, are saved even during Play mode.</p></div>

<h2 id="keep">How to keep a change made in Play mode</h2>
<p>Found the perfect value while playing? You can keep it:</p>
<ol>
  <li><strong>Before</strong> you press Stop, click the <strong>three dots</strong> at the top right of the component (the Transform, in the video).</li>
  <li>Choose <strong>Copy Component</strong>.</li>
  <li>Press <strong>Stop</strong>.</li>
  <li>Click the three dots again and choose <strong>Paste Component Values</strong>.</li>
</ol>
<p>Done! Your change stays. This works for any component, so it is great for tuning things like a player&rsquo;s speed while you play.</p>

<h2 id="tint">Pro tip: make Play mode impossible to miss</h2>
<p>The default darkening is easy to overlook. A <strong>Playmode tint</strong> colors the whole Editor while you are playing:</p>
<ol>
  <li>Open <strong>Edit, Preferences</strong> (on a Mac it is <strong>Unity, Settings</strong>).</li>
  <li>Pick <strong>Colors</strong>, open <strong>General</strong>, and click <strong>Playmode tint</strong>.</li>
  <li>Choose a <strong>light</strong> color. Dark colors make the Editor hard to read.</li>
</ol>
<p>Press Play, and now you cannot miss it. This one setting will save you a lot of lost work!</p>

<h2>Recap</h2>
<table class="post-table">
  <thead>
    <tr><th>Window</th><th>What it is for</th></tr>
  </thead>
  <tbody>
    <tr><td>Hierarchy</td><td>Everything in your scene</td></tr>
    <tr><td>Scene view</td><td>Where you build and move things</td></tr>
    <tr><td>Inspector</td><td>Settings of whatever you selected</td></tr>
    <tr><td>Project</td><td>Your files</td></tr>
    <tr><td>Console</td><td>Messages and errors</td></tr>
  </tbody>
</table>
<p>And the trap: <strong>changes made in Play mode reset when you press Stop</strong>. Copy the component to keep them, and turn on a Playmode tint so you always know when you are playing.</p>

<h2>What is next</h2>
<p>Next up: <strong>GameObjects, components and prefabs</strong>. You will build a coin from scratch and turn one enemy into a hundred with a tiny script. Subscribe so you do not miss it!</p>
<p>
  <a class="post-play-btn" href="https://www.youtube.com/watch?v=Z9vad62gfAM" target="_blank" rel="noopener">Watch on YouTube</a>
  <a class="post-play-btn" href="https://www.youtube.com/@MMsGamingCo?sub_confirmation=1" target="_blank" rel="noopener">Subscribe to MM&rsquo;s Gaming Co.</a>
</p>

<div class="post-callout">
  <figure>
    <img src="/blog/images/unity-editor-windows-play-mode/unity-editor-windows-feature.jpg" alt="Unity deleted your work: the Unity Editor in Play mode" loading="lazy" width="1200" height="630">
  </figure>
  <div>
    <h3>Stuck? Ask us!</h3>
    <p>Something not matching your screen? Drop a comment on the video or below, or <a href="/contactform.html">get in touch</a>. Your questions help shape the next tutorials.</p>
    <p><a class="post-play-btn" href="/blog/Unity-6-7-Install-Template-First-Script.php">Back to Part 1</a></p>
  </div>
</div>

<div class="post-sources">
  <h2>Sources</h2>
  <ul>
    <li><a href="https://www.youtube.com/watch?v=Z9vad62gfAM" target="_blank" rel="noopener">Unity DELETED My Work?! 5 Windows + 1 Trap Every Beginner Must Know</a>, MM&rsquo;s Gaming Co. on YouTube</li>
  </ul>
</div>

</div>'
);
