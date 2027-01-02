<?php
/*
 * MCP agent endpoint (https://modelcontextprotocol.io), served at /mcp
 * (see .htaccess): read-only tools that let AI agents look up our games,
 * blog posts, services and contact details. Streamable HTTP transport,
 * stateless: each POST carries one JSON-RPC message (or a batch) and gets
 * a JSON reply. Nothing here changes data or needs an account.
 *
 * /.well-known/mcp/server-card.json (also /.well-known/mcp.json) is the
 * server card: mcp.php?card=1 builds it from the same tool list.
 * The browser tools in js/webmcp.js call this endpoint too.
 */
require_once __DIR__ . '/config.php';

const MCP_PROTOCOL_VERSIONS = ['2025-11-25', '2025-06-18', '2025-03-26', '2024-11-05'];
const MCP_SERVER_VERSION = '1.0.0';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept, Mcp-Protocol-Version, Mcp-Session-Id, Authorization');
header('X-Robots-Tag: noindex');

/** The tools, with JSON Schema for their arguments. */
function mcp_tools(): array
{
    $readOnly = ['readOnlyHint' => true, 'destructiveHint' => false, 'idempotentHint' => true, 'openWorldHint' => false];
    $none = ['type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false];
    return [
        ['name' => 'list_games', 'title' => 'List our games',
         'description' => "Lists the games made by MM's Gaming Community (Ricomet, ZombCube, Imprecision and more): a short summary, genre, platforms, and where to play or buy each one.",
         'inputSchema' => $none, 'annotations' => $readOnly + ['title' => 'List our games']],
        ['name' => 'get_game', 'title' => 'Game details',
         'description' => 'Full details for one of our games: description, features, fact sheet (release date, platforms, price, genre), controls, trailer, store links and press kit downloads.',
         'inputSchema' => ['type' => 'object', 'properties' => ['game' => ['type' => 'string', 'description' => 'The game\'s name or slug, e.g. "Ricomet", "ZombCube" or "Imprecision". list_games gives them all.']],
             'required' => ['game'], 'additionalProperties' => false],
         'annotations' => $readOnly + ['title' => 'Game details']],
        ['name' => 'list_blog_posts', 'title' => 'Blog posts',
         'description' => 'The newest posts from our indie gaming news blog (title, date, summary, link). Optionally only posts whose title or summary contains a search phrase.',
         'inputSchema' => ['type' => 'object', 'properties' => [
             'search' => ['type' => 'string', 'description' => 'Only posts that mention this phrase, e.g. "roguelite" or "Steam Next Fest".'],
             'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 50, 'default' => 10, 'description' => 'How many posts, newest first.']],
             'additionalProperties' => false],
         'annotations' => $readOnly + ['title' => 'Blog posts']],
        ['name' => 'get_services', 'title' => 'Studio services and prices',
         'description' => 'Services the studio offers game developers, with prices: free browser game hosting, publishing packages, indie game marketing (blog features, X posts) and Unity development.',
         'inputSchema' => $none, 'annotations' => $readOnly + ['title' => 'Studio services and prices']],
        ['name' => 'get_order_options', 'title' => 'What can be ordered online',
         'description' => 'Everything that can be ordered or quoted in the Developer Portal (dev.mms-gaming.com), websites included: price, what the order form asks for, how many days ahead to order, and the link that starts the order. The person signs in, fills in the order and pays there.',
         'inputSchema' => $none, 'annotations' => $readOnly + ['title' => 'What can be ordered online']],
        ['name' => 'get_contact_info', 'title' => 'Contact details',
         'description' => "How to reach MM's Gaming Community: email, contact form, Discord and social media.",
         'inputSchema' => $none, 'annotations' => $readOnly + ['title' => 'Contact details']],
        ['name' => 'list_pages', 'title' => 'Site sections',
         'description' => 'The main pages of mms-gaming.com (our games, free browser games, blog, about, contact, store, scoreboard) with their addresses.',
         'inputSchema' => $none, 'annotations' => $readOnly + ['title' => 'Site sections']],
    ];
}

/** Runs a tool. Returns [result data, error message or null]. */
function mcp_call(mysqli $link, string $name, array $args): array
{
    switch ($name) {
        case 'list_games':
            return [['games' => agent_games($link)], null];
        case 'get_game':
            $game = agent_game($link, trim((string) ($args['game'] ?? '')));
            return $game ? [$game, null] : [null, 'No game called "' . (string) ($args['game'] ?? '') . '". Use list_games to see our games.'];
        case 'list_blog_posts':
            $limit = (int) ($args['limit'] ?? 10);
            $search = mb_strtolower(trim((string) ($args['search'] ?? '')));
            $posts = agent_blog_posts($link, $search === '' ? $limit : 50);
            if ($search !== '') {
                $posts = array_values(array_filter($posts, fn ($p) => mb_strpos(mb_strtolower($p['title'] . ' ' . $p['summary']), $search) !== false));
                $posts = array_slice($posts, 0, max(1, min(50, $limit)));
            }
            return [['posts' => $posts, 'blog' => SITE_URL . '/blog/'], null];
        case 'get_services':
            return [['services' => agent_services(), 'details' => SITE_URL . '/#studio-pricing', 'contact' => agent_contact()], null];
        case 'get_order_options':
            return [['options' => dev_order_options(), 'portal' => DEV_URL . '/'], null];
        case 'get_contact_info':
            return [agent_contact(), null];
        case 'list_pages':
            return [['pages' => agent_pages()], null];
    }
    return [null, null];
}

function mcp_server_info(): array
{
    return ['name' => 'mms-gaming', 'title' => SITE_NAME, 'version' => MCP_SERVER_VERSION, 'websiteUrl' => SITE_URL . '/'];
}

/** Handles one JSON-RPC message. Returns the reply, or null for a notification. */
function mcp_handle(mysqli $link, $msg): ?array
{
    if (!is_array($msg) || ($msg['jsonrpc'] ?? null) !== '2.0' || !isset($msg['method']) || !is_string($msg['method'])) {
        return ['jsonrpc' => '2.0', 'id' => is_array($msg) ? ($msg['id'] ?? null) : null, 'error' => ['code' => -32600, 'message' => 'Invalid Request']];
    }
    if (!array_key_exists('id', $msg)) {
        return null; // notification, e.g. notifications/initialized
    }
    $id = $msg['id'];
    $params = is_array($msg['params'] ?? null) ? $msg['params'] : [];
    $ok = fn ($result) => ['jsonrpc' => '2.0', 'id' => $id, 'result' => $result];
    $err = fn (int $code, string $message) => ['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]];

    switch ($msg['method']) {
        case 'initialize':
            $asked = (string) ($params['protocolVersion'] ?? '');
            return $ok([
                'protocolVersion' => in_array($asked, MCP_PROTOCOL_VERSIONS, true) ? $asked : MCP_PROTOCOL_VERSIONS[0],
                'capabilities' => ['tools' => ['listChanged' => false]],
                'serverInfo' => mcp_server_info(),
                'instructions' => SITE_SUMMARY . ' All tools are read-only. To contact the studio, share the email or contact form from get_contact_info with the user.',
            ]);
        case 'ping':
            return $ok(new stdClass());
        case 'tools/list':
            return $ok(['tools' => mcp_tools()]);
        case 'tools/call':
            $name = (string) ($params['name'] ?? '');
            if (!in_array($name, array_column(mcp_tools(), 'name'), true)) {
                return $err(-32602, 'Unknown tool: ' . $name);
            }
            [$data, $problem] = mcp_call($link, $name, is_array($params['arguments'] ?? null) ? $params['arguments'] : []);
            if ($problem !== null) {
                return $ok(['content' => [['type' => 'text', 'text' => $problem]], 'isError' => true]);
            }
            return $ok([
                'content' => [['type' => 'text', 'text' => json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]],
                'structuredContent' => $data,
            ]);
        case 'resources/list':
            return $ok(['resources' => []]);
        case 'prompts/list':
            return $ok(['prompts' => []]);
    }
    return $err(-32601, 'Method not found: ' . $msg['method']);
}

function mcp_json($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if (in_array($method, ['GET', 'HEAD'], true) && isset($_GET['card'])) {
    header('Cache-Control: public, max-age=3600');
    header_remove('Set-Cookie'); // the same for everyone: no session cookie on a response caches may keep
    mcp_json([
        '$schema' => 'https://static.modelcontextprotocol.io/schemas/mcp-server-card/v1.json',
        'version' => '1.0',
        'protocolVersion' => MCP_PROTOCOL_VERSIONS[0],
        'serverInfo' => mcp_server_info(),
        'description' => SITE_SUMMARY,
        'iconUrl' => SITE_URL . '/android-chrome-512x512.png',
        'documentationUrl' => SITE_URL . '/llms.txt',
        'transport' => ['type' => 'streamable-http', 'endpoint' => SITE_URL . '/mcp'],
        'capabilities' => ['tools' => ['listChanged' => false]],
        'authentication' => ['required' => false],
        'contact' => ['email' => SITE_EMAIL, 'url' => SITE_CONTACT_URL],
        'tools' => mcp_tools(),
    ]);
    exit;
}

if ($method !== 'POST') {
    // No server-to-client stream: this server only answers POSTed messages.
    header('Allow: POST, OPTIONS');
    mcp_json(['error' => 'This is an MCP endpoint: POST JSON-RPC messages to it. Server card: ' . SITE_URL . '/.well-known/mcp/server-card.json'], 405);
    exit;
}

$body = json_decode((string) file_get_contents('php://input'), true);
if ($body === null) {
    mcp_json(['jsonrpc' => '2.0', 'id' => null, 'error' => ['code' => -32700, 'message' => 'Parse error']], 400);
    exit;
}

// A batch is a JSON array (keys 0, 1, 2, ...).
if (is_array($body) && $body !== [] && array_keys($body) === range(0, count($body) - 1)) {
    $replies = array_values(array_filter(array_map(fn ($m) => mcp_handle($link, $m), $body)));
    if ($replies === []) {
        http_response_code(202);
        exit;
    }
    mcp_json($replies);
    exit;
}

$reply = mcp_handle($link, $body);
if ($reply === null) {
    http_response_code(202);
    exit;
}
mcp_json($reply);
