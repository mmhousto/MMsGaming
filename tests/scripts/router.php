<?php
/*
 * Router for PHP's built-in web server in the tests: does what the
 * .htaccess rewrites do for the generated files (sitemap.xml, llms.txt,
 * the MCP endpoint and its server card). Everything else is served as usual.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$routes = [
    '/sitemap.xml' => ['sitemap.php', []],
    '/llms.txt' => ['llms.php', []],
    '/mcp' => ['mcp.php', []],
    '/mcp/' => ['mcp.php', []],
    '/.well-known/mcp/server-card.json' => ['mcp.php', ['card' => '1']],
    '/.well-known/mcp.json' => ['mcp.php', ['card' => '1']],
];
if (!isset($routes[$path])) {
    return false;
}
[$script, $query] = $routes[$path];
$_GET += $query;
$_SERVER['SCRIPT_NAME'] = '/' . $script;
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__, 2) . '/' . $script;
chdir(dirname(__DIR__, 2));
require dirname(__DIR__, 2) . '/' . $script;
