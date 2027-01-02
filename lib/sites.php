<?php
/*
 * What sites.mms-gaming.com says about the two websites we sell, in one place:
 * the landing page (sites/index.php), its structured data, and the versions
 * for AI agents (sites/llms.php and the browser tools in sites/js/webmcp.js).
 * Prices and lead times come from DEV_SERVICES (lib/devportal.php).
 * Loaded by the pages in sites/, not by config.php.
 */

/** Pages of the main site linked in the footer: [label, address]. */
function sites_links(): array
{
    return [
        ['About', SITE_URL . '/about.php'],
        ['Contact', SITE_CONTACT_URL],
        ['Terms', SITE_URL . '/terms.html'],
        ['Privacy', SITE_URL . '/privacyPolicy.html'],
    ];
}

/** "$149" */
function sites_price(string $key): string
{
    return '$' . (float) DEV_SERVICES[$key]['price'];
}

/** Where an Order button goes: the developer portal's sign-up, then its order form. */
function sites_order_url(string $key): string
{
    return DEV_URL . '/register.php?service=' . $key;
}

function sites_title(): string
{
    return 'One-page websites for local businesses, from ' . sites_price(DEV_WEBSITE);
}

function sites_description(): string
{
    return 'We build a one-page website for your small business: what you do, your hours, photos and how to reach you. From ' . sites_price(DEV_WEBSITE) . ' once, with hosting included.';
}

/** The websites for sale, by their DEV_SERVICES key. */
function sites_websites(): array
{
    $about = [
        DEV_WEBSITE => 'What you do, your hours, photos and contact details, on one clear page.',
        DEV_WEBSITE_INTERACTIVE => 'Everything in the one-page website, plus an immersive 3D scene we build for you. People walk around in it and see your product up close.',
    ];
    $sites = [];
    foreach ($about as $key => $text) {
        $sites[$key] = ['name' => DEV_SERVICES[$key]['name'], 'price' => sites_price($key), 'description' => $text,
            'preview_from_days' => dev_lead_days($key), 'order_url' => sites_order_url($key)];
    }
    return $sites;
}

/** What both websites include: [headline, detail]. */
function sites_included(): array
{
    return [
        ['One page, designed for your business.', 'Your services, hours, location, photos and contact details.'],
        ['Works on phones.', 'Customers can tap to call, email or get directions.'],
        ['Two rounds of changes.', 'You see it first and tell us what to fix.'],
        ['Hosting and a secure (https) address.', 'No monthly charge.'],
        ['Your domain connected.', 'When you order, or whenever you get one.'],
    ];
}

function sites_not_included(): array
{
    return [
        'More than one page',
        'An online store or taking payments',
        'Customer logins or forms that store information',
        'The domain name itself, or email addresses on it',
    ];
}

/** How ordering works: [step, detail]. */
function sites_steps(): array
{
    return [
        ['Tell us about your business', 'Create an account and fill in one short form.'],
        ['Pay once', 'Through PayPal, with a debit or credit card if you like. We never see your card details.'],
        ['Check your preview', 'You pick the date, from ' . dev_lead_days(DEV_WEBSITE) . ' days after you order (' . dev_lead_days(DEV_WEBSITE_INTERACTIVE) . ' for an interactive website). Ask for changes until it’s right, up to two rounds.'],
        ['Go live', 'Once you approve it, your page is up. If you have a domain, we connect it.'],
    ];
}

/** Question => answer. */
function sites_faq(): array
{
    return [
        'What do I need to get started?' => 'Your business name, what you do, your hours, and the phone number or email you want on the page. A logo and photos help, but you can order without them.',
        'What is the 3D scene on the interactive website?' => 'One place people can walk around in, right in their browser, with nothing to install. It could be your shop, a showroom for your product, or a room from your game, with up to three things to try, like changing a color. We agree on the idea with you before we build it, and building it is included in the price.',
        'Do I need a domain name?' => 'No. Your page gets a free web address on GitHub (ending in github.io). If you have a domain, or buy one later, we connect it to your page. The domain is yours: you buy it in your own name and pay its yearly fee to the company you buy it from.',
        'Are there monthly fees?' => 'No. You pay once: ' . sites_price(DEV_WEBSITE) . ' for the one-page website or ' . sites_price(DEV_WEBSITE_INTERACTIVE) . ' for the interactive one. Hosting is on GitHub Pages, which has no monthly charge.',
        'Can I have more than one page, or an online store?' => 'Not right now. We only build one-page websites that tell people about your business. The interactive one is also a single page, with the 3D scene on it. Both can link to a store, booking page or menu you already have somewhere else.',
        'What if I want changes?' => 'You see the page before it’s finished and get two rounds of changes, included in the price.',
        'Is anything about my order public?' => 'Your finished page and its files are public, because the page is hosted from a public GitHub repository. Your account, payment and order details are not part of it.',
    ];
}

/** The page's structured data: the studio, this website and page, both services and the questions. */
function sites_json_ld(): string
{
    $org = ['@id' => SITE_URL . '/#org'];
    $home = SITES_URL . '/';
    $services = [];
    foreach (sites_websites() as $key => $w) {
        $services[] = ['@type' => 'Service', '@id' => $home . '#' . $key, 'name' => $w['name'], 'description' => $w['description'],
            'serviceType' => 'Website design', 'url' => $home . '#choose', 'provider' => $org,
            'offers' => ['@type' => 'Offer', 'price' => DEV_SERVICES[$key]['price'], 'priceCurrency' => DEV_CURRENCY, 'url' => $w['order_url']]];
    }
    $questions = [];
    foreach (sites_faq() as $q => $a) {
        $questions[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
    }
    return seo_json_ld(['@context' => 'https://schema.org', '@graph' => array_merge([
        seo_org_node(),
        ['@type' => 'WebSite', '@id' => $home . '#site', 'name' => 'Websites by MM’s Gaming', 'url' => $home, 'publisher' => $org],
        ['@type' => 'WebPage', '@id' => $home . '#page', 'url' => $home, 'name' => sites_title(), 'description' => sites_description(),
         'isPartOf' => ['@id' => $home . '#site'], 'about' => array_map(fn ($s) => ['@id' => $s['@id']], $services)],
    ], $services, [
        ['@type' => 'FAQPage', '@id' => $home . '#questions', 'url' => $home . '#questions', 'isPartOf' => ['@id' => $home . '#site'], 'mainEntity' => $questions],
    ])]);
}

/** What the browser tools (sites/js/webmcp.js) answer with. */
function sites_agent_data(): array
{
    return [
        'options' => [
            'websites' => array_map(fn ($key, $w) => ['id' => $key] + $w, array_keys(sites_websites()), array_values(sites_websites())),
            'included' => array_map(fn ($i) => $i[0] . ' ' . $i[1], sites_included()),
            'not_included' => sites_not_included(),
            'how_it_works' => array_map(fn ($s) => $s[0] . ': ' . $s[1], sites_steps()),
            'questions' => array_map(fn ($q, $a) => ['question' => $q, 'answer' => $a], array_keys(sites_faq()), array_values(sites_faq())),
        ],
        'contact' => agent_contact(),
    ];
}

/** The page as Markdown: /llms.txt, and the home page for agents that ask for Markdown. */
function sites_markdown(): string
{
    $out = "# Websites by MM’s Gaming\n\n> " . sites_description() . "\n\n";
    $out .= 'Sold and built by MM’s Gaming Community LLC, ' . SITE_ADDRESS['addressLocality'] . ', ' . SITE_ADDRESS['addressRegion'] . '. Contact: ' . SITE_EMAIL . ', ' . SITE_PHONE . ".\n\n";
    $out .= "## Websites and prices\n\n";
    foreach (sites_websites() as $w) {
        $out .= '- [' . $w['name'] . '](' . $w['order_url'] . '): ' . $w['price'] . ' once. ' . $w['description'] . ' Preview from ' . $w['preview_from_days'] . " days after ordering.\n";
    }
    $out .= "\n## Included with both\n\n";
    foreach (sites_included() as [$head, $detail]) {
        $out .= "- $head $detail\n";
    }
    $out .= "\n## Not included\n\n";
    foreach (sites_not_included() as $item) {
        $out .= "- $item\n";
    }
    $out .= "\n## How it works\n\n";
    foreach (sites_steps() as $i => [$head, $detail]) {
        $out .= ($i + 1) . ". $head: $detail\n";
    }
    $out .= "\n## Questions\n\n";
    foreach (sites_faq() as $q => $a) {
        $out .= "### $q\n\n$a\n\n";
    }
    $out .= "## Links\n\n";
    $out .= '- [Home page](' . SITES_URL . "/)\n";
    $out .= '- [Example of the 3D scene](' . SITES_URL . "/demo/): a made-up pottery shop, not a real business\n";
    foreach (sites_links() as [$label, $url]) {
        $out .= "- [$label]($url)\n";
    }
    $out .= '- [MM’s Gaming](' . SITE_URL . '/): the studio’s main site ([llms.txt](' . SITE_URL . "/llms.txt))\n";
    $out .= '- [MCP server card](' . SITES_URL . '/.well-known/mcp/server-card.json): the studio’s read-only MCP endpoint, ' . SITE_URL . "/mcp\n";
    return $out;
}

/** For files anyone may cache: config.php starts a session, and its cookie must not be cached with them. */
function sites_cacheable(): void
{
    header('Cache-Control: public, max-age=3600');
    header('X-Content-Type-Options: nosniff');
    header_register_callback(function (): void {
        header_remove('Set-Cookie');
        header_remove('Pragma');
        header_remove('Expires');
    });
}
