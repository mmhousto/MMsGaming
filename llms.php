<?php
/*
 * /llms.txt (see .htaccess): a Markdown summary of the site for AI systems,
 * following https://llmstxt.org. Built from the same data as the MCP agent
 * endpoint (lib/agent.php), so games, posts and prices stay current.
 */
require_once __DIR__ . '/config.php';

/** One Markdown list line: "- [title](url): note". */
function llms_link(string $title, string $url, string $note = ''): string
{
    $title = str_replace(['[', ']'], ['(', ')'], $title);
    $note = trim(preg_replace('/\s+/', ' ', $note));
    return '- [' . $title . '](' . $url . ')' . ($note !== '' ? ': ' . $note : '') . "\n";
}

$out = "# " . SITE_NAME . "\n\n";
$out .= '> ' . SITE_SUMMARY . "\n\n";
$out .= "Studio contact: " . SITE_EMAIL . ", " . SITE_PHONE . " or the contact form at " . SITE_CONTACT_URL . ". Community: " . SITE_DISCORD . ".\n";
$out .= "Mailing address: " . site_address_line() . ".\n";
$out .= "AI agents can query games, blog posts, services and contact details through the read-only MCP endpoint at " . SITE_URL . "/mcp"
    . " (server card: " . SITE_URL . "/.well-known/mcp/server-card.json).\n\n";

$out .= "## Our games\n\n";
foreach (agent_games($link) as $g) {
    $where = implode(', ', array_map(fn ($s) => $s['name'], $g['where_to_play']));
    $out .= llms_link($g['title'], $g['url'], $g['summary'] . ($where !== '' ? ' Where to play: ' . $where . '.' : ''));
}

$out .= "\n## Services for game developers\n\n";
foreach (agent_services() as $group => $items) {
    foreach ($items as $s) {
        $out .= '- ' . $group . ' / ' . $s['name'] . ' (' . $s['price'] . '): ' . $s['description'] . "\n";
    }
}
$out .= llms_link('Services and pricing on the home page', SITE_URL . '/#studio-pricing');

$out .= "\n## Blog: indie gaming news\n\n";
foreach (agent_blog_posts($link, 15) as $p) {
    $out .= llms_link($p['title'], $p['url'], $p['date'] . ($p['summary'] !== '' ? ' - ' . mb_strimwidth($p['summary'], 0, 220, '...') : ''));
}

$out .= "\n## Site sections\n\n";
foreach (agent_pages() as $page) {
    $out .= llms_link($page['title'], $page['url']);
}

$out .= "\n## Optional\n\n";
$out .= llms_link('Sitemap', SITE_URL . '/sitemap.xml', 'every public page, with last-updated dates');
$out .= llms_link('Terms & Conditions', SITE_URL . '/terms.html');
$out .= llms_link('Privacy Policy', SITE_URL . '/privacyPolicy.html');
foreach (SITE_SOCIAL as $name => $url) {
    $out .= llms_link($name, $url);
}

// The home page sends agents that ask for Markdown here (index.php sets $llmsMarkdown).
if (!empty($llmsMarkdown)) {
    header('Content-Type: text/markdown; charset=utf-8');
    header('Vary: Accept');
    header('Content-Location: ' . SITE_URL . '/llms.txt');
    // Same address as the HTML page: a shared cache (Hostinger's CDN) must not keep it.
    header('Cache-Control: private, no-store');
} else {
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: public, max-age=3600');
    header_remove('Set-Cookie'); // the same for everyone: no session cookie on a response caches may keep
}
echo $out;
