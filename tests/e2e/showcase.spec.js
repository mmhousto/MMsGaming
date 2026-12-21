// Showcase: other developers' games (showcase_games table) at /Showcase/.
const { test, expect } = require('@playwright/test');
const { mysql } = require('../helpers/db');

function jsonLd(body) {
  return [...body.matchAll(/<script type="application\/ld\+json">(.*?)<\/script>/gs)].map((m) => JSON.parse(m[1]));
}

test('the Showcase page lists live games only, under the highlighted Showcase tab', async ({ request }) => {
  const res = await request.get('/Showcase/');
  expect(res.status()).toBe(200);
  const body = await res.text();
  expect(body).toContain('<h1 class="showcase-title" id="showcase-title"><strong>SHOWCASE GAMES</strong></h1>');
  expect(body).toContain('<link rel="canonical" href="https://mms-gaming.com/Showcase/">');
  const tab = body.match(/<a class="tablink"[^>]*>Showcase<\/a>/)[0];
  expect(tab).toContain('background-color: white;');

  // Live: published and live_from reached. Not live yet or unpublished: left out.
  expect(body).toContain('<a class="showcase-card" href="/Showcase/Test-Showcase/">');
  expect(body).toContain('Test Showcase Game');
  expect(body).toContain('by Pixel Pine Games');
  expect(body).toContain('Adventure · Windows, Mac');
  expect(body).not.toContain('Future Showcase Game');
  expect(body).not.toContain('Hidden Showcase Game');

  const list = jsonLd(body).find((d) => d['@type'] === 'CollectionPage');
  expect(list.mainEntity.itemListElement).toEqual([
    { '@type': 'ListItem', position: 1, url: 'https://mms-gaming.com/Showcase/Test-Showcase/', name: 'Test Showcase Game' },
  ]);

  // Developers can order a page from here.
  expect(body).toContain('href="https://dev.mms-gaming.com/register.php?service=showcase-page"');
  expect(body).toContain('href="https://dev.mms-gaming.com/order-new.php?service=showcase-page"');
  expect(body).toContain('One-time $15.');
});

test('with no live games the Showcase page says the first ones are on their way', async ({ request }) => {
  mysql('UPDATE showcase_games SET published = published + 10');
  try {
    const body = await (await request.get('/Showcase/')).text();
    expect(body).toContain('id="showcase-empty"');
    expect(body).not.toContain('class="showcase-card"');
    expect(body).toContain('Get a Showcase Game Page');
  } finally {
    mysql('UPDATE showcase_games SET published = published - 10');
  }
});

test('a showcase game page lives under /Showcase/, credits its developer and sits under the Showcase tab', async ({ request }) => {
  const body = await (await request.get('/tests/fixtures/showcase-landing.php')).text();
  expect(body).toContain('<link rel="canonical" href="https://mms-gaming.com/Showcase/Test-Showcase/">');
  expect(body).toContain('Showcase game by <a href="https://pixelpine.example/" target="_blank" rel="noopener">Pixel Pine Games</a>');
  const tab = body.match(/<a class="tablink"[^>]*>Showcase<\/a>/)[0];
  expect(tab).toContain('background-color: white;');
  const game = jsonLd(body).find((d) => d['@type'] === 'VideoGame');
  expect(game.author).toEqual({ '@type': 'Organization', name: 'Pixel Pine Games', url: 'https://pixelpine.example/' });
  expect(game.publisher.name).toBe('Pixel Pine Games');

  // Our own games keep their address, the Our Games tab and our name.
  const ours = await (await request.get('/Ricomet/')).text();
  expect(ours).not.toContain('gl-showcase-credit');
  expect(ours.match(/<a class="tablink"[^>]*>Our Games<\/a>/)[0]).toContain('background-color: white;');
  expect(jsonLd(ours).find((d) => d['@type'] === 'VideoGame').author.name).toBe("MM's Gaming Community");
});

test('the sitemap and the agent page list include the Showcase page', async ({ request }) => {
  const sitemap = await (await request.get('/sitemap.php')).text();
  expect(sitemap).toContain('<loc>https://mms-gaming.com/Showcase/</loc>');
  // The listing folder is not mistaken for a third-party game.
  expect(sitemap.match(/Showcase\/<\/loc>/g)).toHaveLength(1);
  const llms = await (await request.get('/llms.txt')).text();
  expect(llms).toContain('https://mms-gaming.com/Showcase/');
});
