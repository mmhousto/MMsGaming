// @ts-check
// sites.mms-gaming.com for AI search and AI agents: robots.txt, the sitemap,
// llms.txt, Markdown, Link headers, structured data, the MCP server card and
// the browser tools (sites/js/webmcp.js). The files sites/.htaccess serves are
// reached here through tests/scripts/router.php.
const { test, expect } = require('@playwright/test');

const SITE = 'https://sites.mms-gaming.com';
const ORDER = 'https://dev.mms-gaming.com/register.php?service=';

test('robots.txt points to a sitemap that lists the page', async ({ request }) => {
  expect(await (await request.get('/sites/robots.txt')).text()).toContain(`\nSitemap: ${SITE}/sitemap.xml\n`);
  const res = await request.get('/sites/sitemap.xml');
  expect(res.status()).toBe(200);
  expect(res.headers()['content-type']).toContain('application/xml');
  const xml = await res.text();
  expect(xml).toMatch(/<url><loc>https:\/\/sites\.mms-gaming\.com\/<\/loc><lastmod>\d{4}-\d{2}-\d{2}<\/lastmod><\/url>/);
  // The 3D example is a made-up shop and marked noindex, so it isn't offered.
  expect(xml).not.toContain('demo');
});

test('llms.txt has the prices, what is included, the answers and the links', async ({ request }) => {
  const res = await request.get('/sites/llms.txt');
  expect(res.status()).toBe(200);
  expect(res.headers()['content-type']).toContain('text/plain');
  const body = await res.text();
  expect(body).toMatch(/^# Websites by MM’s Gaming\n\n> /);
  expect(body).toContain(`[One-Page Website](${ORDER}website): $149 once.`);
  expect(body).toContain(`[Interactive Website](${ORDER}interactive-website): $250 once.`);
  for (const s of ['## Not included', '### Are there monthly fees?', 'https://mms-gaming.com/about.php', 'https://mms-gaming.com/contactform.html']) expect(body).toContain(s);
});

test('files anyone may cache carry no session cookie', async ({ request }) => {
  for (const file of ['llms.txt', 'sitemap.xml', '.well-known/mcp/server-card.json']) {
    const headers = (await request.get(`/sites/${file}`)).headers();
    expect(headers['cache-control'], file).toContain('public');
    expect(headers['set-cookie'], file).toBeUndefined();
  }
});

test('the home page serves Markdown on request and advertises it in a Link header', async ({ request }) => {
  const md = await request.get('/sites/', { headers: { Accept: 'text/markdown, text/html;q=0.5' } });
  expect(md.headers()['content-type']).toBe('text/markdown; charset=utf-8');
  expect(md.headers()['vary']).toContain('Accept');
  expect(md.headers()['cache-control']).toContain('no-store');
  expect(await md.text()).toBe(await (await request.get('/sites/llms.txt')).text());

  const html = await request.get('/sites/', { headers: { Accept: 'text/html,*/*;q=0.8' } });
  expect(html.headers()['content-type']).toContain('text/html');
  expect(html.headers()['vary']).toContain('Accept');
  const link = html.headers()['link'];
  expect(link).toContain(`<${SITE}/llms.txt>; rel="alternate"; type="text/markdown"`);
  expect(link).toContain(`<${SITE}/.well-known/mcp/server-card.json>; rel="service-desc"`);
  expect(link).toContain(`<${SITE}/sitemap.xml>; rel="sitemap"`);
});

test('structured data: the same studio as the main site, both websites and the questions', async ({ request }) => {
  const graph = async (url) => JSON.parse((await (await request.get(url)).text()).match(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/)[1])['@graph'];
  const nodes = await graph('/sites/');
  const ofType = (type) => nodes.filter((n) => n['@type'] === type);
  const { hasOfferCatalog, ...mainOrg } = (await graph('/index.php')).find((n) => n['@type'] === 'Organization');
  expect(hasOfferCatalog).toBeTruthy();
  expect(ofType('Organization')).toEqual([mainOrg]);
  expect(mainOrg['@id']).toBe('https://mms-gaming.com/#org');
  expect(mainOrg.sameAs).toContain('https://x.com/MMs_Gaming_Co');
  expect(ofType('WebSite')).toHaveLength(1);
  expect(ofType('WebPage')).toHaveLength(1);
  expect(ofType('Service').map((s) => [s.name, s.offers.price, s.offers.url])).toEqual([
    ['One-Page Website', '149.00', `${ORDER}website`], ['Interactive Website', '250.00', `${ORDER}interactive-website`]]);

  // Every question in the data is one that visitors can read on the page, and the other way round.
  const html = await (await request.get('/sites/')).text();
  const asked = [...html.matchAll(/<summary>(.*?)<\/summary>/g)].map((m) => m[1]);
  expect(asked.length).toBeGreaterThan(4);
  expect(ofType('FAQPage')[0].mainEntity.map((q) => q.name)).toEqual(asked);
});

test('the footer links to About, Contact and the legal pages', async ({ page }) => {
  await page.goto('/sites/');
  for (const [name, path] of [['About', 'about.php'], ['Contact', 'contactform.html'], ['Terms', 'terms.html'], ['Privacy', 'privacyPolicy.html']]) {
    await expect(page.locator('footer').getByRole('link', { name, exact: true })).toHaveAttribute('href', `https://mms-gaming.com/${path}`);
  }
});

test('the MCP server card is the main site’s, for the endpoint that exists', async ({ request }) => {
  const card = await (await request.get('/sites/.well-known/mcp/server-card.json')).json();
  expect(card).toEqual(await (await request.get('/.well-known/mcp/server-card.json')).json());
  expect(card.transport.endpoint).toBe('https://mms-gaming.com/mcp');
});

// Where browsers have kept the WebMCP API, oldest first.
for (const where of ['navigator.modelContext', 'document.modelContext', 'window.toolManager']) {
  test(`browser tools register on ${where} and only open our own order form`, async ({ page }) => {
    const problems = [];
    page.on('console', (m) => { if (m.type() === 'error' || m.type() === 'warning') problems.push(m.text()); });
    page.on('pageerror', (e) => problems.push(e.message));
    await page.addInitScript((path) => {
      const tools = {};
      const [owner, name] = path.split('.');
      Object.defineProperty({ navigator, document, window }[owner], name, { value: { registerTool: async (t) => { tools[t.name] = t; } } });
      Object.defineProperty(window, '__tools', { value: tools });
    }, where);
    await page.route('https://dev.mms-gaming.com/**', (route) => route.fulfill({ contentType: 'text/html', body: 'Order form' }));
    await page.goto('/sites/');
    const run = (name, args) => page.evaluate(([n, a]) => window['__tools'][n].execute(a), [name, args]);

    const shapes = await page.evaluate(() => Object.values(window['__tools']).map((t) => [t.name, t.inputSchema.type, t.description === t.naturalLanguageProperties.description]));
    expect(shapes).toEqual([['get_website_options', 'object', true], ['get_contact_info', 'object', true], ['open_order_page', 'object', true]]);
    const options = await run('get_website_options', {});
    expect(options.websites.map((w) => [w.id, w.price])).toEqual([['website', '$149'], ['interactive-website', '$250']]);
    expect((await run('get_contact_info', {})).contact_form).toBe('https://mms-gaming.com/contactform.html');

    for (const website of ['https://evil.example/', 'constructor', undefined]) {
      expect((await run('open_order_page', { website })).error).toContain('Unknown website');
    }
    expect(page.url()).toMatch(/\/sites\/$/);
    expect(problems).toEqual([]);
    await run('open_order_page', { website: 'interactive-website' });
    await page.waitForURL(`${ORDER}interactive-website`);
  });
}
