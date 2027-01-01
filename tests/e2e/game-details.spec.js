// The description, controls and tips box under every game (lib/game-details.php).
const { test, expect } = require('@playwright/test');
const { execFileSync } = require('child_process');
const path = require('path');
const { query, mysql, q } = require('../helpers/db');

const LIB = path.join(__dirname, '..', '..', 'lib');
/** Controls read by a PHP function, as readable lines: "Hold [Left click] = Draw". */
function controls(fn, text) {
  const code = `require '${LIB}/security.php'; require '${LIB}/game-details.php';
    echo json_encode(${fn}(stream_get_contents(STDIN)));`;
  const groups = JSON.parse(execFileSync('php', ['-r', code], { input: text, encoding: 'utf8' }));
  return groups.flatMap((g) => [...(g.title ? [`# ${g.title}`] : []), ...g.controls.map((c) =>
    `${c.before ? c.before + ' ' : ''}${c.keys.map((k) => `[${k.join(' ')}]`).join(' or ')} = ${c.action}`)]);
}

test('controls from the games table: every way they are written', () => {
  const html = `<h3>Hunters:</h3>
    <ul class="col-lg-12"><li>Move mouse to look</li><li>Hold <kbd>LMB</kbd> and drag to adjust power</li>
    <li><kbd>W</kbd>&nbsp;<kbd>A</kbd>&nbsp;<kbd>S</kbd>&nbsp;<kbd>D</kbd> to move player</li>
    <li><kbd>←→</kbd> or <kbd>WASD</kbd> to steer.</li><kbd>1</kbd>&nbsp;<kbd>2</kbd> to change weapons
    <li><kbd>Mouse</kbd> to aim, <kbd>LMB</kbd> to shoot</li></ul>
    <h3>Props:</h3><ul><li><kbd>Q</kbd> to taunt<kbd>RMB</kbd> to turn object</li>
    <li>Hold <kbd>↓</kbd> to launch, or drag with <kbd>LMB</kbd></li><li>Stay near walls</li></ul>`;
  expect(controls('game_html_control_groups', html)).toEqual([
    '# Hunters', '[Mouse] = Look', 'Hold [LMB] = Drag to adjust power', '[W A S D] = Move player',
    '[← →] or [W A S D] = Steer', '[1 2] = Change weapons', '[Mouse] = Aim', '[LMB] = Shoot',
    '# Props', '[Q] = Taunt', '[RMB] = Turn object', 'Hold [↓] = Launch, or drag with <kbd>Left click</kbd>', ' = Stay near walls',
  ]);
});

test('controls from info.php and unity_games', () => {
  expect(controls('game_text_control_groups', 'W A S D | move\nLEFT RIGHT | steer\nWASD/Left Stick | to run\nSWIPE | left to start\n1 2/D-Pad | <b>switch</b>')).toEqual([
    '[W A S D] = Move', '[← →] = Steer', '[W A S D] or [Left Stick] = Run', '[SWIPE] = Left to start', '[1 2] or [D-Pad] = &lt;b&gt;switch&lt;/b&gt;',
  ]);
});

test('older and newer game pages use the same box', async ({ request }) => {
  for (const url of ['/8Ball/index.php', '/Play/2048/', '/RetroSpaceBall/']) {
    const body = await (await request.get(url)).text();
    expect(body.match(/<section class="gd"/g), url).toHaveLength(1);
    expect(body, url).toContain('class="gd-controls"');
    expect(body, url).toContain('class="gd-tips"');
  }
  const credits = await (await request.get('/Play/2048/')).text();
  expect(credits).toContain('<a href="https://github.com/gabrielecirulli/2048" target="_blank" rel="nofollow noopener">Source: https://github.com/gabrielecirulli/2048</a>');
});

test('tags in the games table are not passed through', async ({ request }) => {
  const evil = '<img src=x onerror=alert(1)><kbd onclick="alert(2)">LMB</kbd> <script>alert(3)</script>&lt;script&gt;alert(4)';
  // 8Ball shows game 2.
  const [before] = query('SELECT Description, HowToPlay, Controls, Tips FROM games WHERE gid = 2');
  expect(before).toBeTruthy();
  mysql(`UPDATE games SET Description = ${q(evil)}, HowToPlay = ${q(evil)}, Controls = ${q(`<ul><li>${evil}</li></ul>`)}, Tips = ${q(evil)} WHERE gid = 2`);
  try {
    const body = await (await request.get('/8Ball/index.php')).text();
    const box = body.slice(body.indexOf('<section class="gd"'), body.indexOf('</section>'));
    expect(box).toContain('<kbd>Left click</kbd>');
    expect(box).not.toMatch(/<img|<script|onclick|onerror/);
    expect(box).toContain('&lt;script&gt;alert(4)');
  } finally {
    mysql("UPDATE games SET Description = 'Description 2', HowToPlay = 'How to play 2', Controls = 'Controls 2', Tips = 'Tips 2' WHERE gid = 2");
  }
});

for (const width of [375, 1280]) {
  test(`the box fits at ${width}px, controls ${width < 860 ? 'above' : 'beside'} the text`, async ({ page }) => {
    await page.route(/^https?:\/\/(?!127\.0\.0\.1)/, (route) => route.abort());
    await page.setViewportSize({ width, height: 800 });
    await page.goto('/Play/radius-raid/');
    const box = await page.locator('.gd').boundingBox();
    expect(box.x).toBeGreaterThanOrEqual(0);
    expect(box.x + box.width).toBeLessThanOrEqual(width);
    const keys = await page.locator('.gd-controls').boundingBox();
    const text = await page.locator('.gd-text').boundingBox();
    if (width < 860) expect(keys.y + keys.height).toBeLessThanOrEqual(text.y);
    else expect(keys.x).toBeGreaterThanOrEqual(text.x + text.width);
  });
}
