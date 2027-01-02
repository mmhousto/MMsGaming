<?php
/*
 * dev.mms-gaming.com/sitemap.xml (see .htaccess): the portal's public pages.
 * That is only the home page; the rest are account, order and payment pages,
 * which are noindex. Dates work as on the main site (lib/sitemap.php), under
 * the full address so they can't be mixed up with the main site's pages.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/sitemap.php';

// Same answer for everyone: no session cookie on a response that caches may keep.
header_register_callback(fn () => header_remove('Set-Cookie'));

$entries = [
    DEV_URL . '/' => ['files' => [__DIR__ . '/index.php'], 'data' => json_encode(DEV_SERVICES)],
];
$lastmods = sitemap_lastmods($link, $entries);

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as $url => $entry) {
    echo '  <url><loc>' . htmlspecialchars($url, ENT_XML1) . '</loc>'
        . (isset($lastmods[$url]) ? '<lastmod>' . $lastmods[$url] . '</lastmod>' : '') . "</url>\n";
}
echo "</urlset>\n";
