// Site email (lib/mailer.php): sent through a logged-in mailbox over SMTP,
// with a plain-text and an HTML part. Uses a fake SMTP server on this machine.
const { test, expect } = require('@playwright/test');
const net = require('net');
const path = require('path');
const { execFile } = require('child_process');
const { promisify } = require('util');
const { sentEmails } = require('../helpers/site');
const { mysql } = require('../helpers/db');

const run = promisify(execFile);
const FIXTURE = path.join(__dirname, '..', 'fixtures', 'smtp-send.php');
const PASS = 'mailbox-secret';

/** A tiny SMTP server that records what it's sent. */
function fakeSmtp() {
  const seen = { commands: [], data: '' };
  const server = net.createServer((sock) => {
    let buf = '';
    let mode = 'cmd';
    sock.write('220 fake ESMTP\r\n');
    sock.on('data', (chunk) => {
      buf += chunk.toString('utf8');
      for (;;) {
        if (mode === 'data') {
          const end = buf.indexOf('\r\n.\r\n');
          if (end < 0) return;
          seen.data = buf.slice(0, end);
          buf = buf.slice(end + 5);
          mode = 'cmd';
          sock.write('250 queued\r\n');
          continue;
        }
        const nl = buf.indexOf('\r\n');
        if (nl < 0) return;
        const line = buf.slice(0, nl);
        buf = buf.slice(nl + 2);
        seen.commands.push(line);
        const prev = seen.commands[seen.commands.length - 2] || '';
        if (/^EHLO/i.test(line)) sock.write('250-fake\r\n250 AUTH LOGIN\r\n');
        else if (line === 'AUTH LOGIN') sock.write('334 VXNlcm5hbWU6\r\n');
        else if (prev === 'AUTH LOGIN') sock.write('334 UGFzc3dvcmQ6\r\n');
        else if (seen.commands[seen.commands.length - 3] === 'AUTH LOGIN') {
          sock.write(Buffer.from(line, 'base64').toString() === PASS ? '235 ok\r\n' : '535 bad login\r\n');
        } else if (/^(MAIL FROM|RCPT TO)/.test(line)) sock.write('250 ok\r\n');
        else if (line === 'DATA') { mode = 'data'; sock.write('354 go\r\n'); }
        else if (line === 'QUIT') { sock.end('221 bye\r\n'); }
        else sock.write('502 ?\r\n');
      }
    });
  });
  return new Promise((resolve) => server.listen(0, '127.0.0.1', () => resolve({ server, seen, port: server.address().port })));
}

function decodePart(data, type) {
  const m = data.match(new RegExp(`Content-Type: ${type}; charset=utf-8\\r\\nContent-Transfer-Encoding: base64\\r\\n\\r\\n([A-Za-z0-9+/=\\r\\n]+)`));
  return m ? Buffer.from(m[1].replace(/\r\n/g, ''), 'base64').toString('utf8') : null;
}

test('email is sent through the mailbox over SMTP with text and HTML parts', async () => {
  const { server, seen, port } = await fakeSmtp();
  try {
    const html = '<p>Welcome!</p><p><a href="https://mms-gaming.com/verify-email.php?selector=ab&amp;validator=cd">Confirm my email address</a></p>\n.hidden dot line';
    const { stdout } = await run('php', [FIXTURE], { env: { ...process.env, SMTP_TEST_PORT: String(port), SMTP_TEST_PASS: PASS, SMTP_TEST_HTML: html } });
    expect(stdout).toBe('sent');

    expect(seen.commands).toContain('AUTH LOGIN');
    expect(seen.commands).toContain(Buffer.from('no-reply@mms-gaming.com').toString('base64'));
    expect(seen.commands).toContain('MAIL FROM:<no-reply@mms-gaming.com>');
    expect(seen.commands).toContain('RCPT TO:<player@example.com>');
    expect(seen.commands[seen.commands.length - 1]).toBe('QUIT');

    const headers = seen.data.split('\r\n\r\n')[0];
    expect(headers).toContain('To: player@example.com');
    expect(headers).toContain("Subject: Confirm your email for MM's Gaming Community");
    expect(headers).toMatch(/From: MM's Gaming Community <no-reply@mms-gaming\.com>/);
    expect(headers).toContain('Reply-To: fan@example.com');
    expect(headers).toMatch(/Message-ID: <[0-9a-f]{32}@mms-gaming\.com>/);
    expect(headers).toMatch(/Date: /);
    expect(headers).toContain('Content-Type: multipart/alternative');

    expect(decodePart(seen.data, 'text/html')).toContain(html);
    const text = decodePart(seen.data, 'text/plain');
    expect(text).toContain('Welcome!');
    expect(text).toContain('Confirm my email address (https://mms-gaming.com/verify-email.php?selector=ab&validator=cd)');
    expect(text).not.toContain('<p>');
  } finally {
    server.close();
  }
});

test('a wrong mailbox password is reported in the error log, never the password itself', async () => {
  const { server, port } = await fakeSmtp();
  try {
    const result = await run('php', ['-d', 'log_errors=1', '-d', 'error_log=', '-d', 'sendmail_path=/bin/false', FIXTURE], {
      env: { ...process.env, SMTP_TEST_PORT: String(port), SMTP_TEST_PASS: 'wrong-password', SMTP_TEST_HTML: '<p>Hi</p>' },
    });
    expect(result.stdout).toBe('not sent');
    expect(result.stderr).toContain('SMTP send failed, using mail() instead: login was refused: 535 bad login');
    expect(result.stderr).not.toContain('wrong-password');
  } finally {
    server.close();
  }
});

test.beforeEach(() => mysql("DELETE FROM rate_limits WHERE kind = 'contact'"));

test('the contact form emails the studio from the site, with replies going to the visitor', async ({ request }) => {
  const visitor = `visitor${Date.now()}@example.com`;
  const res = await request.post('/freecontactformprocess.php', {
    form: { Full_Name: 'Pat Player', Email_Address: visitor, Telephone_Number: '', Your_Message: 'Line one\n<b>not bold</b>', AntiSpam: '25' },
    maxRedirects: 0,
  });
  expect(res.status()).toBe(302);
  expect(res.headers().location).toBe('thankyou.html');
  const mail = sentEmails().filter((m) => m.reply_to === visitor).pop();
  expect(mail).toBeTruthy();
  expect(mail.to.toLowerCase()).toMatch(/@mms-gaming\.com$/);
  expect(mail.subject).toBe('Contact Form Submission');
  expect(mail.html).toContain('Pat Player');
  expect(mail.html).toContain('&lt;b&gt;not bold&lt;/b&gt;');
});
