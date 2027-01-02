// @ts-check
// Ricomet's landing page and press kit (/Ricomet/, built by templates/game-landing.php).
const { test, expect } = require('@playwright/test');

const RELEASED = new Date().toLocaleDateString('en-CA', { timeZone: 'America/Chicago' }) >= '2027-01-11';

test('Ricomet page: title, store buttons, trailer, screenshots and press kit', async ({ request }) => {
  const res = await request.get('/Ricomet/');
  expect(res.status()).toBe(200);
  const body = await res.text();
  // Same check as pages.spec.js (older shared files still warn for guests, hidden on the live site).
  expect(body).not.toMatch(/(Fatal error|Parse error|Uncaught \w+|You have an error in your SQL syntax|Warning<\/b>:\s+mysqli)/);

  expect(body).toContain('<h1 id="gl-title">Ricomet</h1>');
  expect(body).toContain('<link rel="canonical" href="https://mms-gaming.com/Ricomet/">');
  expect(body).toContain('<meta property="og:image" content="https://mms-gaming.com/Ricomet/images/keyart-2400.jpg">');
  expect(body).toContain('"@type":"VideoGame"');

  // Store buttons sit above the trailer.
  const stores = body.indexOf('id="gl-stores"');
  expect(stores).toBeGreaterThan(-1);
  expect(stores).toBeLessThan(body.indexOf('id="trailer"'));
  if (RELEASED) {
    expect(body).toContain('href="https://apps.apple.com/app/id6839930359"');
    expect(body).not.toContain('testflight.apple.com');
  } else {
    expect(body).toContain('href="https://testflight.apple.com/join/Zy8x9raz"');
    expect(body).toContain('On the App Store January 11, 2027');
    expect(body).not.toContain('href="https://apps.apple.com/app/id6839930359"');
  }

  expect(body).toContain('src="https://www.youtube-nocookie.com/embed/ebt9Yq6dm8w?rel=0"');
  expect(body.match(/class="gl-shot"/g)).toHaveLength(8);
  for (const id of ['trailer', 'about', 'screenshots', 'press-kit']) {
    expect(body, id).toContain(`id="${id}"`);
    expect(body, `jump link ${id}`).toContain(`<a href="#${id}">`);
  }
  expect(body).toContain('<dt>Release date</dt>');
  expect(body).toContain('href="/OurGames/PrivacyPolicy.html"');
});

test('Ricomet images and press downloads are there', async ({ request }) => {
  const body = await (await request.get('/Ricomet/')).text();
  const urls = new Set([...body.matchAll(/(?:src|srcset|href)="(\/Ricomet\/[^" ]+)/g)].map((m) => m[1]));
  for (const u of [...body.matchAll(/data-gl-full="([^"]+)"/g)].map((m) => m[1])) {
    urls.add(u + '.jpg');
    urls.add(u + '.webp');
  }
  expect(urls.size).toBeGreaterThan(30);
  for (const url of urls) {
    expect((await request.head(url)).status(), url).toBe(200);
  }
  for (const file of ['Ricomet-Press-Kit.zip', 'Ricomet_AppIcon_1024.png', 'Ricomet_KeyArt_3840x1646.jpg']) {
    expect(body).toContain(`href="/Ricomet/press/${file}" download`);
  }
});

test('Ricomet comes first in "Play Our Games" and on the Our Games page', async ({ request }) => {
  for (const page of ['/index.php', '/Unity-Games.php']) {
    const body = await (await request.get(page)).text();
    const first = body.match(/class="showcase-card" href="([^"]+)"/);
    expect(first && first[1], page).toBe('/Ricomet/');
    expect(body, page).toContain('A one-finger neon arcade roguelite for iPhone and iPad.');
    expect(body, page).not.toContain('January 4');
  }
});

test('the shared games privacy policy covers Ricomet and Kaleidoscopic Illusions', async ({ request }) => {
  const res = await request.get('/OurGames/PrivacyPolicy.html');
  expect(res.status()).toBe(200);
  const body = await res.text();
  for (const id of ['ricomet', 'kaleidoscopic-illusions']) expect(body).toContain(`<tr id="${id}">`);
  // Kaleidoscopic Illusions: ads and purchases, but no sign-in, cloud save or Game Center.
  const ki = body.match(/<tr id="kaleidoscopic-illusions">([\s\S]*?)<\/tr>/)[1];
  expect(ki).toContain('Unity LevelPlay');
  expect(ki).toContain('In-app purchases');
  expect(ki).toContain('No sign-in, cloud save or Game Center');
  expect(body).toContain('"Yes, personalize my ads" or "No, don\'t personalize"');
  expect(body).toContain('Settings &gt; Ad privacy choices');
  // What Unity's purchase system and Unity Ads receive, for both games.
  const text = body.replace(/\s+/g, ' ');
  expect(text).toContain('In Ricomet and Kaleidoscopic Illusions, purchases go through Unity\'s purchase system (Unity In-App Purchasing), which receives your purchase history, a user or device ID, and usage and diagnostic data.');
  expect(text).toContain('In Ricomet and Kaleidoscopic Illusions, Unity Ads may also use your purchase history and performance data.');
});

test('the games privacy policy covers House Flippin\'', async ({ request }) => {
  const body = await (await request.get('/OurGames/PrivacyPolicy.html')).text();
  const text = body.replace(/\s+/g, ' ');
  const row = body.match(/<tr id="house-flippin">([\s\S]*?)<\/tr>/)[1].replace(/\s+/g, ' ');
  expect(row).toContain('iPhone, iPad, PC (Steam), Xbox');
  expect(row).toContain('No ads, no cloud save');
  expect(row).toContain('DLC (Steam, Xbox), achievements and leaderboards (Steamworks, Xbox, Game Center)');
  expect(body).toContain('<h3 id="house-flippin-data">House Flippin\'</h3>');
  for (const phrase of [
    'Nothing goes online until you open the Online Frenzy screen.',
    'On Steam it\'s your Steam name; otherwise it\'s a name Unity generates at random.',
    'Players can\'t send each other messages.',
    'purchase history, a user ID, a device ID, product interaction and diagnostic data',
    'On Steam they\'re bought as DLC through Steam, and on Xbox as DLC through the Microsoft Store.',
    'On Xbox, achievements and leaderboards go through the Xbox network',
    'House Flippin\' and ZombSquare have no ads and use no advertising identifier.',
    'isn\'t in the App Store Kids category',
  ]) expect(text, phrase).toContain(phrase);
  for (const href of ['https://unity.com/legal/privacy-policy', 'https://store.steampowered.com/privacy_agreement/', 'https://privacy.microsoft.com/privacystatement', 'https://www.apple.com/legal/privacy/']) {
    expect(body, href).toContain(`href="${href}"`);
  }
});

test('the games privacy policy covers ZombSquare', async ({ request }) => {
  const body = await (await request.get('/OurGames/PrivacyPolicy.html')).text();
  const text = body.replace(/\s+/g, ' ');
  const row = body.match(/<tr id="zombsquare">([\s\S]*?)<\/tr>/)[1].replace(/\s+/g, ' ');
  expect(row).toContain('Windows (itch.io); PC (Steam) and Xbox coming soon');
  expect(row).toContain('voice chat (Unity Gaming Services), cloud save, DLC packs (Steam, Xbox)');
  expect(body).toContain('<h3 id="zombsquare-data">ZombSquare</h3>');
  for (const phrase of [
    'your Steam name on Steam, your gamertag on Xbox, or an anonymous name if you play the itch.io version',
    'your voice is sent to the other players in your game. We don\'t record it.',
    'House Flippin\' and ZombSquare have no ads and use no advertising identifier.',
  ]) expect(text, phrase).toContain(phrase);
  expect(text).not.toContain('microphone audio');
  expect(body).toContain('href="https://itch.io/docs/legal/privacy-policy"');
});

test('the old Kaleidoscopic Illusions policy address goes to the games policy', async ({ request }) => {
  const fs = require('fs');
  const path = require('path');
  const root = path.join(__dirname, '..', '..');
  const htaccess = fs.readFileSync(path.join(root, '.htaccess'), 'utf8');
  expect(htaccess).toContain('RewriteRule ^KaleidoscopicIllusionsPrivacyPolicy\\.html$ /OurGames/PrivacyPolicy.html#kaleidoscopic-illusions [R=301,L,NE]');
  expect(fs.existsSync(path.join(root, 'KaleidoscopicIllusionsPrivacyPolicy.html'))).toBe(false);
  expect(await (await request.get('/sitemap.php')).text()).not.toContain('KaleidoscopicIllusionsPrivacyPolicy');
});
