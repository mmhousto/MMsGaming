// Every page on the site should load without a PHP error, both for a
// logged-out visitor and for a logged-in player.
const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');
const { registerUser, login } = require('../helpers/site');

const ROOT = path.join(__dirname, '..', '..');

// Files that are endpoints or includes, not pages people visit.
const NOT_PAGES = /^(config|addPoints|points|rank|total|gamer|Bar|donate|logout|freecontactform\w*)\.php$|^(buy|set|load)\w*\.php$|\.inc\.php$/;

function listPages() {
  const pages = fs.readdirSync(ROOT).filter((f) => f.endsWith('.php') && !NOT_PAGES.test(f));
  for (const dir of fs.readdirSync(ROOT, { withFileTypes: true })) {
    if (!dir.isDirectory() || ['lib', 'tests', 'db', 'templates', 'node_modules'].includes(dir.name) || dir.name.startsWith('.')) continue;
    const sub = path.join(ROOT, dir.name);
    for (const f of fs.readdirSync(sub)) {
      if (f.endsWith('.php')) pages.push(`${dir.name}/${f}`);
    }
  }
  return pages.sort();
}

// Any warning, notice or deprecation counts too (PHP 8 prints "Undefined array key" warnings into the page).
const PHP_ERROR = /(Fatal error|Parse error|Uncaught \w+|You have an error in your SQL syntax|<b>(Warning|Notice|Deprecated)<\/b>:)/;

// The footer prints the year in the studio's timezone, whatever timezone the page itself uses.
const FOOTER_YEAR = new Intl.DateTimeFormat('en-US', { timeZone: 'America/Chicago', year: 'numeric' }).format(new Date());

const pages = listPages();

test('finds the site pages', () => {
  expect(pages.length).toBeGreaterThan(50);
});

for (const who of ['guest', 'player']) {
  test.describe(`as ${who}`, () => {

    for (const page of pages) {
      test(`${page} loads`, async ({ request }) => {
        if (who === 'player') {
          const name = await registerUser(request);
          await login(request, name);
        }
        const res = await request.get(`/${page}`, { maxRedirects: 0 });
        // Pages that need something in the address correctly refuse without it:
        // verify-email.php needs a link (400), game.php needs a game (404).
        const okStatuses = { 'verify-email.php': [400], 'game.php': [404], 'mcp.php': [405] /* POST-only agent endpoint */, 'dev/paypal-ipn.php': [405] /* PayPal posts only */, 'dev/download.php': [404] /* needs a press kit link */ }[page] || [200, 301, 302];
        expect(okStatuses, `HTTP status for ${page}`).toContain(res.status());
        const body = await res.text();
        const match = body.match(PHP_ERROR);
        expect(match ? body.slice(Math.max(0, match.index - 100), match.index + 300) : null, `PHP error on ${page}`).toBeNull();

        // Analytics: GA4 only (the old Universal Analytics tag stopped working in 2023).
        expect(body, `old analytics tag on ${page}`).not.toContain('UA-162871090');
        if (body.includes('googletagmanager.com/gtag/js')) {
          expect(body, `GA4 tag on ${page}`).toContain('gtag/js?id=G-5F2BTG9Z5H');
          expect(body).toContain("gtag('config', 'G-5F2BTG9Z5H')");
        }

        // Pages with the site footer use the shared one (working links, current year).
        expect(body, `old footer on ${page}`).not.toContain('<footer id="gradient"');
        if (body.includes('<footer id="site-footer"')) {
          // The developer portal (dev/) links back to the main site with full addresses.
          const base = page.startsWith('dev/') ? 'https://mms-gaming.com' : '';
          expect(body, `footer contact link on ${page}`).toContain(`<a href="${base}/contactform.html">Contact Us!</a>`);
          if (body.includes('class="site-footer-links"')) expect(body, `footer Developer Portal link on ${page}`).toContain('<a href="https://dev.mms-gaming.com/">Developer Portal</a>');
          if (body.includes('class="site-footer-links"')) {
            expect(body, `footer address on ${page}`).toContain('3171 S 129th E Ave, Ste A #5197<br>');
            expect(body, `footer phone on ${page}`).toContain('<a href="tel:+1-918-606-2038">(918) 606-2038</a>');
          }
          expect(body, `footer year on ${page}`).toContain(`© 2019-${FOOTER_YEAR}`);
          for (const social of ['facebook.com/MMsGamingCo', 'x.com/MMs_Gaming_Co', 'tiktok.com/@mmsgamingco', 'discord.gg/BvEqRUh']) {
            expect(body, `footer ${social} link on ${page}`).toContain(social);
          }
        }
      });
    }
  });
}

test('ZombCube links to its own privacy policy', async ({ request }) => {
  const body = await (await request.get('/ZombCube/index.php')).text();
  expect(body).toContain('<a href="/ZombCube/PrivacyPolicy.html">Privacy Policy</a>');
});

// These three are plain HTML (no PHP), so their footer is kept in step by hand.
for (const htmlPage of ['terms.html', 'privacyPolicy.html', 'contactform.html']) {
  test(`${htmlPage} footer matches the shared footer`, async ({ page }) => {
    await page.route(/^https?:\/\/(?!127\.0\.0\.1)/, (route) => route.abort());
    await page.goto(`/${htmlPage}`);
    const footer = page.locator('footer#site-footer');
    await expect(footer).toContainText(`© 2019-${new Date().getFullYear()} MM's Gaming Community LLC`);
    for (const href of ['/sitemap.xml', '/terms.html', '/privacyPolicy.html', '/contactform.html',
      'https://x.com/MMs_Gaming_Co', 'https://www.tiktok.com/@mmsgamingco', 'https://discord.gg/BvEqRUh', 'https://dev.mms-gaming.com/']) {
      await expect(footer.locator(`a[href="${href}"]`)).toHaveCount(1);
    }
    const contact = footer.locator('#site-footer-contact');
    await expect(contact).toContainText('3171 S 129th E Ave, Ste A #5197');
    await expect(contact).toContainText('Tulsa, OK 74134');
    await expect(contact.locator('a[href="tel:+1-918-606-2038"]')).toHaveText('(918) 606-2038');
    // Same markup as the PHP footer, so it is styled the same way.
    await expect(page.locator('link[href="/css/site-footer.css"]')).toHaveCount(1);
  });
}

test.describe('shared header', () => {
  const MENU_LINKS = ['/Showcase/', '/Free-Games.php', '/Unity-Games.php', '/Scoreboard.php', '/blog/', '/about.php'];

  test('game pages: menu links work from the game folder, Bookmark button, no highlighted tab', async ({ request }) => {
    const body = await (await request.get('/8Ball/index.php')).text();
    for (const href of MENU_LINKS) expect(body).toContain(`<a class="tablink" href="${href}">`);
    expect(body).toContain('id="bookmark-this"');
    expect(body).not.toContain('background-color: white;">');
    expect(body).toContain('<a href="/index.php"><img src="/MMsGCoo.png"');
  });

  for (const [page, label, extra] of [
    ['Store.php', 'Store', `onclick="openPage(&#039;Store&#039;, this, &#039;white&#039;)"`],
    ['Scoreboard.php', 'Scoreboard', 'id="Scoreboard"'],
    ['about.php', 'About', 'id="About"'],
    ['blog/index.php', 'Blog', 'href="/blog/"'],
  ]) {
    test(`${page} highlights the ${label} tab and has the Share button`, async ({ request }) => {
      const body = await (await request.get(`/${page}`)).text();
      const tab = body.match(new RegExp(`<a class="tablink"[^>]*>${label}</a>`))[0];
      expect(tab).toContain('background-color: white;');
      expect(tab).toContain(extra);
      expect(body).toContain('class="fb-share-button"');
    });
  }

  test('sign-in buttons change when logged in', async ({ request }) => {
    let body = await (await request.get('/8Ball/index.php')).text();
    expect(body).toContain('href="/register.php"');
    expect(body).not.toContain('href="/logout.php"');

    const name = await registerUser(request);
    await login(request, name);
    body = await (await request.get('/8Ball/index.php')).text();
    expect(body).toContain('href="/logout.php"');
    expect(body).toContain(`<span id="Gamer"><a href="/profile.php">${name}</a></span>`);
  });
});

test('the plain-HTML pages use the GA4 tag too', async ({ request }) => {
  for (const page of ['contactform.html', 'thankyou.html', 'privacyPolicy.html', 'terms.html']) {
    const body = await (await request.get(`/${page}`)).text();
    expect(body, page).toContain('gtag/js?id=G-5F2BTG9Z5H');
    expect(body, page).not.toContain('UA-162871090');
  }
});
