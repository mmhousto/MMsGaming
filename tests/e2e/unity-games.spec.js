// Phase 4: your own games (unity_games table) shown by game.php.
const { test, expect } = require('@playwright/test');
const { registerUser, login, insertUserDirect } = require('../helpers/site');

test('HGWK (Unity 2019 player) keeps its address and loads from the table', async ({ request }) => {
  const res = await request.get('/HGWK/');
  expect(res.status()).toBe(200);
  const body = await res.text();
  expect(body).toContain('<title>Play Have Gun, Will Kill for Free | MM&#039;s Gaming Community</title>');
  expect(body).toContain('<script src="/HGWK/Build/UnityLoader.js"></script>');
  expect(body).toContain('UnityLoader.instantiate("gameContainer", "\\/HGWK\\/Build\\/HGWK.json", {onProgress: UnityProgress})');
  expect(body).toMatch(/<kbd>W<\/kbd> <kbd>A<\/kbd> <kbd>S<\/kbd> <kbd>D<\/kbd><\/span><\/span>\s*<span class="gd-action">Move<\/span>/);
  expect(body).toContain('<link rel="canonical" href="https://mms-gaming.com/HGWK/">');
});

test('Paddle Balls (modern Unity player) builds the right file names', async ({ request }) => {
  const body = await (await request.get('/Gravity-Balls/Play/')).text();
  expect(body).toContain('<link rel="canonical" href="https://mms-gaming.com/Gravity-Balls/Play/">');
  expect(body).toContain('<a class="button store-badge" id="game-landing-link" href="/Gravity-Balls/">');
  expect(body).toContain('<canvas id="unity-canvas" width="960" height="600"');
  expect(body).toContain('var buildUrl = "\\/Gravity-Balls\\/Build";');
  expect(body).toContain('"WebGl.data"');
  expect(body).toContain('"WebGl.framework.js"');
  expect(body).toContain('"WebGl.wasm"');
  expect(body).toContain('"WebGl.loader.js"');
  expect(body).toContain('<a href="/GravBallsPrivacyPolicy.html">Paddle Balls privacy policy</a>');
  expect(body).toMatch(/<kbd>A<\/kbd> <kbd>D<\/kbd><\/span><\/span>\s*<span class="gd-action">Move paddle<\/span>/);
  // No longer on Google Play; itch.io and the App Store instead.
  expect(body).not.toContain('play.google.com');
  expect(body).toContain('href="https://mms-gaming-co.itch.io/paddle-balls"');
  expect(body).toContain('href="https://apps.apple.com/us/app/paddle-balls/id1549834349"');
});

test('Paddle Balls: landing page with Play in browser, App Store, itch.io, portrait screenshots and press kit', async ({ request }) => {
  const res = await request.get('/Gravity-Balls/');
  expect(res.status()).toBe(200);
  const body = await res.text();
  expect(body).toContain('<h1 id="gl-title">Paddle Balls</h1>');
  expect(body).toContain('<main class="gl gl-paddle" id="game-landing">');
  expect(body).toContain('<link rel="canonical" href="https://mms-gaming.com/Gravity-Balls/">');
  expect(body).toContain('<a class="gl-store gl-store-primary" href="/Gravity-Balls/Play/"><svg');
  expect(body).toContain('href="https://apps.apple.com/us/app/paddle-balls/id1549834349"');
  expect(body).toContain('href="https://mms-gaming-co.itch.io/paddle-balls"');
  // No trailer yet, so no Trailer section or link.
  expect(body).not.toContain('id="trailer"');
  expect(body).not.toContain('href="#trailer"');
  expect(body).toContain('<div class="gl-shots gl-shots-portrait">');
  expect(body).toContain('<a href="/GravBallsPrivacyPolicy.html">Paddle Balls Privacy Policy</a>');
  // Every image and download on the page exists.
  const urls = new Set([...body.matchAll(/(?:src|srcset|href|data-gl-full)="(\/Gravity-Balls\/[^" ]+)/g)].map((m) => m[1]));
  urls.delete('/Gravity-Balls/Play/');
  expect(urls.size).toBeGreaterThan(15);
  for (const url of urls) {
    const path = url.includes('.') ? url : url + '.jpg';
    expect((await request.get(path)).status(), path).toBe(200);
  }
  for (const file of ['PaddleBalls-Press-Kit.zip', 'PaddleBalls_Logo_1024.png', 'PaddleBalls_KeyArt_3840x2160.jpg']) {
    expect(body).toContain(`href="/Gravity-Balls/press/${file}" download`);
  }
});

test('a store-only game shows store buttons, no player, and only https links', async ({ request }) => {
  const body = await (await request.get('/game.php?slug=TestStoreGame')).text();
  expect(body).not.toContain('GAME ON!');
  expect(body).toContain('id="store-links"');
  expect(body).toContain('href="https://store.steampowered.com/app/1/Test"');
  expect(body).toContain('href="https://example.itch.io/test"');
  expect(body).not.toContain('javascript:alert(1)');
});

test('an embedded game shows its frame', async ({ request }) => {
  const body = await (await request.get('/game.php?slug=TestEmbedGame')).text();
  expect(body).toContain('<iframe src="https://example.com/game/index.html" width="960" height="600"');
});

test('unpublished and unknown games are not found', async ({ request }) => {
  for (const slug of ['TestHiddenGame', 'NoSuchGame', '../config']) {
    const res = await request.get(`/game.php?slug=${encodeURIComponent(slug)}`);
    expect(res.status(), slug).toBe(404);
    expect(await res.text()).toContain('Game not found');
  }
});

test('the points timer is only on playable games for logged-in players', async ({ request }) => {
  let body = await (await request.get('/Gravity-Balls/Play/')).text();
  expect(body).not.toContain('function addPoints()');

  const name = await registerUser(request);
  await login(request, name);
  body = await (await request.get('/Gravity-Balls/Play/')).text();
  expect(body).toContain('function addPoints()');
  expect(body).toContain('onmouseenter="startAdding(); playing();"');
  body = await (await request.get('/game.php?slug=TestStoreGame')).text();
  expect(body).not.toContain('function addPoints()');
});

test("game pages' points script doesn't run code hidden in an old username", async ({ request }) => {
  const evil = insertUserDirect("z';alert(9)//");
  await login(request, evil);
  const body = await (await request.get('/8Ball/index.php')).text();
  expect(body).not.toContain("'z';alert(9)//'");
  expect(body).toContain('Gamer   : "z\\u0027;alert(9)\\/\\/"');
});

test('ZombCube: landing page with Play in browser, store buttons, controls, credits and press kit', async ({ request }) => {
  const res = await request.get('/ZombCube/');
  expect(res.status()).toBe(200);
  const body = await res.text();
  expect(body).not.toMatch(/(Fatal error|Parse error|Uncaught \w+|You have an error in your SQL syntax|Warning<\/b>:\s+mysqli)/);
  expect(body).toContain('<h1 id="gl-title">ZombCube</h1>');
  expect(body).toContain('class="gl gl-zomb"');
  // Play in the browser (same tab), then each store (new tab), all above the trailer.
  expect(body).toContain('<a class="gl-store gl-store-primary" href="/ZombCube/Play-ZombCube/"><svg');
  for (const href of ['https://store.steampowered.com/app/3035180/ZombCube/', 'https://apps.apple.com/app/zombcube/id1606013960',
    'https://apps.microsoft.com/detail/9pd5qmlqxw5j', 'https://mms-gaming-co.itch.io/zombcube',
    'https://www.roblox.com/games/81621614524062/ZombCube']) {
    const at = body.indexOf(`href="${href}" target="_blank" rel="noopener"`);
    expect(at, href).toBeGreaterThan(-1);
    expect(at, href).toBeLessThan(body.indexOf('id="trailer"'));
  }
  expect(body).toContain('src="https://www.youtube-nocookie.com/embed/OX-CHuigIxU?rel=0"');
  expect(body).toContain('<h3>Controls</h3>');
  expect(body).toContain('<h3>Credits</h3>');
  expect(body).toContain('blackSnow by airtone');
  expect(body.match(/class="gl-shot"/g)).toHaveLength(8);
  expect(body).toMatch(/<dt>Developer<\/dt>\s*<dd>Morgan Houston<\/dd>/);
  expect(body).toContain('<a href="/ZombCube/PrivacyPolicy.html">ZombCube Privacy Policy</a>');
  expect(body).not.toContain('function addPoints()'); // no points on the landing page itself
  // Every image and press download is there, and the full-window player still works.
  const urls = new Set([...body.matchAll(/(?:src|srcset|href)="(\/ZombCube\/[^" ]+)/g)].map((m) => m[1]));
  for (const u of [...body.matchAll(/data-gl-full="([^"]+)"/g)].map((m) => m[1])) {
    urls.add(u + '.jpg');
    urls.add(u + '.webp');
  }
  for (const file of ['ZombCube-Press-Kit.zip', 'ZombCube_Logo_1080.png', 'ZombCube_KeyArt_3840x2160.jpg']) {
    expect(body).toContain(`href="/ZombCube/press/${file}" download`);
  }
  expect(urls.size).toBeGreaterThan(25);
  for (const url of urls) {
    expect((await request.head(url)).status(), url).toBe(200);
  }
});

test('Imprecision: landing page with store buttons, intro cutscene and press kit', async ({ request }) => {
  const res = await request.get('/Imprecision/');
  expect(res.status()).toBe(200);
  const imp = await res.text();
  expect(imp).not.toMatch(/(Fatal error|Parse error|Uncaught \w+|You have an error in your SQL syntax|Warning<\/b>:\s+mysqli)/);
  expect(imp).toContain('<h1 id="gl-title">Imprecision</h1>');
  expect(imp).toContain('class="gl gl-medieval"');
  expect(imp).not.toContain('id="play-game"');
  for (const href of ['https://store.steampowered.com/app/2466820/Imprecision/',
    'https://www.xbox.com/en-US/games/store/imprecision/9pftxqfp0p4w',
    'https://apps.apple.com/us/app/imprecision/id1611688361', 'https://mms-gaming-co.itch.io/imprecision']) {
    const at = imp.indexOf(`href="${href}" target="_blank" rel="noopener"`);
    expect(at, href).toBeGreaterThan(-1);
    expect(at, href).toBeLessThan(imp.indexOf('id="trailer"'));
  }
  // Fixed links: no Early Access Xbox page, TestFlight beta or Google Play.
  expect(imp).not.toContain('imprecision-early-access');
  expect(imp).not.toContain('testflight.apple.com');
  expect(imp).not.toContain('play.google.com');
  expect(imp).toContain('<source src="/Imprecision/video/intro-cutscene.mp4" type="video/mp4">');
  expect(imp).toContain('CC BY 4.0');
  expect(imp.match(/class="gl-shot"/g)).toHaveLength(8);
  expect(imp).toContain('<a href="/ImprecisionPrivacyPolicy.html">Imprecision Privacy Policy</a>');
  const urls = new Set([...imp.matchAll(/(?:src|srcset|href|poster)="(\/Imprecision\/[^" ]+)/g)].map((m) => m[1]));
  for (const u of [...imp.matchAll(/data-gl-full="([^"]+)"/g)].map((m) => m[1])) {
    urls.add(u + '.jpg');
    urls.add(u + '.webp');
  }
  for (const file of ['Imprecision-Press-Kit.zip', 'Imprecision_Logo_1080.png', 'Imprecision_KeyArt_3840x2160.jpg']) {
    expect(imp).toContain(`href="/Imprecision/press/${file}" download`);
  }
  expect(urls.size).toBeGreaterThan(25);
  for (const url of urls) {
    expect((await request.head(url)).status(), url).toBe(200);
  }
});

test('Magnet Destroyer: landing page with Play in browser, gameplay video, store buttons and press kit', async ({ request }) => {
  const res = await request.get('/Magnet-Destroyer/');
  expect(res.status()).toBe(200);
  const mag = await res.text();
  expect(mag).toContain('<h1 id="gl-title">Magnet Destroyer</h1>');
  expect(mag).toContain('<main class="gl gl-magnet" id="game-landing">');
  expect(mag).toContain('<a class="gl-store gl-store-primary" href="/Magnet-Destroyer/Play-Magnet-Destroyer/"><svg');
  expect(mag).toContain('href="https://apps.apple.com/us/app/magnet-destroyer/id1622929531"');
  expect(mag).toContain('href="https://mms-gaming-co.itch.io/magnet-destroyer"');
  expect(mag).not.toContain('play.google.com');
  // The games row (used by Our Games and the agent tools) has no Google Play link either.
  const row = await (await request.get('/game.php?slug=Magnet-Destroyer')).text();
  expect(row).not.toContain('play.google.com');
  expect(row).toContain('href="https://mms-gaming-co.itch.io/magnet-destroyer"');
  expect(mag).toContain('src="https://www.youtube-nocookie.com/embed/RFtrdQbQIb8?rel=0"');
  expect(mag).toContain('href="#trailer"');
  expect(mag).toContain('<a href="/MagnetDestroyerPrivacyPolicy.html">Magnet Destroyer Privacy Policy</a>');
  // Every image and download on the page exists.
  const urls = new Set([...mag.matchAll(/(?:src|srcset|href|data-gl-full)="(\/Magnet-Destroyer\/[^" ]+)/g)].map((m) => m[1]));
  urls.delete('/Magnet-Destroyer/Play-Magnet-Destroyer/');
  expect(urls.size).toBeGreaterThan(15);
  for (const url of urls) {
    const path = url.includes('.') ? url : url + '.jpg';
    expect((await request.get(path)).status(), path).toBe(200);
  }
  for (const file of ['MagnetDestroyer-Press-Kit.zip', 'MagnetDestroyer_Logo_1024.png', 'MagnetDestroyer_KeyArt_3840x2160.jpg']) {
    expect(mag).toContain(`href="/Magnet-Destroyer/press/${file}" download`);
  }

  // Its player page loads Magnet Destroyer's own build (it used to hold an old ZombCube player).
  const player = await (await request.get('/Magnet-Destroyer/Play-Magnet-Destroyer/')).text();
  expect(player).toContain('"/MagnetDestroyerWebGLBuild.loader.js"');
  expect(player).toContain('"/MagnetDestroyerWebGLBuild.data.unityweb"');
  expect(player).not.toContain('ZombCube');
  for (const f of ['MagnetDestroyerWebGLBuild.loader.js', 'MagnetDestroyerWebGLBuild.data.unityweb',
    'MagnetDestroyerWebGLBuild.framework.js.unityweb', 'MagnetDestroyerWebGLBuild.wasm.unityweb']) {
    expect((await request.head(`/Magnet-Destroyer/Play-Magnet-Destroyer/Build/${f}`)).status(), f).toBe(200);
  }
});

test('Kaleidoscopic Illusions: app page with App Store button, tablet screenshots and press kit', async ({ request }) => {
  const res = await request.get('/Kaleidoscopic-Illusions/');
  expect(res.status()).toBe(200);
  const ki = await res.text();
  expect(ki).toContain('<h1 id="gl-title">Kaleidoscopic Illusions</h1>');
  expect(ki).toContain('<main class="gl gl-kaleido" id="game-landing">');
  expect(ki).toContain('href="https://apps.apple.com/us/app/kaleidoscopic-illusions/id6476451526"');
  expect(ki).toContain('97 moving optical illusions');
  expect(ki).toContain('photosensitive epilepsy');
  expect(ki).toContain('<h2 id="gl-about-title">About the App</h2>');
  // No video yet, so no Trailer section or jump link.
  expect(ki).not.toContain('href="#trailer"');
  expect(ki).not.toContain('youtube');
  // Eight tablet (3:4) screenshots.
  expect(ki.match(/class="gl-shot"/g)).toHaveLength(8);
  expect(ki).toContain('class="gl-shots gl-shots-portrait"');
  expect(ki).toContain('width="600" height="800"');
  // It's an app, so its structured data is a MobileApplication, not a VideoGame.
  const ld = [...ki.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)].map((m) => JSON.parse(m[1]));
  const app = ld.find((d) => d.name === 'Kaleidoscopic Illusions');
  expect(app['@type']).toBe('MobileApplication');
  expect(app.applicationCategory).toBe('EntertainmentApplication');
  expect(app.operatingSystem).toBe('iOS, iPadOS');
  expect(app.gamePlatform).toBeUndefined();
  expect(ki).toContain('href="/OurGames/PrivacyPolicy.html#kaleidoscopic-illusions"');
  // Every image and download on the page exists.
  const urls = new Set([...ki.matchAll(/(?:src|srcset|href|data-gl-full)="(\/Kaleidoscopic-Illusions\/[^" ]+)/g)].map((m) => m[1]));
  expect(urls.size).toBeGreaterThan(20);
  for (const url of urls) {
    const path = url.includes('.') ? url : url + '.jpg';
    expect((await request.get(path)).status(), path).toBe(200);
  }
  for (const file of ['KaleidoscopicIllusions-Press-Kit.zip', 'KaleidoscopicIllusions_Icon_1024.png', 'KaleidoscopicIllusions_KeyArt_3840x2560.jpg']) {
    expect(ki).toContain(`href="/Kaleidoscopic-Illusions/press/${file}" download`);
  }
  // Games still say VideoGame.
  const mag = await (await request.get('/Magnet-Destroyer/')).text();
  expect(mag).toContain('"@type":"VideoGame"');
  expect(mag).toContain('<h2 id="gl-about-title">About the Game</h2>');
});

test('ZombSquare: game page with itch.io button, Steam and Xbox coming soon, trailer and press kit', async ({ request }) => {
  const res = await request.get('/ZombSquare/');
  expect(res.status()).toBe(200);
  const zs = await res.text();
  expect(zs).toContain('<h1 id="gl-title">ZombSquare</h1>');
  expect(zs).toContain('<main class="gl gl-zsquare" id="game-landing">');
  expect(zs).toContain('Two hands. Two blasters. A lot of squares.');
  // The release line only names Steam and Xbox, shown as "coming" (not links) until they have a url.
  expect(zs).toContain('<p class="gl-release" id="gl-release">Coming to Steam and Xbox June 7, 2027</p>');
  expect(zs).not.toContain('Out now on itch.io for Windows.');
  expect(zs).toContain('href="https://mms-gaming-co.itch.io/zombsquare"');
  const stores = zs.slice(zs.indexOf('id="gl-stores"'), zs.indexOf('</div>', zs.indexOf('id="gl-stores"')));
  expect(stores).toContain('<span class="gl-store gl-store-soon gl-store-soon-steam">');
  expect(stores).toContain('Steam: coming June 7, 2027');
  expect(stores).toContain('Xbox: coming June 7, 2027');
  expect(stores).not.toContain('store.steampowered.com');
  // Trailer, every feature from the store description, and the GIFs inside the feature cards.
  expect(zs).toContain('https://www.youtube-nocookie.com/embed/Y-AQp6ciBdg');
  for (const heading of ['Story: carry the cure through a dead city', 'Endless: how far can you get?', 'Alone or with friends', 'Use the room', 'Look good while doing it', 'Play it your way']) {
    expect(zs, heading).toContain(`<h3>${heading}</h3>`);
  }
  expect(zs).toContain('Voice chat with push to talk is built in.');
  // Cosmetics come from challenges and optional cosmetic DLC packs.
  expect(zs).not.toContain('None of them costs money.');
  expect(zs).not.toContain('never bought');
  expect(zs).toContain('optional cosmetic DLC packs on Steam and Xbox add more');
  // The store GIFs play as small looping, silent MP4s with a poster frame.
  expect(zs.match(/<video class="gl-feature-img" src="\/ZombSquare\/images\/[a-z-]+\.mp4" poster="[^"]+" width="616" height="\d+" autoplay muted loop playsinline/g)).toHaveLength(5);
  expect(zs.match(/class="gl-shot"/g)).toHaveLength(10);
  // Its date is the Steam and Xbox launch.
  const ld = [...zs.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)].map((m) => JSON.parse(m[1]));
  const game = ld.find((d) => d.name === 'ZombSquare');
  expect(game['@type']).toBe('VideoGame');
  expect(game.datePublished).toBe('2027-06-07');
  expect(zs).toContain('Steam and Xbox June 7, 2027');
  expect(game.trailer.embedUrl).toBe('https://www.youtube.com/embed/Y-AQp6ciBdg');
  expect(zs).toContain('href="/OurGames/PrivacyPolicy.html#zombsquare"');
  // Every image and download on the page exists.
  const urls = new Set([...zs.matchAll(/(?:src|srcset|href|poster|data-gl-full)="(\/ZombSquare\/[^" ]+)/g)].map((m) => m[1]));
  expect(urls.size).toBeGreaterThan(20);
  for (const url of urls) {
    const path = url.includes('.') ? url : url + '.jpg';
    expect((await request.get(path)).status(), path).toBe(200);
  }
  for (const file of ['ZombSquare-Press-Kit.zip', 'ZombSquare_Logo_1280x560.png', 'ZombSquare_Capsule_920x430.png']) {
    expect(zs).toContain(`href="/ZombSquare/press/${file}" download`);
  }
  // Pages with a release date still have one.
  const ki = await (await request.get('/Kaleidoscopic-Illusions/')).text();
  expect(ki).toMatch(/"datePublished":"\d{4}-\d{2}-\d{2}"/);
});

test('Retro Space Ball shows its itch.io build in a frame', async ({ request }) => {
  const body = await (await request.get('/RetroSpaceBall/')).text();
  expect(body).toContain('<iframe src="https://v6p9d9t4.ssl.hwcdn.net/html/2032191/WebGL_b1.2.0/index.html"');
});

test('Our Games lists every published game from the table, and only those', async ({ request }) => {
  const body = await (await request.get('/Unity-Games.php')).text();
  // Same cards as the home page "Play Our Games" section, as the page heading.
  const start = body.indexOf('id="my-games-list"');
  expect(start).toBeGreaterThan(-1);
  const list = body.slice(start, body.indexOf('</section>', start));
  expect(body).toMatch(/<h1 class="showcase-title"><strong>OUR GAMES<\/strong><\/h1>/);
  expect(list).toContain('class="showcase-card"');
  expect(list).not.toContain('See all our games');
  for (const slug of ['ZombSquare', 'Kaleidoscopic-Illusions', 'Imprecision', 'HGWK', 'Gravity-Balls', 'ZombCube', 'Magnet-Destroyer', 'RetroSpaceBall']) {
    expect(list, slug).toContain(`href="/${slug}/"`);
  }
  expect(list).not.toContain('TestHiddenGame');
  // Shown in sort order: ZombSquare (2) before Kaleidoscopic Illusions (3) before Imprecision (5) before HGWK (10) before Paddle Balls (20).
  expect(list.indexOf('/ZombSquare/')).toBeLessThan(list.indexOf('/Kaleidoscopic-Illusions/'));
  expect(list.indexOf('/Kaleidoscopic-Illusions/')).toBeLessThan(list.indexOf('/Imprecision/'));
  expect(list.indexOf('/Imprecision/')).toBeLessThan(list.indexOf('/HGWK/'));
  expect(list.indexOf('/HGWK/')).toBeLessThan(list.indexOf('/Gravity-Balls/'));
});

test.describe('our games come first', () => {
  test('the homepage opens with a "Play Our Games" card for every published game', async ({ request }) => {
    const body = await (await request.get('/index.php')).text();
    const showcase = body.indexOf('id="our-games"');
    expect(showcase).toBeGreaterThan(-1);
    // Before the studio/pricing introduction.
    expect(showcase).toBeLessThan(body.indexOf('id="studio"'));
    const section = body.slice(showcase, body.indexOf('</section>', showcase));
    for (const slug of ['Imprecision', 'HGWK', 'Gravity-Balls', 'ZombCube', 'Magnet-Destroyer']) {
      expect(section, slug).toContain(`class="showcase-card" href="/${slug}/"`);
    }
    expect(section).not.toContain('TestHiddenGame');
    // Store-only games say "Get it", playable ones "Play".
    expect(section).toMatch(/href="\/Imprecision\/"[\s\S]*?Get it/);
    expect(section).toMatch(/href="\/ZombCube\/"[\s\S]*?>Play</);
  });

  test('the Games page starts with a strip of our own games', async ({ request }) => {
    const body = await (await request.get('/Free-Games.php')).text();
    expect(body).toContain('class="showcase showcase-compact" id="our-games"');
    expect(body).toContain('OUR OWN GAMES');
  });

  test('the menu runs Home, Showcase, Our Games, then Free Games', async ({ request }) => {
    const body = await (await request.get('/Store.php')).text();
    const menu = body.match(/<header class="topnav"[\s\S]*?<\/header>/)[0];
    const labels = [...menu.matchAll(/<a class="tablink"[^>]*>([^<]+)<\/a>/g)].map((m) => m[1]);
    expect(labels).toEqual(['Home', 'Showcase', 'Our Games', 'Free Games', 'Store', 'Scoreboard', 'Blog', 'About']);
    expect(menu).toContain('<a class="tablink" href="/Showcase/">Showcase</a>');
    expect(menu).toContain('<a class="tablink" href="/Free-Games.php">Free Games</a>');
    // Narrower tabs on wide screens so all of them fit on one row.
    expect(body).toContain('<link rel="stylesheet" href="/css/menu.css">');
  });
});

test('the homepage welcome section lists publishing, marketing and Unity development services', async ({ request }) => {
  const body = await (await request.get('/index.php')).text();
  const start = body.indexOf('id="studio"');
  expect(start).toBeGreaterThan(-1);
  const section = body.slice(start, body.indexOf('</section>', start));
  for (const text of ['Indie Game Marketing', 'Spotlight Combo', '7-Day Signal Boost', 'Premium Publishing',
    '$20 <span>/ platform</span>', 'Unity Game Development', 'Netcode for GameObjects', 'href="/contactform.html"']) {
    expect(section, text).toContain(text);
  }
  // The old giant all-caps heading is gone, and there is only one h1.
  expect(body).not.toContain('PRICING INFO');
  expect(body.match(/<h1[\s>]/g)).toHaveLength(1);
});
