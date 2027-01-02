<?php
/*
 * sites.mms-gaming.com/.well-known/mcp/server-card.json (see .htaccess). This
 * subdomain has no MCP server of its own: the card is the main site's, and
 * describes the real, read-only endpoint at https://mms-gaming.com/mcp.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/sites.php';

sites_cacheable();
$_GET['card'] = '1';
require __DIR__ . '/../mcp.php';
