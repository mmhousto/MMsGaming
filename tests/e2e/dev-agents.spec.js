// @ts-check
// The developer portal (dev/) for AI search and agents: robots.txt, sitemap,
// llms.txt, Markdown, Link header, structured data, MCP card, browser tools.
const { test, expect } = require('@playwright/test');

const DEV = 'https://dev.mms-gaming.com';

test('robots.txt opens the home page and its agent files only, and names the sitemap', async ({ request }) => {
  const body = await (await request.get('/dev/robots.txt')).text();
  expect(body).toContain(`\nSitemap: ${DEV}/sitemap.xml\n`);
  expect(body).toContain('\nDisallow: /\n');
  for (const p of ['/$', '/sitemap.xml$', '/llms.txt$', '/.well-known/mcp']) expect(body).toContain(`\nAllow: ${p}\n`);
  expect(body).not.toContain('.php');
});

test('sitemap.xml lists the public pages, apart from the main site’s', async ({ request }) => {
  const res = await request.get('/dev/sitemap.xml');
  expect(res.status()).toBe(200);
  expect(res.headers()['content-type']).toContain('application/xml');
  const xml = await res.text();
  expect(xml.match(/<loc>[^<]+<\/loc>/g)).toEqual([`<loc>${DEV}/</loc>`, `<loc>${DEV}/build-check</loc>`, `<loc>${DEV}/downloads</loc>`]);
  expect(xml).toMatch(/<lastmod>\d{4}-\d{2}-\d{2}<\/lastmod>/);
  expect(await (await request.get('/sitemap.xml')).text()).not.toContain(DEV);
});

test('llms.txt has every service on the page, with its price', async ({ request }) => {
  const res = await request.get('/dev/llms.txt');
  expect(res.status()).toBe(200);
  expect(res.headers()['content-type']).toContain('text/plain');
  const body = await res.text();
  expect(body.startsWith("# MM's Gaming Developer Portal\n\n> ")).toBe(true);
  expect(body).toContain(`- [Spotlight Combo](${DEV}/register.php?service=spotlight): $5.00. `);
  const page = await (await request.get('/dev/')).text();
  const onPage = [...page.matchAll(/register\.php\?service=([a-z0-9-]+)"/g)].map((m) => m[1]);
  expect(onPage.length).toBeGreaterThan(10);
  for (const key of onPage) expect(body).toContain(`?service=${key})`);
});

test('files that caches may keep never carry a session cookie', async ({ playwright, baseURL }) => {
  const fresh = await playwright.request.newContext({ baseURL });
  for (const p of ['sitemap.xml', 'llms.txt', '.well-known/mcp/server-card.json']) {
    const res = await fresh.get('/dev/' + p);
    expect(res.status(), p).toBe(200);
    expect(res.headers()['set-cookie'], p).toBeUndefined();
  }
  await fresh.dispose();
});

test('the home page gives agents Markdown and a Link header; browsers still get the page', async ({ request }) => {
  const md = await request.get('/dev/', { headers: { Accept: 'text/markdown' } });
  expect(md.headers()['content-type']).toBe('text/markdown; charset=utf-8');
  expect(md.headers()['vary']).toContain('Accept');
  expect(md.headers()['cache-control']).toContain('no-store');
  expect(await md.text()).toMatch(/^# MM's Gaming Developer Portal\n/);

  const html = await request.get('/dev/', { headers: { Accept: 'text/html,*/*;q=0.8' } });
  expect(html.headers()['content-type']).toContain('text/html');
  expect(html.headers()['vary']).toContain('Accept');
  expect(html.headers()['x-frame-options']).toBe('DENY');
  const link = html.headers()['link'];
  expect(link).toContain(`<${DEV}/llms.txt>; rel="alternate"; type="text/markdown"`);
  expect(link).toContain(`<${DEV}/.well-known/mcp/server-card.json>; rel="service-desc"`);
  expect(link).toContain(`<${DEV}/sitemap.xml>; rel="sitemap"`);
});

test('structured data: the same studio as the main site, and what can be ordered', async ({ request }) => {
  const graph = async (url) => JSON.parse((await (await request.get(url)).text()).match(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/)[1])['@graph'];
  const dev = await graph('/dev/');
  expect(dev.map((n) => n['@type'])).toEqual(['Organization', 'WebSite', 'WebPage', 'OfferCatalog']);
  const { hasOfferCatalog, ...main } = (await graph('/index.php')).find((n) => n['@type'] === 'Organization');
  expect(hasOfferCatalog).toBeTruthy();
  expect(dev[0]).toEqual(main);
  expect(dev[0].sameAs).toContain('https://x.com/MMs_Gaming_Co');
  const offers = dev[3].itemListElement.flatMap((g) => g.itemListElement);
  expect(offers.find((o) => o.itemOffered.name === 'Spotlight Combo')).toMatchObject({ price: '5.00', priceCurrency: 'USD' });
  // Account pages carry none of this.
  expect(await (await request.get('/dev/login.php')).text()).not.toMatch(/ld\+json|webmcp|dp-agent-data/);
});

test('the MCP server card describes the studio’s real endpoint, which lists what can be ordered', async ({ request }) => {
  const res = await request.get('/dev/.well-known/mcp/server-card.json');
  expect(res.status()).toBe(200);
  const card = await res.json();
  expect(card).toEqual(await (await request.get('/.well-known/mcp/server-card.json')).json());
  expect(card.transport.endpoint).toBe('https://mms-gaming.com/mcp');
  expect(card.tools.map((t) => t.name)).toContain('get_order_options');
  expect((await request.post('/dev/.well-known/mcp/server-card.json', { data: {} })).status()).toBe(405);

  const call = await request.post('/mcp', { data: { jsonrpc: '2.0', id: 1, method: 'tools/call', params: { name: 'get_order_options' } } });
  const { options } = (await call.json()).result.structuredContent;
  expect(options.find((o) => o.service === 'website')).toMatchObject({ price: '$149.00', order_url: `${DEV}/register.php?service=website` });
  expect(options.find((o) => o.service === 'development').price).toBe('Quoted per project (quoted first)');
});

for (const where of ['window.toolManager', 'document.modelContext', 'navigator.modelContext']) {
  test(`browser tools (WebMCP) register on ${where} and only open the order page`, async ({ page }) => {
    await page.addInitScript((on) => {
      // @ts-ignore
      window.__tools = {};
      const [owner, name] = on.split('.');
      // @ts-ignore
      Object.defineProperty(window[owner], name, {
        // @ts-ignore
        value: { registerTool: async (tool) => { window.__tools[tool.name] = tool; } },
      });
    }, where);
    await page.goto('/dev/');
    // @ts-ignore
    await page.waitForFunction(() => Object.keys(window.__tools).length === 3);
    // @ts-ignore
    const call = (name, args) => page.evaluate(([n, a]) => window.__tools[n].execute(a), [name, args]);
    const services = JSON.parse((await call('list_services')).content[0].text);
    expect(services.find((s) => s.service === 'spotlight').price).toBe('$5.00');
    expect((await call('get_contact_info')).content[0].text).toContain('contactform.html');
    for (const bad of ['https://evil.example/', '"],a', undefined]) {
      expect((await call('start_order', { service: bad })).content[0].text).toContain('Unknown service');
    }
    expect(page.url()).toMatch(/\/dev\/$/);
    await Promise.all([page.waitForURL('**/dev/register.php?service=spotlight'), call('start_order', { service: 'spotlight' }).catch(() => {})]);
  });
}
