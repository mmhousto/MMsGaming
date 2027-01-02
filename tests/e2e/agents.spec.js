// @ts-check
// AI search and AI agents: robots.txt content signals, /llms.txt, the MCP
// endpoint (/mcp) and its server card, browser tools (js/webmcp.js),
// Organization contact data and sitemap dates.
const fs = require('fs');
const path = require('path');
const { test, expect } = require('@playwright/test');

// The public contact email, as set in lib/agent.php (SITE_EMAIL).
const EMAIL = fs.readFileSync(path.join(__dirname, '..', '..', 'lib', 'agent.php'), 'utf8').match(/const SITE_EMAIL = '([^']+)'/)[1];

async function rpc(request, body) {
  const res = await request.post('/mcp', { data: body, headers: { 'Content-Type': 'application/json', Accept: 'application/json, text/event-stream' } });
  return { status: res.status(), json: res.status() === 202 ? null : await res.json(), headers: res.headers() };
}

async function callTool(request, name, args = {}) {
  const { json } = await rpc(request, { jsonrpc: '2.0', id: 7, method: 'tools/call', params: { name, arguments: args } });
  return json.result;
}

test('robots.txt says how AI may use the content and points to llms.txt', async ({ request }) => {
  const body = await (await request.get('/robots.txt')).text();
  expect(body).toMatch(/User-agent: \*\nContent-Signal: search=yes, ai-input=yes, ai-train=no\n/);
  expect(body).toContain('https://mms-gaming.com/llms.txt');
  expect(body).toContain('Sitemap: https://mms-gaming.com/sitemap.xml');
});

test('llms.txt summarizes the site: games, services, blog, contact', async ({ request }) => {
  const res = await request.get('/llms.txt');
  expect(res.status()).toBe(200);
  expect(res.headers()['content-type']).toContain('text/plain');
  const body = await res.text();
  expect(body.startsWith("# MM's Gaming Community\n\n> ")).toBe(true);
  expect(body).toContain(EMAIL);
  expect(body).toContain('https://mms-gaming.com/contactform.html');
  expect(body).toContain('## Our games');
  expect(body).toContain('- [Ricomet](https://mms-gaming.com/Ricomet/)');
  expect(body).toContain('- [ZombCube](https://mms-gaming.com/ZombCube/)');
  // A game with stores that aren't open yet (no url) still lists, without them.
  expect(body).toContain('- [ZombSquare](https://mms-gaming.com/ZombSquare/)');
  expect(body).not.toContain('Join our Discord'); // not a place to play
  expect(body).toContain('Spotlight Combo ($5)');
  expect(body).toContain('## Blog: indie gaming news');
  expect(body).toContain('https://mms-gaming.com/mcp');
});

test('MCP: initialize, list tools, call each one', async ({ request }) => {
  const init = await rpc(request, { jsonrpc: '2.0', id: 1, method: 'initialize',
    params: { protocolVersion: '2025-06-18', capabilities: {}, clientInfo: { name: 'generic-client', version: '1' } } });
  expect(init.status).toBe(200);
  expect(init.headers['access-control-allow-origin']).toBe('*');
  expect(init.json.result.protocolVersion).toBe('2025-06-18');
  expect(init.json.result.serverInfo.name).toBe('mms-gaming');
  expect(init.json.result.capabilities.tools).toBeTruthy();

  // Notifications get 202 and no body.
  expect((await rpc(request, { jsonrpc: '2.0', method: 'notifications/initialized' })).status).toBe(202);

  const list = await rpc(request, { jsonrpc: '2.0', id: 2, method: 'tools/list' });
  const names = list.json.result.tools.map((t) => t.name);
  expect(names).toEqual(['list_games', 'get_game', 'list_blog_posts', 'get_services', 'get_order_options', 'get_contact_info', 'list_pages']);
  for (const tool of list.json.result.tools) {
    expect(tool.inputSchema.type, tool.name).toBe('object');
    expect(tool.annotations.readOnlyHint, tool.name).toBe(true);
  }

  const games = await callTool(request, 'list_games');
  expect(games.isError).toBeFalsy();
  expect(games.structuredContent.games[0].slug).toBe('Ricomet');
  const zomb = games.structuredContent.games.find((g) => g.slug === 'ZombCube');
  expect(zomb.where_to_play.map((s) => s.url)).toContain('https://store.steampowered.com/app/3035180/ZombCube/');
  expect(JSON.parse(games.content[0].text)).toEqual(games.structuredContent);

  const imp = (await callTool(request, 'get_game', { game: 'imprecision' })).structuredContent;
  expect(imp.title).toBe('Imprecision');
  expect(imp.facts.Developer).toBe('Morgan Houston');
  expect(imp.press_kit.downloads[0].url).toBe('https://mms-gaming.com/Imprecision/press/Imprecision-Press-Kit.zip');
  // A game without a press kit still gets its details from the database.
  const hgwk = (await callTool(request, 'get_game', { game: 'HGWK' })).structuredContent;
  expect(hgwk.where_to_play[0].name).toBe('Play free in your browser');

  const missing = await callTool(request, 'get_game', { game: 'Nope' });
  expect(missing.isError).toBe(true);
  expect(missing.content[0].text).toContain('list_games');

  const posts = (await callTool(request, 'list_blog_posts', { limit: 3 })).structuredContent.posts;
  expect(posts.length).toBeGreaterThan(0);
  expect(posts.length).toBeLessThanOrEqual(3);
  expect(posts[0].url).toMatch(/^https:\/\//);

  const contact = (await callTool(request, 'get_contact_info')).structuredContent;
  expect(contact.email).toBe(EMAIL);
  expect(contact.social.X).toBe('https://x.com/MMs_Gaming_Co');

  const pages = (await callTool(request, 'list_pages')).structuredContent.pages;
  expect(pages.contact.url).toBe('https://mms-gaming.com/contactform.html');
});

test('MCP: errors, batches, GET and CORS preflight', async ({ request }) => {
  const unknown = await rpc(request, { jsonrpc: '2.0', id: 3, method: 'tools/call', params: { name: 'delete_everything' } });
  expect(unknown.json.error.code).toBe(-32602);
  expect((await rpc(request, { jsonrpc: '2.0', id: 4, method: 'nope' })).json.error.code).toBe(-32601);
  expect((await rpc(request, { id: 5 })).json.error.code).toBe(-32600);

  const bad = await request.post('/mcp', { data: Buffer.from('{not json'), headers: { 'Content-Type': 'application/json' } });
  expect(bad.status()).toBe(400);
  expect((await bad.json()).error.code).toBe(-32700);

  const batch = await rpc(request, [{ jsonrpc: '2.0', id: 'a', method: 'ping' }, { jsonrpc: '2.0', method: 'notifications/initialized' }]);
  expect(batch.json).toEqual([{ jsonrpc: '2.0', id: 'a', result: {} }]);

  const get = await request.get('/mcp');
  expect(get.status()).toBe(405);
  expect(get.headers()['allow']).toContain('POST');

  const pre = await request.fetch('/mcp', { method: 'OPTIONS' });
  expect(pre.status()).toBe(204);
  expect(pre.headers()['access-control-allow-headers']).toContain('Mcp-Protocol-Version');
});

test('the MCP server card describes the endpoint and its tools', async ({ request }) => {
  for (const path of ['/.well-known/mcp/server-card.json', '/.well-known/mcp.json']) {
    const res = await request.get(path);
    expect(res.status(), path).toBe(200);
    expect(res.headers()['content-type']).toContain('application/json');
    const card = await res.json();
    expect(card.serverInfo.name).toBe('mms-gaming');
    expect(card.transport).toEqual({ type: 'streamable-http', endpoint: 'https://mms-gaming.com/mcp' });
    expect(card.authentication.required).toBe(false);
    expect(card.tools.map((t) => t.name)).toContain('get_game');
    expect(card.contact.email).toBe(EMAIL);
  }
});

test('files that caches may keep never carry a session cookie', async ({ playwright, baseURL }) => {
  for (const p of ['/llms.txt', '/.well-known/mcp/server-card.json', '/.well-known/mcp.json']) {
    const fresh = await playwright.request.newContext({ baseURL }); // a new visitor each time
    const res = await fresh.get(p);
    expect(res.status(), p).toBe(200);
    expect(res.headers()['cache-control'], p).toContain('public');
    expect(res.headers()['set-cookie'], p).toBeUndefined();
    await fresh.dispose();
  }
});

test('home page prices and the prices agents see agree', async ({ request }) => {
  // The visible page only: the structured data in <head> lists the same services.
  const home = (await (await request.get('/index.php')).text()).split('</head>')[1];
  const { services } = (await callTool(request, 'get_services')).structuredContent;
  for (const group of ['Publishing & Hosting', 'Indie Game Marketing']) {
    for (const s of services[group]) {
      const name = s.name.replace(/&/g, '&amp;');
      expect(home, s.name).toContain(name);
      const price = s.price.split(' ')[0];
      // The price sits right after the name on the page.
      const at = home.indexOf(name);
      expect(home.slice(at, at + 600), `${s.name} ${price}`).toContain(price);
    }
  }
});

test('Organization data has machine-readable contact details', async ({ request }) => {
  const home = await (await request.get('/index.php')).text();
  const ld = JSON.parse(home.match(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/)[1]);
  const org = ld['@graph'].find((n) => n['@type'] === 'Organization');
  expect(org.email).toBe(EMAIL);
  expect(org.contactPoint[0]).toMatchObject({ '@type': 'ContactPoint', email: EMAIL, telephone: '+1-918-606-2038', url: 'https://mms-gaming.com/contactform.html' });
  expect(org.sameAs).toEqual(expect.arrayContaining(['https://x.com/MMs_Gaming_Co', 'https://www.tiktok.com/@mmsgamingco', 'https://discord.gg/BvEqRUh']));
});

test('the home page serves Markdown to agents that ask for it', async ({ request }) => {
  for (const url of ['/', '/index.php']) {
    const res = await request.get(url, { headers: { Accept: 'text/markdown, text/html;q=0.5' } });
    expect(res.status()).toBe(200);
    expect(res.headers()['content-type']).toBe('text/markdown; charset=utf-8');
    expect(res.headers()['vary']).toContain('Accept');
    expect(res.headers()['cache-control']).toContain('no-store');
    const body = await res.text();
    expect(body.startsWith("# MM's Gaming Community\n\n> ")).toBe(true);
    expect(body).toContain('## Our games');
    expect(body).not.toContain('<html');
  }
  // Browsers still get the page.
  const html = await request.get('/', { headers: { Accept: 'text/html,application/xhtml+xml,*/*;q=0.8' } });
  expect(html.headers()['content-type']).toContain('text/html');
  expect(await html.text()).toContain('<link rel="alternate" type="text/markdown" href="/llms.txt"');
});

test('the home page advertises llms.txt, the MCP card and the sitemap in a Link header', async ({ request }) => {
  const link = (await request.get('/')).headers()['link'];
  expect(link).toContain('<https://mms-gaming.com/llms.txt>; rel="alternate"; type="text/markdown"');
  expect(link).toContain('<https://mms-gaming.com/.well-known/mcp/server-card.json>; rel="service-desc"');
  expect(link).toContain('<https://mms-gaming.com/sitemap.xml>; rel="sitemap"');
});

test('llms.txt and the MCP contact tool give the phone number and mailing address', async ({ request }) => {
  const body = await (await request.get('/llms.txt')).text();
  expect(body).toContain('+1-918-606-2038');
  expect(body).toContain('Mailing address: 3171 S 129th E Ave, Ste A #5197, Tulsa, OK 74134, US.');
  const contact = (await callTool(request, 'get_contact_info')).structuredContent;
  expect(contact.phone).toBe('+1-918-606-2038');
  expect(contact.address).toContain('Tulsa, OK 74134');
});

test('sitemap.xml gives every page a last-updated date, and it holds steady', async ({ request }) => {
  const first = await (await request.get('/sitemap.xml')).text();
  const urls = first.match(/<url>.*?<\/url>/g) || [];
  expect(urls.length).toBeGreaterThan(30);
  for (const u of urls) {
    expect(u).toMatch(/<lastmod>\d{4}-\d{2}-\d{2}<\/lastmod>/);
  }
  expect(first).toContain('<loc>https://mms-gaming.com/Ricomet/</loc>');
  const second = await (await request.get('/sitemap.xml')).text();
  expect(second).toBe(first);
});

for (const where of ['window.toolManager', 'document.modelContext', 'navigator.modelContext']) test.describe(`browser tools (WebMCP) on ${where}`, () => {
  // A stand-in for the browser's WebMCP object that records the tools. The names changed over time:
  // navigator.modelContext until Chrome 151, document.modelContext since 150, window.toolManager in the draft standard.
  test.beforeEach(async ({ page }) => {
    await page.addInitScript((on) => {
      // @ts-ignore
      window.__tools = {};
      const [owner, name] = on.split('.');
      // @ts-ignore
      Object.defineProperty(window[owner], name, {
        // @ts-ignore
        value: { registerTool: async (tool) => {
          const about = name === 'toolManager' ? tool.naturalLanguageProperties : tool;
          if (!about || !about.description || !about.inputSchema || (name === 'toolManager' && !about.outputSchema)) throw new TypeError(tool.name);
          // @ts-ignore
          window.__tools[tool.name] = tool;
        } },
      });
    }, where);
  });

  test('every page registers the site tools; they answer from /mcp', async ({ page }) => {
    for (const path of ['/index.php', '/terms.html', '/Ricomet/']) {
      await page.goto(path);
      // @ts-ignore
      await page.waitForFunction(() => Object.keys(window.__tools).length > 0);
      // @ts-ignore
      const names = await page.evaluate(() => Object.keys(window.__tools));
      expect(names, path).toEqual(['list_games', 'get_game', 'list_blog_posts', 'get_services', 'get_contact_info', 'open_page', 'fill_contact_form']);
    }
    // @ts-ignore
    const result = await page.evaluate(() => window.__tools.get_game.execute({ game: 'ZombCube' }));
    expect(result.structuredContent.title).toBe('ZombCube');
  });

  test('fill_contact_form opens the contact page and fills it in, without sending', async ({ page }) => {
    await page.goto('/about.php');
    // @ts-ignore
    await page.waitForFunction(() => !!window.__tools.fill_contact_form);
    await Promise.all([
      page.waitForURL('**/contactform.html'),
      // @ts-ignore
      page.evaluate(() => window.__tools.fill_contact_form.execute({ name: 'Ada', email: 'ada@example.com', message: 'Publishing quote, please.' })),
    ]);
    await expect(page.locator('#Full_Name')).toHaveValue('Ada');
    await expect(page.locator('#Email_Address')).toHaveValue('ada@example.com');
    await expect(page.locator('#Your_Message')).toHaveValue('Publishing quote, please.');
    await expect(page.locator('#AntiSpam')).toHaveValue('');
    expect(page.url()).toContain('/contactform.html');
    // The form also describes itself for declarative WebMCP.
    await expect(page.locator('form[name="freecontactform"]')).toHaveAttribute('toolname', 'contact_us');
  });
});
