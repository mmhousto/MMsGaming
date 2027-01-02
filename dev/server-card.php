<?php
/*
 * dev.mms-gaming.com/.well-known/mcp/server-card.json (see .htaccess). The
 * portal has no MCP server of its own: this is the card of the studio's
 * read-only one, https://mms-gaming.com/mcp, whose get_order_options tool
 * covers what can be ordered here.
 */
if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}
require_once __DIR__ . '/../config.php'; // first: it sets a header callback of its own
// Same answer for everyone: no session cookie on a response that caches may keep.
header_register_callback(fn () => header_remove('Set-Cookie'));
$_GET['card'] = '1';
require __DIR__ . '/../mcp.php';
