// The Free Games page and its category pages (templates/free-games-page.php):
// the right games in each list, search, sorting, "Show more" and phone layout.
const { test, expect } = require('@playwright/test');
const { execFileSync } = require('child_process');
const path = require('path');
const { query, scalar, q } = require('../helpers/db');

const PAGES = {
  'Free-Games.php': '1=1',
  'Multiplayer-Games.php': "genre LIKE '%Multiplayer%'",
  'IO-Games.php': "genre LIKE '%IO%'",
  'Strategy-Games.php': "genre LIKE '%Strategy%'",
  'FPS-Games.php': "genre LIKE '%FPS%'",
  'Car-Games.php': "genre LIKE '%Car%' AND genre NOT LIKE '%Card%'",
  'Card-Games.php': "genre LIKE '%Card%'",
};
const PAGE_SIZE = 30;

const LIB = path.join(__dirname, '..', '..', 'lib', 'free-games.php');
const php = (code) => execFileSync('php', ['-r', `require ${JSON.stringify(LIB)}; ${code}`], { encoding: 'utf8' });

test.beforeEach(async ({ page }) => {
  await page.route(/^https?:\/\/(?!127\.0\.0\.1)/, (route) => route.abort());
});

for (const [file, where] of Object.entries(PAGES)) {
  test(`${file} lists its games and marks its category`, async ({ request }) => {
    const body = await (await request.get(`/${file}`)).text();
    const count = Number(scalar(`SELECT COUNT(*) FROM games WHERE ${where}`));
    expect(count).toBeGreaterThan(0);
    // Games in their own folder (Play/<name>/) are listed too; the rest come from the database.
    const cards = [...body.matchAll(/class="fg-card" href="([^"]+)"/g)].map((m) => m[1]);
    expect(cards.filter((href) => !href.startsWith('/Play/'))).toHaveLength(count);
    const current = body.match(/<a class="fg-chip" href="([^"]+)" aria-current="page">[^<]*<span class="fg-count">(\d+)</);
    expect(current[1]).toBe(`/${file}`);
    expect(Number(current[2])).toBe(cards.length);
    expect(body).toContain(`<link rel="canonical" href="https://mms-gaming.com/${file}">`);
  });
}

test('search, sort and "Show more"', async ({ page }) => {
  query(`INSERT INTO games (title, img, imgDesc, genre) VALUES ${Array.from({ length: PAGE_SIZE }, (_, i) => `('Zz Filler ${i + 1}', 'Krunker', 'Filler', 'Strategy')`).join(',')}`);
  query(`INSERT INTO games (title, img, imgDesc, genre) VALUES ('Aardvark Racer', 'Krunker', 'Racing', 'Car')`);
  try {
    await page.goto('/Free-Games.php');
    const shown = page.locator('.fg-item:visible');
    await expect(shown).toHaveCount(PAGE_SIZE);
    // Newest first: the last row added leads the database games.
    await expect(page.locator('.fg-card:not([href^="/Play/"])').first()).toContainText('Aardvark Racer');

    await page.getByRole('button', { name: 'Show more games' }).click();
    await expect(shown).toHaveCount(PAGE_SIZE * 2);

    await page.locator('#fg-sort').selectOption('name');
    const names = await page.locator('.fg-name').allTextContents();
    expect(names).toEqual([...names].sort((a, b) => a.localeCompare(b, 'en', { numeric: true })));
    await expect(shown).toHaveCount(PAGE_SIZE);

    // Search looks through every game, not only the ones showing.
    await page.locator('#fg-search').fill('filler 30');
    await expect(shown).toHaveCount(1);
    await expect(page.locator('#fg-status')).toHaveText('1 game found.');
    await page.locator('#fg-search').fill('no such game');
    await expect(page.locator('#fg-status')).toHaveText('No games match your search.');
  } finally {
    query("DELETE FROM games WHERE title LIKE 'Zz Filler%' OR title = 'Aardvark Racer'");
  }
});

test('game text from the database is escaped', async ({ request }) => {
  const evil = `<script>alert(1)</script>"'`;
  query(`INSERT INTO games (title, img, imgDesc, genre) VALUES (${q(evil)}, 'Krunker', ${q(evil)}, 'IO'), ('Bad Path', 'javascript:alert(1)//', '', 'IO')`);
  try {
    const body = await (await request.get('/IO-Games.php')).text();
    expect(body).not.toContain('<script>alert(1)');
    expect(body).toContain('&lt;script&gt;alert(1)&lt;/script&gt;&quot;&#039;');
    expect(body).not.toContain('javascript:alert');
  } finally {
    query("DELETE FROM games WHERE title LIKE '%alert(1)%' OR title = 'Bad Path'");
  }
});

test('phone: no sideways scrolling, and the menu opens', async ({ page }) => {
  await page.setViewportSize({ width: 375, height: 800 });
  await page.goto('/Free-Games.php');
  expect(await page.evaluate(() => document.body.scrollWidth)).toBeLessThanOrEqual(375);
  await expect(page.locator('#myTopnav a', { hasText: 'Scoreboard' })).toBeHidden();
  await page.locator('#myTopnav a.icon').click({ force: true });
  await expect(page.locator('#myTopnav a', { hasText: 'Scoreboard' })).toBeVisible();
});

test('categories and "New" badges for games in their own folder', () => {
  expect(php(`echo json_encode([free_game_categories('Action', true), free_game_categories('IO, Card', true), free_game_categories('Car Multiplayer', true)]);`))
    .toBe('[[],["io","card"],["multiplayer","car"]]');
  const day = (offset) => `(new DateTime('${offset} days', new DateTimeZone('America/Chicago')))->format('Y-m-d')`;
  expect(php(`echo json_encode(array_map('free_game_is_new', [${day('-0')}, ${day('-13')}, ${day('-14')}, ${day('+1')}, null, 'soon']));`))
    .toBe('[true,true,false,false,false,false]');
});
