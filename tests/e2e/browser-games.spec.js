// The free games in /Play/: each has what it needs, runs without errors, and
// stays inside its sandbox (no access to the site, no contact with others).
const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');

// The suite's service-worker block adds a script that itself fails in a sandbox.
test.use({ serviceWorkers: 'allow' });

const ROOT = path.join(__dirname, '..', '..');
const slugs = fs.readdirSync(path.join(ROOT, 'Play'));

function files(dir) {
  return fs.readdirSync(dir, { withFileTypes: true })
    .flatMap((f) => (f.isDirectory() ? files(path.join(dir, f.name)) : [path.join(dir, f.name)]));
}

test('every game folder has a page, and every page has a game', () => {
  const games = fs.readdirSync(path.join(ROOT, 'browser-games'), { withFileTypes: true }).filter((d) => d.isDirectory()).map((d) => d.name);
  expect(slugs.sort()).toEqual(games.sort());
});

for (const slug of slugs) {
  test(`${slug}: page, licence and files`, async ({ request }) => {
    const res = await request.get(`/Play/${slug}/`);
    expect(res.status()).toBe(200);
    const body = await res.text();
    expect(body).not.toMatch(/<b>(Warning|Notice|Deprecated|Fatal error)<\/b>/);
    expect(body).toContain('sandbox="allow-scripts allow-pointer-lock"');
    expect(body).toMatch(/Source: https:\/\/github\.com\//);
    expect((await request.get(`/Play/${slug}/cover.webp`)).status()).toBe(200);

    const all = files(path.join(ROOT, 'browser-games', slug));
    expect(all.some((f) => /licen[sc]e(\.\w+)?$/i.test(f)), 'licence file').toBe(true);
    expect(all.filter((f) => /\.(php\d?|phtml|phar|cgi|pl|py|sh|exe)$/i.test(f))).toEqual([]);
    const code = all.filter((f) => /\.(js|html|css)$/.test(f)).map((f) => fs.readFileSync(f, 'utf8')).join('\n');
    expect(code).not.toMatch(/by-nc|non-?commercial/i);
    expect(code).not.toMatch(/googletagmanager|google-analytics|name="?monetization/i);
    const html = fs.readFileSync(path.join(ROOT, 'browser-games', slug, 'index.html'), 'utf8');
    expect(html.indexOf('../sandbox-storage.js')).toBe(html.indexOf('<script src="') + '<script src="'.length);
  });

  test(`${slug}: runs without errors inside its sandbox`, async ({ page }) => {
    const problems = [];
    await page.route(/^https?:\/\/(?!127\.0\.0\.1)/, (route) => {
      problems.push(`asked for ${route.request().url()}`);
      return route.abort();
    });
    page.on('pageerror', (e) => { if (!/play\(\) failed/.test(e.message)) problems.push(e.message); });
    page.on('response', (r) => { if (r.status() >= 400) problems.push(`${r.status()} ${r.url()}`); });
    // Opened directly, so only the .htaccess sandbox applies.
    await page.goto(`/browser-games/${slug}/index.html`);
    await page.waitForTimeout(2000);
    expect(problems).toEqual([]);
    const access = await page.evaluate(() => {
      try { return `cookies: ${document.cookie}`; } catch (e) { return `${window.origin} ${e.name}`; }
    });
    expect(access).toBe('null SecurityError');
  });
}

test('the games are on the Free Games page, in their categories and in the sitemap', async ({ request }) => {
  const free = await (await request.get('/Free-Games.php')).text();
  const sitemap = await (await request.get('/sitemap.php')).text();
  for (const slug of slugs) {
    expect(free).toContain(`/Play/${slug}/`);
    expect(sitemap).toContain(`<loc>https://mms-gaming.com/Play/${slug}/</loc>`);
  }
  expect(await (await request.get('/Card-Games.php')).text()).toContain('/Play/solitaire/');
  const car = await (await request.get('/Car-Games.php')).text();
  expect(car).toContain('/Play/highway-404/');
  expect(car).not.toContain('/Play/solitaire/');
});

test('a game made by someone else is credited to them in structured data', async ({ request }) => {
  const body = await (await request.get('/Play/2048/')).text();
  const game = [...body.matchAll(/<script type="application\/ld\+json">(.*?)<\/script>/gs)].map((m) => JSON.parse(m[1])).find((d) => d['@type'] === 'VideoGame');
  expect(game.author.name).toBe('Gabriele Cirulli');
  expect(game.publisher).toBeUndefined();
});
