-- Blog post: Unity tutorial 1, installing Unity 6.7, choosing a template and
-- running a first C# script. Goes with the MM's Gaming Co. YouTube video
-- https://www.youtube.com/watch?v=DdeAkZq35x8
--
-- Safe to run more than once: it removes any earlier copy of this post, then
-- inserts the current version. "posted" (a DATE) is set to the day you run it,
-- in US Central time (CST, UTC-6; change '-06:00' to '-05:00' during CDT).
DELETE FROM posts WHERE href = 'Unity-6-7-Install-Template-First-Script.php';

INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES (
  'How to Install Unity 6.7, Pick the Right Template and Run Your First C# Script',
  'Brand new to Unity? Our first full tutorial gets you from zero to your first working script in under two minutes. Here is everything it covers in more detail: installing Unity Hub and the Unity 6.7 LTS editor, which template to pick, and making your game print Hello World.',
  DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', '-06:00')),
  '/blog/images/unity-6-7-install-first-script/unity-6-7-install-feature.jpg',
  'Don''t install Unity yet! The Unity Hub New project screen with the Universal 2D and Universal 3D templates',
  'Unity-6-7-Install-Template-First-Script.php',
  'MM''s Gaming Co. Staff',
  '<div class="post">

<p class="post-lede">So you want to make games? <strong>Awesome!</strong> Our brand-new Unity tutorial series kicks off with the three things every beginner has to get right first: <strong>installing Unity</strong>, <strong>picking the right template</strong> and <strong>running your first line of code</strong>. The video does it all in under two minutes. This article walks through the same steps in more detail, so you can follow along at your own pace.</p>

<ul class="post-game-meta">
  <li><strong>Video:</strong> DON&rsquo;T Install Unity Until You Watch This (Unity 6.7 for Beginners)</li>
  <li><strong>Length:</strong> 1 minute 42 seconds</li>
  <li><strong>Unity version:</strong> Unity 6.7 LTS</li>
  <li><strong>Level:</strong> Total beginner, no experience needed</li>
  <li><strong>Series:</strong> Part 1 of our Unity for Beginners tutorials</li>
</ul>

<figure>
  <div class="post-video">
    <iframe src="https://www.youtube-nocookie.com/embed/DdeAkZq35x8" title="DON&rsquo;T Install Unity Until You Watch This (Unity 6.7 for Beginners)" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
  </div>
  <figcaption>Watch the full tutorial on the MM&rsquo;s Gaming Co. YouTube channel.</figcaption>
</figure>

<ol class="post-toc">
  <li><a href="#install">Part 1: Install Unity Hub and Unity 6.7 LTS</a></li>
  <li><a href="#template">Part 2: Pick the right template</a></li>
  <li><a href="#script">Part 3: Your first C# script</a></li>
  <li><a href="#trouble">If Hello World does not show up</a></li>
  <li><a href="#next">What is next</a></li>
</ol>

<h2 id="install">Part 1: Install Unity Hub and Unity 6.7 LTS</h2>
<p>You never install Unity on its own. You install <strong>Unity Hub</strong> first. The Hub is a small launcher that keeps track of your Unity versions and your projects, so you can have more than one version installed and open any project with the right one.</p>
<ol>
  <li>Download <strong>Unity Hub</strong> from <a href="https://unity.com/download" target="_blank" rel="noopener">unity.com</a>, install it and open it. You will need a free Unity account to sign in.</li>
  <li>Click <strong>Installs</strong> on the left.</li>
  <li>Click <strong>Install Editor</strong> in the top right.</li>
  <li>Find <strong>Unity 6.7 LTS</strong> and click <strong>Install</strong>.</li>
</ol>
<p><strong>Why LTS?</strong> LTS stands for <strong>long term support</strong>. It is the stable version that Unity keeps fixing for a long time, so it is the one you want for learning and for real projects. Newer beta and alpha versions get the latest features first, but they can break. (Want to know what changed in this version? Read our <a href="/blog/Unity-6-7-LTS-Released.php">Unity 6.7 LTS roundup</a>.)</p>

<h3>Pick your modules</h3>
<p>Next, Unity asks which <strong>modules</strong> to add:</p>
<ul class="post-checklist">
  <li><strong>Visual Studio:</strong> tick it! This is the app you will write your C# code in.</li>
  <li><strong>Build platforms</strong> (like Android, iOS or WebGL): these let you build your game for other devices. Not sure yet? Skip them. They are big downloads, and you can add them any time from the <strong>Manage</strong> button next to the version in Installs.</li>
</ul>
<p>Hit <strong>Install</strong>, let it download, and Unity 6.7 shows up in your Installs list.</p>
<div class="post-tip"><p><strong>Tip:</strong> the editor is a big download. Plug in, grab a snack, and make sure you have plenty of free disk space before you start.</p></div>

<h2 id="template">Part 2: Pick the right template</h2>
<p>This is the step that trips up beginners. A <strong>template</strong> is your project&rsquo;s starting point: it decides which settings, packages and render pipeline your project starts with. Pick the wrong one and you can spend hours fighting settings you did not need. In Unity Hub, click <strong>Projects</strong>, then <strong>New project</strong>, and you will see a screen full of templates. Here is how to choose:</p>
<table class="post-table">
  <thead>
    <tr><th>Making...</th><th>Pick</th><th>Why</th></tr>
  </thead>
  <tbody>
    <tr><td>A 2D game</td><td>Universal 2D</td><td>Set up for sprites and 2D lights with the Universal Render Pipeline (URP).</td></tr>
    <tr><td>A 3D game</td><td>Universal 3D</td><td>A blank URP 3D project. This is the one we use in every video in the series.</td></tr>
    <tr><td>Nothing yet, just exploring</td><td>Get Started With Unity</td><td>A guided tour of the editor.</td></tr>
    <tr><td>VR, mobile AR or multiplayer</td><td>Save these for later</td><td>They add a lot of extra setup. Learn the basics first.</td></tr>
  </tbody>
</table>
<p>Give your project a name, choose where to save it, and hit <strong>Create project</strong>. The first time takes a minute while Unity sets everything up.</p>
<div class="post-tip"><p><strong>Following the series?</strong> Pick <strong>Universal 3D</strong>. Every tutorial after this one builds on it, so your screen will match ours.</p></div>

<h2 id="script">Part 3: Your first C# script</h2>
<p>Time to make your game talk back. Games in Unity are written in <strong>C#</strong> (say &ldquo;C sharp&rdquo;), and your code lives in <strong>scripts</strong>.</p>
<ol>
  <li>Right click in the <strong>Project</strong> window (the file browser at the bottom of the editor).</li>
  <li>Choose <strong>Create</strong>, then <strong>MonoBehaviour Script</strong>.</li>
  <li>Name it <strong>TestScript</strong>. Name it right away, because the file name and the class name inside must match.</li>
  <li>Double click it, and it opens in Visual Studio.</li>
</ol>
<p>Inside <code>Start</code>, type one line, then save the file (Ctrl+S on Windows, Cmd+S on Mac):</p>
<pre class="post-code"><code>using UnityEngine;

public class TestScript : MonoBehaviour
{
    // Start runs once, when your game begins.
    void Start()
    {
        Debug.Log("Hello World");
    }

    // Update runs once every frame.
    void Update()
    {
    }
}</code></pre>
<p>What does it all mean?</p>
<ul>
  <li><strong>MonoBehaviour</strong> is what lets a script be attached to things in your scene.</li>
  <li><strong>Start</strong> runs <strong>once</strong>, when your game begins. Perfect for setting things up.</li>
  <li><strong>Update</strong> runs <strong>every frame</strong>, many times a second. We will use it in later videos for things like movement.</li>
  <li><strong>Debug.Log</strong> prints a message to the Console. It is the number one tool for checking what your code is doing.</li>
</ul>

<h3>Put the script on something</h3>
<p>Here is the rule beginners miss: <strong>a script only runs when it is on something in your scene.</strong> Back in Unity, drag <strong>TestScript</strong> from the Project window onto the <strong>Main Camera</strong> in the Hierarchy. Click the camera, and you will see TestScript listed in the Inspector.</p>
<p>Now open the <strong>Console</strong> (Window, then General, then Console, if it is not already open) and press <strong>Play</strong>. Boom! <strong>Hello World</strong> appears in the Console. Unity is installed, your project is ready, and your first script is alive!</p>

<h2 id="trouble">If Hello World does not show up</h2>
<ul class="post-checklist">
  <li><strong>Did you save the script?</strong> Unity only sees the saved file.</li>
  <li><strong>Is the script on the Main Camera?</strong> Check the Inspector. No script on an object means no code runs.</li>
  <li><strong>Does the class name match the file name?</strong> <code>TestScript.cs</code> must contain <code>public class TestScript</code>. If you renamed the file later, rename the class too.</li>
  <li><strong>Any red errors in the Console?</strong> Unity will not run your scripts until every error is fixed. Double click the error to jump straight to the line.</li>
  <li><strong>Is the Console filter hiding messages?</strong> The three buttons at the top right of the Console show or hide messages, warnings and errors. Make sure the messages button (the first one) is switched on.</li>
</ul>

<h2 id="next">What is next</h2>
<p>You now have the setup every Unity game starts with. In the next video we tour the <strong>five windows</strong> you will use every day (Hierarchy, Scene, Inspector, Project and Console) and the Play mode trap that makes Unity &ldquo;delete&rdquo; your work. Subscribe so you do not miss it, and we will have a write-up here on the blog too!</p>
<p>
  <a class="post-play-btn" href="https://www.youtube.com/watch?v=DdeAkZq35x8" target="_blank" rel="noopener">Watch on YouTube</a>
  <a class="post-play-btn" href="https://www.youtube.com/@MMsGamingCo?sub_confirmation=1" target="_blank" rel="noopener">Subscribe to MM&rsquo;s Gaming Co.</a>
</p>

<div class="post-callout">
  <figure>
    <img src="/blog/images/unity-6-7-install-first-script/unity-6-7-install-feature.jpg" alt="Don''t install Unity yet! The Unity Hub New project screen" loading="lazy" width="1200" height="630">
  </figure>
  <div>
    <h3>Stuck? Ask us!</h3>
    <p>Did something not match your screen? Drop a comment on the video or below, or <a href="/contactform.html">get in touch</a>. We read everything, and your questions help shape the next tutorials.</p>
    <p><a class="post-play-btn" href="/Unity-Games.php">See the games we made in Unity</a></p>
  </div>
</div>

<div class="post-sources">
  <h2>Sources</h2>
  <ul>
    <li><a href="https://www.youtube.com/watch?v=DdeAkZq35x8" target="_blank" rel="noopener">DON&rsquo;T Install Unity Until You Watch This (Unity 6.7 for Beginners)</a>, MM&rsquo;s Gaming Co. on YouTube</li>
    <li><a href="https://unity.com/download" target="_blank" rel="noopener">Download Unity Hub</a>, Unity</li>
  </ul>
</div>

</div>'
);
