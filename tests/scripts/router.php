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
    // dev/.htaccess
    '/dev/build-check' => ['dev/build-check.php', []],
    '/dev/downloads' => ['dev/products.php', []],
    '/dev/sitemap.xml' => ['dev/sitemap.php', []],
    '/dev/llms.txt' => ['dev/llms.php', []],
    '/dev/.well-known/mcp/server-card.json' => ['dev/server-card.php', []],
    '/dev/.well-known/mcp.json' => ['dev/server-card.php', []],
];
// sites/.htaccess
$routes += [
    '/sites/sitemap.xml' => ['sites/sitemap.php', []],
    '/sites/llms.txt' => ['sites/llms.php', []],
    '/sites/.well-known/mcp/server-card.json' => ['sites/server-card.php', []],
    '/sites/.well-known/mcp.json' => ['sites/server-card.php', []],
];
if (preg_match('#^/browser-games/[a-z0-9./_-]+$#i', $path) && is_file($file = dirname(__DIR__, 2) . $path)) {
    // The headers from browser-games/.htaccess, read from that file so the tests check the real ones.
    preg_match_all('/^Header always set (\S+) "(.*)"$/m', file_get_contents(dirname(__DIR__, 2) . '/browser-games/.htaccess'), $m, PREG_SET_ORDER);
    foreach ($m as [, $name, $value]) {
        header($name . ': ' . $value);
    }
    $types = ['html' => 'text/html; charset=utf-8', 'js' => 'text/javascript', 'css' => 'text/css', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'gif' => 'image/gif', 'mp3' => 'audio/mpeg', 'ogg' => 'audio/ogg', 'woff' => 'font/woff', 'ico' => 'image/x-icon'];
    header('Content-Type: ' . ($types[pathinfo($path, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($file);
    return true;
}
if (!isset($routes[$path])) {
    return false;
}
[$script, $query] = $routes[$path];
$_GET += $query;
$_SERVER['SCRIPT_NAME'] = '/' . $script;
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__, 2) . '/' . $script;
chdir(dirname(__DIR__, 2));
require dirname(__DIR__, 2) . '/' . $script;
