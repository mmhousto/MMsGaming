<?php
/*
 * sites.mms-gaming.com/sitemap.xml (see .htaccess). One page: the example in
 * demo/ is a made-up shop, marked noindex, so it isn't listed. The date is the
 * day the page last changed (lib/sitemap.php).
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/sitemap.php';
require_once __DIR__ . '/../lib/sites.php';

$lastmod = sitemap_lastmods($link, [SITES_URL . '/' => [
    'files' => [__DIR__ . '/index.php', __DIR__ . '/../lib/sites.php'],
    'data' => sites_markdown(),
]])[SITES_URL . '/'] ?? null;

sites_cacheable();
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
echo '  <url><loc>' . SITES_URL . '/</loc>' . ($lastmod ? '<lastmod>' . $lastmod . '</lastmod>' : '') . "</url>\n";
echo "</urlset>\n";
