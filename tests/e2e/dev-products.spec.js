// @ts-check
// Downloads for sale in the developer portal (dev/products.php) and the free
// build check (dev/build-check.php).
const { test, expect } = require('@playwright/test');
const { execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');
const { postForm, sentEmails } = require('../helpers/site');
const { scalar, mysql, q } = require('../helpers/db');

const DIR = '/tmp/mmsg-test-products'; // DEV_PRODUCT_DIR in scripts/start-server.sh
const ZIP = Buffer.from('PK\x03\x04 test product');
const PASSWORD = 'DevPortal-Pass42';
let n = 0;

test.beforeEach(() => {
  mysql("DELETE FROM rate_limits WHERE kind LIKE 'dev\\_%'");
  fs.rmSync(DIR, { recursive: true, force: true });
  fs.mkdirSync(DIR);
  fs.writeFileSync(path.join(DIR, 'Game-Build-Preflight.zip'), ZIP);
});
test.afterAll(() => fs.rmSync(DIR, { recursive: true, force: true }));

async function customer(request) {
  const email = `buyer${Date.now().toString(36)}${++n}@example.com`;
  await postForm(request, '/dev/register.php', { form: { name: 'Bo Buyer', email, password: PASSWORD, confirm_password: PASSWORD, terms: '1', service: 'build-preflight' } });
  mysql(`UPDATE dev_accounts SET email_verified_at = NOW() WHERE email = ${q(email)}`);
  const res = await postForm(request, '/dev/login.php', { form: { email, password: PASSWORD, next: 'products.php' }, maxRedirects: 0 });
  expect(res.headers()['location']).toBe('products.php');
  return email;
}
async function buy(request, key = 'build-preflight') {
  const res = await postForm(request, '/dev/products.php', { form: { buy: key, us: '1' }, maxRedirects: 0 });
  expect(res.status()).toBe(302);
  return (res.headers()['location'].match(/MMSG-[A-Z0-9]{6}/) || [null])[0];
}
const col = (ref, c) => scalar(`SELECT ${c} FROM dev_orders WHERE ref = ${q(ref)}`);
const token = (id) => execFileSync('php', ['-r', `define('DB_PASSWORD', getenv('DB_PASS') ?: 'testpw'); require '${path.join(__dirname, '../../lib/devportal.php')}'; echo dev_order_token(${id});`], { encoding: 'utf8' });
const notify = async (request, fields) => (await (await request.post('/dev/paypal-ipn.php', { form: { payment_status: 'Completed', mc_gross: '19.00', mc_currency: 'USD', receiver_email: 'seller@example.com', payer_email: 'p@example.com', ...fields } })).text()).trim();

test('a download is delivered by itself once PayPal confirms, and only to its buyer', async ({ request, playwright, baseURL }) => {
  const email = await customer(request);
  await postForm(request, '/dev/products.php', { form: { buy: 'build-preflight' } });
  expect(await (await request.get('/dev/dashboard.php')).text(), 'only for buyers in the United States').not.toContain('MMSG-');
  const ref = await buy(request);
  expect(col(ref, 'amount')).toBe('19.00');
  expect(await buy(request), 'clicking Buy again uses the same unpaid order').toBe(ref);
  expect(await (await request.get('/dev/dashboard.php')).text()).toContain(ref);

  const file = `/dev/product-download.php?ref=${ref}`;
  expect((await request.get(file)).status()).toBe(404);
  expect(await (await request.get(`/dev/order.php?ref=${ref}`)).text()).not.toContain('product-download.php');
  const custom = token(col(ref, 'id'));
  expect(await notify(request, { custom, txn_id: `A${ref}`, mc_gross: '1.00' })).toBe('wrong-amount');
  expect(await notify(request, { custom, txn_id: `B${ref}`, test_forged: '1' })).toBe('invalid');
  expect((await request.get(file)).status()).toBe(404);

  expect(await notify(request, { custom, txn_id: `C${ref}` })).toBe('paid');
  expect(col(ref, 'status')).toBe('completed');
  const page = await (await request.get(`/dev/order.php?ref=${ref}`)).text();
  expect(page).toContain(`product-download.php?ref=${ref}`);
  expect(page).not.toContain('<h2>Progress</h2>');
  const got = await request.get(file);
  expect(got.headers()['content-disposition']).toContain('Game-Build-Preflight.zip');
  expect(Buffer.compare(await got.body(), ZIP)).toBe(0);

  const mail = (to) => sentEmails().filter((m) => m.to === to).pop();
  expect(mail(email).subject).toBe(`Your download: Game Build Preflight (${ref})`);
  expect(mail('studio-admin@example.com').subject).toContain('Sold: Game Build Preflight');
  expect(mail('studio-admin@example.com').html).not.toContain('Prompt to start the work');

  // Nobody else gets it, signed in or not.
  const other = await playwright.request.newContext({ baseURL });
  expect((await other.get(file, { maxRedirects: 0 })).headers()['location']).toContain('login.php');
  await customer(other);
  expect((await other.get(file)).status()).toBe(404);
  await other.dispose();

  // A refund ends it.
  expect(await notify(request, { payment_status: 'Refunded', txn_id: `D${ref}`, parent_txn_id: `C${ref}`, mc_gross: '-19.00' })).toBe('refunded');
  expect((await request.get(file)).status()).toBe(404);
});

test('the portal’s home page shows the tools, and tools.mms-gaming.com leads to them', async ({ page }) => {
  await page.goto('/dev/');
  for (const [name, href] of [['Check a build', 'build-check'], ['See Game Build Preflight', 'downloads#build-preflight'], ['See Unity C# Quiz Bank', 'downloads#unity-csharp-quiz-bank']]) {
    await expect(page.getByRole('link', { name, exact: true })).toHaveAttribute('href', href);
  }
  const rules = fs.readFileSync(path.join(__dirname, '../../tools/.htaccess'), 'utf8').match(/https:\/\/\S+/g);
  expect(rules).toEqual(['https://dev.mms-gaming.com/build-check', 'https://dev.mms-gaming.com/downloads']);
  for (const u of rules) expect((await page.goto(u.replace('https://dev.mms-gaming.com', '/dev'))).status()).toBe(200);
});

test('a product whose file is not on the server can’t be bought', async ({ request }) => {
  await customer(request);
  const html = await (await request.get('/dev/downloads')).text();
  expect(html).toContain('Coming soon');
  expect(html).toContain('value="build-preflight"');
  expect(html).not.toContain('value="unity-csharp-quiz-bank"');
  expect(await buy(request, 'unity-csharp-quiz-bank')).toBeNull();
  expect(await buy(request, 'spotlight')).toBeNull();
  // Downloads can't be ordered through the service form either.
  expect((await request.get('/dev/order-new.php?service=build-preflight', { maxRedirects: 0 })).headers()['location']).toBe('products.php');
});

test('the build check works in the browser and sends nothing', async ({ page }) => {
  const errors = [];
  page.on('pageerror', (e) => errors.push(e.message));
  page.on('console', (m) => { if (m.type() === 'error' && /build-check|Security Policy/.test(m.text() + m.location().url)) errors.push(m.text()); });
  await page.goto('/dev/build-check');
  const sent = [];
  // The page's own pictures may still be loading; they carry nothing from the build.
  const picture = (r) => r.method() === 'GET' && /^\/Icons\/[\w.-]+$/.test(new URL(r.url()).pathname) && !new URL(r.url()).search;
  page.on('request', (r) => { if (!r.url().startsWith('blob:') && !picture(r)) sent.push(r.url()); });
  const dir = fs.mkdtempSync('/tmp/bc-');
  fs.mkdirSync(path.join(dir, 'MyGame'));
  fs.writeFileSync(path.join(dir, 'MyGame', 'MyGame.pdb'), 'x');
  fs.writeFileSync(path.join(dir, 'MyGame', 'config.json'), JSON.stringify({ key: 'sk_' + 'live_' + 'a1B2c3D4e5F6g7H8i9J0k1L2', html: '<img src=x onerror=alert(1)>' }));
  await page.setInputFiles('#bc-folder', path.join(dir, 'MyGame'));
  await expect(page.locator('#bc-status')).toHaveText('Checked MyGame.');
  await expect(page.locator('#bc-result')).toContainText('1 thing to fix before you publish');
  await expect(page.locator('#bc-result')).toContainText('Stripe secret key found');
  await expect(page.locator('#bc-result')).not.toContainText('a1B2c3D4e5F6');
  fs.writeFileSync(path.join(dir, 'x.apk'), 'not an apk, not at all....');
  await page.setInputFiles('#bc-file', path.join(dir, 'x.apk'));
  await expect(page.locator('#bc-status')).toContainText('not a complete ZIP');
  expect(sent).toEqual([]);
  expect(await page.evaluate(() => fetch('/robots.txt').then(() => 'sent', () => 'blocked'))).toBe('blocked');
  expect(errors.filter((e) => !/robots\.txt/.test(e))).toEqual([]);
});
