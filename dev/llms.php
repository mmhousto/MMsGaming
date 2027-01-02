<?php
/*
 * dev.mms-gaming.com/llms.txt (see .htaccess): a Markdown summary of the
 * portal for AI systems, following https://llmstxt.org. Services and prices
 * come from DEV_SERVICES, so they match the page. dev/index.php also sends it
 * to agents that ask for Markdown ($llmsMarkdown).
 */
require_once __DIR__ . '/../config.php';

$out = "# MM's Gaming Developer Portal\n\n";
$out .= "> Where game developers order indie game marketing, publishing, Unity development and one-page websites from " . SITE_NAME . ", pay with PayPal and track every order.\n\n";
$out .= "How it works: create an account and confirm your email, send your game's details and a go-live date, pay with PayPal, then follow each step in the portal. Most orders take 24-72 hours. Publishing and development are quoted first, within 1-2 business days.\n\n";
$out .= "Ordering needs a person: accounts, orders and payments are private pages, and agents should hand over the order link instead of signing up or paying for someone.\n";

$groups = [];
foreach (dev_order_options() as $o) {
    $groups[$o['group']][] = $o;
}
foreach ($groups as $group => $options) {
    $out .= "\n## " . $group . "\n\n";
    foreach ($options as $o) {
        $out .= '- [' . $o['name'] . '](' . $o['order_url'] . '): ' . $o['price'] . '. ' . $o['description']
            . ($o['order_needs'] ? ' The order form asks for ' . implode(' and ', $o['order_needs']) . '.' : '')
            . ($o['order_days_ahead'] !== null ? ' Order at least ' . $o['order_days_ahead'] . ' days ahead.' : '') . "\n";
    }
}

$out .= "\n## Downloads\n\nFor buyers in the United States only, for now.\n\n";
foreach (DEV_PRODUCTS as $key => $p) {
    $out .= '- [' . $p['name'] . '](' . DEV_URL . '/downloads#' . $key . '): ' . dev_money($p['price']) . '. ' . $p['summary'] . "\n";
}
$out .= '- [Free build check](' . DEV_URL . "/build-check): checks an APK, AAB, IPA, web or desktop game build in the browser; nothing is uploaded.\n";

$out .= "\n## Contact\n\n";
$out .= '- Email: ' . SITE_EMAIL . "\n";
$out .= '- Phone: ' . SITE_PHONE . "\n";
$out .= '- [Contact form](' . SITE_CONTACT_URL . ")\n";
$out .= '- Mailing address: ' . site_address_line() . "\n";

$out .= "\n## More\n\n";
$out .= '- [Developer Portal](' . DEV_URL . "/): the page this file summarizes\n";
$out .= '- [' . SITE_NAME . '](' . SITE_URL . '/llms.txt' . "): the studio's games, blog and services\n";
$out .= '- [MCP server card](' . DEV_URL . "/.well-known/mcp/server-card.json): the studio's read-only MCP endpoint, " . SITE_URL . "/mcp\n";
$out .= '- [Terms & Conditions](' . SITE_URL . "/terms.html)\n";
$out .= '- [Privacy Policy](' . SITE_URL . "/privacyPolicy.html)\n";

if (!empty($llmsMarkdown)) {
    header('Content-Type: text/markdown; charset=utf-8');
    header('Vary: Accept');
    header('Content-Location: ' . DEV_URL . '/llms.txt');
    // Same address as the HTML page: a shared cache (Hostinger's CDN) must not keep it.
    header('Cache-Control: private, no-store');
} else {
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: public, max-age=3600');
    header_remove('Set-Cookie'); // the same for everyone: no session cookie on a response caches may keep
}
header('X-Content-Type-Options: nosniff');
echo $out;
