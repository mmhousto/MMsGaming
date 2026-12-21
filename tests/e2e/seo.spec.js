// SEO: social tags on every page, noindex on account pages, structured
// data, the generated sitemap and robots.txt.
const fs = require('fs');
const path = require('path');
const { test, expect } = require('@playwright/test');

function jsonLd(body) {
  return [...body.matchAll(/<script type="application\/ld\+json">(.*?)<\/script>/gs)].map((m) => JSON.parse(m[1]));
}

test('pages without their own social tags get them from the title and description', async ({ request }) => {
  const body = await (await request.get('/BattleRoyale/')).text();
  const title = body.match(/<title>(.*?)<\/title>/s)[1].trim();
  expect(body).toContain('<meta property="og:site_name" content="MM&#039;s Gaming Community">');
  expect(body).toContain(`<meta property="og:title" content="${title}">`);
  expect(body).toContain('<meta property="og:image" content="https://mms-gaming.com/MMsGCoo.png">');
  expect(body).toContain('<meta name="twitter:card" content="summary">');
  expect(body).not.toContain('noindex');
  // Added once, inside <head>.
  expect(body.match(/property="og:title"/g)).toHaveLength(1);
  expect(body.indexOf('og:title')).toBeLessThan(body.indexOf('</head>'));
});

test('a page that sets its own og:title is left alone', async ({ request }) => {
  const body = await (await request.get('/')).text();
  expect(body.match(/property="og:title"/g)).toHaveLength(1);
});

test('og:url uses the canonical address', async ({ request }) => {
  const body = await (await request.get('/HGWK/?utm_source=x')).text();
  expect(body).toContain('<meta property="og:url" content="https://mms-gaming.com/HGWK/">');
});

for (const page of ['/login.php', '/register.php', '/forgot-password.php']) {
  test(`${page} is marked noindex`, async ({ request }) => {
    const body = await (await request.get(page)).text();
    expect(body).toContain('<meta name="robots" content="noindex, follow">');
  });
}

test('game pages describe the game as structured data', async ({ request }) => {
  const body = await (await request.get('/HGWK/')).text();
  const game = jsonLd(body).find((d) => d['@type'] === 'VideoGame');
  expect(game).toBeTruthy();
  expect(game.name).toBe('Have Gun, Will Kill');
  expect(game.url).toBe('https://mms-gaming.com/HGWK/');
  expect(game.gamePlatform).toContain('Web browser');
  expect(game.offers.price).toBe('0');
  expect(game.publisher.name).toBe("MM's Gaming Community");
});

test('the home page describes the studio', async ({ request }) => {
  const body = await (await request.get('/')).text();
  const graph = jsonLd(body).find((d) => d['@graph'])['@graph'];
  expect(graph.map((n) => n['@type'])).toEqual(['Organization', 'WebSite', 'WebPage', 'ItemList']);
  const org = graph[0];
  expect(org.telephone).toBe('+1-918-606-2038');
  expect(org.address).toEqual({ '@type': 'PostalAddress', streetAddress: '3171 S 129th E Ave, Ste A #5197',
    addressLocality: 'Tulsa', addressRegion: 'OK', postalCode: '74134', addressCountry: 'US' });
  // Services, with prices as on the page.
  const groups = org.hasOfferCatalog.itemListElement;
  expect(groups.map((g) => g.name)).toEqual(['Publishing & Hosting', 'Indie Game Marketing', 'Unity Game Development']);
  const offers = groups.flatMap((g) => g.itemListElement);
  const byName = Object.fromEntries(offers.map((o) => [o.itemOffered.name, o]));
  expect(byName['Showcase Game Page']).toMatchObject({ '@type': 'Offer', price: '15', priceCurrency: 'USD' });
  expect(byName['Showcase Game Page'].itemOffered['@type']).toBe('Service');
  expect(byName['Browser Game Hosting'].price).toBe('0');
  expect(byName['Publishing Package'].priceSpecification.unitText).toBe('per platform');
  expect(byName['Unity development'].price).toBeUndefined();
  // The games shown on the page.
  const games = graph[3].itemListElement.map((i) => i.item);
  expect(games.every((g) => g['@type'] === 'VideoGame')).toBe(true);
  expect(games.map((g) => g.name)).toContain('Ricomet');
  expect(graph[3].itemListElement[0].position).toBe(1);
});

test('the sitemap lists real pages and games but not account pages', async ({ request }) => {
  const res = await request.get('/sitemap.php');
  expect(res.status()).toBe(200);
  expect(res.headers()['content-type']).toContain('application/xml');
  const xml = await res.text();
  expect(xml).toContain('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">');
  for (const url of ['https://mms-gaming.com/', 'https://mms-gaming.com/Unity-Games.php', 'https://mms-gaming.com/HGWK/',
    'https://mms-gaming.com/Gravity-Balls/', 'https://mms-gaming.com/blog/']) {
    expect(xml).toContain(`<loc>${url}</loc>`);
  }
  for (const bad of ['login.php', 'register.php', 'forgot-password.php', 'profile.php', 'blog/index.php', '/tests/', '/templates/']) {
    expect(xml).not.toContain(bad);
  }
  // Every address appears once.
  const locs = [...xml.matchAll(/<loc>(.*?)<\/loc>/g)].map((m) => m[1]);
  expect(new Set(locs).size).toBe(locs.length);
});

test('robots.txt allows crawling and points at the sitemap', async ({ request }) => {
  const txt = await (await request.get('/robots.txt')).text();
  expect(txt).toMatch(/User-agent: \*\n(Content-Signal: [^\n]+\n)?Allow: \/\n/);
  expect(txt).toContain('Sitemap: https://mms-gaming.com/sitemap.xml');
  expect(txt).not.toMatch(/Disallow: \/\s*$/m);
});

test('.htaccess serves sitemap.xml from sitemap.php', () => {
  const htaccess = fs.readFileSync(path.join(__dirname, '../../.htaccess'), 'utf8');
  expect(htaccess).toContain('RewriteRule ^sitemap\\.xml$ sitemap.php [L]');
});

test('blog canonical links point at real pages', async ({ request }) => {
  const body = await (await request.get('/blog/')).text();
  expect(body).toContain('<link rel="canonical" href="https://mms-gaming.com/blog/">');
  const post = await (await request.get('/blog/Precision-New-Input-System-Cinemachine-and-Target-Follow.php')).text();
  expect(post).toContain('<link rel="canonical" href="https://mms-gaming.com/blog/Precision-New-Input-System-Cinemachine-and-Target-Follow.php">');
});

test('every public page fits phone screens (viewport tag)', async () => {
  const root = path.join(__dirname, '../..');
  const pages = fs.readdirSync(root, { withFileTypes: true })
    .filter((d) => d.isDirectory() && fs.existsSync(path.join(root, d.name, 'index.php')))
    .map((d) => `${d.name}/index.php`)
    .filter((p) => !/^(tests|templates|db|docs|node_modules)\//.test(p))
    .concat(fs.readdirSync(root).filter((f) => /\.(php|html)$/.test(f)));
  const missing = pages.filter((p) => {
    const src = fs.readFileSync(path.join(root, p), 'utf8');
    return /<\/head>/i.test(src) && !/name="viewport"/i.test(src) && p !== 'freecontactforminstall.php';
  });
  expect(missing).toEqual([]);
});

test('UNO Online is now Duo with Friends at /Duo/', async ({ request }) => {
  const body = await (await request.get('/Duo/')).text();
  expect(body).toContain('<title>Play Duo with Friends Online Free | Multiplayer Card Game</title>');
  expect(body).toContain('<link rel="canonical" href="https://mms-gaming.com/Duo/">');
  expect(body).not.toContain('UNO');
  expect(body).not.toContain('must be played in http');
  const htaccess = fs.readFileSync(path.join(__dirname, '../../.htaccess'), 'utf8');
  expect(htaccess).toContain('RewriteRule ^UNO(/.*)?$ /Duo/ [R=301,L]');
  const xml = await (await request.get('/sitemap.php')).text();
  expect(xml).toContain('<loc>https://mms-gaming.com/Duo/</loc>');
  expect(xml).not.toContain('/UNO/');
});

test('Krew.io no longer tells visitors to switch to http', async ({ request }) => {
  const body = await (await request.get('/Krew/')).text();
  expect(body).not.toContain('must be played in http');
});

test('Slither.io is gone and its old links go to the IO Games page', async ({ request }) => {
  const htaccess = fs.readFileSync(path.join(__dirname, '../../.htaccess'), 'utf8');
  expect(htaccess).toContain('RewriteRule ^Slither(/.*)?$ /IO-Games.php [R=301,L]');
  const xml = await (await request.get('/sitemap.php')).text();
  expect(xml).not.toContain('Slither');
  expect(await (await request.get('/about.php')).text()).not.toContain('/Slither/');
});

test('a blog post shows its article when opened directly (e.g. from Google)', async ({ request }) => {
  const body = await (await request.get('/blog/Best-Io-Games.php')).text();
  expect(body).toContain('<h1>Test Post</h1>');
  expect(body).toContain('Test body');
});

test('the blog list links to posts with normal links search engines can follow', async ({ request }) => {
  const body = await (await request.get('/blog/')).text();
  expect(body).toContain("<a class='read-Btn' href='blog/Best-Io-Games.php'>Read more &raquo;</a>");
});

test('every blog page uses the shared blog layout', () => {
  const dir = path.join(__dirname, '../../blog');
  for (const f of fs.readdirSync(dir).filter((n) => n.endsWith('.php'))) {
    const src = fs.readFileSync(path.join(dir, f), 'utf8');
    // The link carries ?v=<file modified time> so CDN-cached copies refresh.
    expect(src, f).toContain(
      `<link rel="stylesheet" href="/css/blog.css?v=<?php echo @filemtime(__DIR__ . '/../css/blog.css') ?: 1; ?>">`
    );
    expect(src, f).toContain('<div class="row blog-layout">');
  }
});

test('blog pages link a versioned blog.css so CSS updates get past the CDN cache', async ({ request }) => {
  for (const page of ['/blog/', '/blog/Best-Io-Games.php']) {
    const body = await (await request.get(page)).text();
    expect(body, page).toMatch(/<link rel="stylesheet" href="\/css\/blog\.css\?v=[1-9]\d{8,}">/);
  }
});

test('each blog post has one AdSense banner, in the sidebar', async ({ request }) => {
  const dir = path.join(__dirname, '../../blog');
  for (const f of fs.readdirSync(dir).filter((n) => n.endsWith('.php') && n !== 'index.php')) {
    const body = await (await request.get('/blog/' + f)).text();
    expect(body.match(/class="adsbygoogle"/g), f).toHaveLength(1);
    const side = body.slice(body.indexOf('class="rightcolumn"'));
    expect(side.indexOf('class="adsbygoogle"'), f).toBeGreaterThan(-1);
    expect(side.indexOf('class="adsbygoogle"'), f).toBeLessThan(side.indexOf('class="leftcolumn"'));
  }
});

test('the blog front page is a gaming news hub, not a request for writers', async ({ request }) => {
  const body = await (await request.get('/blog/')).text();
  expect(body).toContain('All Your Gaming News in One Place');
  expect(body).toContain('focus on the indie community');
  expect(body).not.toContain('GTA');
  expect(body).not.toContain('interested in blogging');
  expect(body).not.toContain('Need someone to write me');
});

test('Slush.io, Hole.io and Carjack.io are gone and their old links go to the IO Games page', async ({ request }) => {
  const htaccess = fs.readFileSync(path.join(__dirname, '../../.htaccess'), 'utf8');
  expect(htaccess).toContain('RewriteRule ^(Slush-io|Hole-io|Carjack-io)(/.*)?$ /IO-Games.php [R=301,L]');
  const root = path.join(__dirname, '../..');
  for (const dir of ['Slush-io', 'Hole-io', 'Carjack-io']) {
    expect(fs.existsSync(path.join(root, dir)), dir).toBe(false);
  }
  const xml = await (await request.get('/sitemap.php')).text();
  const images = fs.readFileSync(path.join(root, 'image-sitemap.xml'), 'utf8');
  for (const name of ['Slush-io', 'Hole-io', 'Carjack-io']) {
    expect(xml, name).not.toContain(name);
    expect(images, name).not.toContain(name);
  }
  expect(await (await request.get('/Madalin/')).text()).not.toContain('Carjack');
});

test.describe('Recent Posts sidebar', () => {
  const { query } = require('../helpers/db');
  test.beforeAll(() => {
    query(`INSERT INTO posts (title, summary, posted, image, alt, href, author, content) VALUES
      ('Older Post', 's', '2026-02-01', '/blog/images/old.jpg', 'old', 'Shooting-and-Mouse-Look.php', 'MM', 'b'),
      ('Newest Post', 's', '2026-03-01', '/blog/images/new.jpg', 'new', 'Top-Steam-Games-April-2025.php', 'MM', 'b')`);
  });
  test.afterAll(() => {
    query("DELETE FROM posts WHERE title IN ('Older Post', 'Newest Post')");
  });

  test('the blog front page lists the newest posts first', async ({ request }) => {
    const body = await (await request.get('/blog/')).text();
    expect(body).not.toContain('Popular Post');
    const card = body.slice(body.indexOf('<div class="card recent-posts">'));
    expect(card).toContain('<h3>Recent Posts</h3>');
    const order = ['Newest Post', 'Older Post', 'Test Post'].map((t) => card.indexOf(`<span class="recent-post-title">${t}</span>`));
    expect(order.every((i) => i > -1)).toBe(true);
    expect(order).toEqual([...order].sort((a, b) => a - b));
    expect(card).toContain('<a class="recent-post" href="/blog/Top-Steam-Games-April-2025.php">');
    expect(card).toContain('<a class="recent-post" href="/blog/Best-Io-Games.php">');
  });

  test('an article does not list itself', async ({ request }) => {
    const body = await (await request.get('/blog/Top-Steam-Games-April-2025.php')).text();
    const card = body.slice(body.indexOf('<div class="card recent-posts">'), body.indexOf('class="leftcolumn"', body.indexOf('recent-posts')));
    expect(card).not.toContain('Newest Post');
    expect(card).toContain('Older Post');
    expect(card).toContain('Test Post');
  });
});

test('Follow Me links to Facebook, X and TikTok on every blog page', async ({ request }) => {
  const dir = path.join(__dirname, '../../blog');
  for (const f of fs.readdirSync(dir).filter((n) => n.endsWith('.php'))) {
    const body = await (await request.get('/blog/' + f)).text();
    expect(body, f).toContain('href="https://x.com/MMs_Gaming_Co"');
    expect(body, f).toContain('href="https://www.tiktok.com/@mmsgamingco"');
    expect(body, f).toContain('href="https://www.facebook.com/MMsGamingCo/"');
    expect(body, f).not.toContain('twitter.com/');
  }
});

test('the X and TikTok icons load', async ({ request }) => {
  for (const icon of ['/Icons/x-logo-white-48.png', '/Icons/x-logo-white-48.webp', '/Icons/tiktok-icon-100.png', '/Icons/tiktok-icon-100.webp']) {
    const res = await request.get(icon);
    expect(res.status(), icon).toBe(200);
  }
});
