<?php
/*
 * sitemap.xml, generated from the site itself (.htaccess serves it at
 * /sitemap.xml): the main pages, every published game in unity_games, the
 * third-party game pages, blog posts and policy pages, each with the date
 * it last changed. The list and the dates come from lib/sitemap.php.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/sitemap.php';

$entries = sitemap_entries($link);
$lastmods = sitemap_lastmods($link, $entries);

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as $path => $entry) {
    echo '  <url><loc>' . htmlspecialchars(SITE_URL . $path, ENT_XML1) . '</loc>'
        . (isset($lastmods[$path]) ? '<lastmod>' . $lastmods[$path] . '</lastmod>' : '')
        . '<priority>' . $entry['priority'] . "</priority></url>\n";
}
echo "</urlset>\n";
