<?php
/*
 * The pages in sitemap.xml and when each last changed.
 *
 * Deploys rewrite every file, so file dates are useless. Instead each page
 * has a fingerprint of what it is built from (its files plus any database
 * rows it shows); when the fingerprint changes, its date in page_lastmod
 * becomes today. db/migrations/030_page_lastmod.sql seeded the dates from
 * the git history.
 */

/**
 * Every public page: path => ['priority' => ..., 'files' => [...], 'data' => string].
 * Account and utility pages are left out (they're marked noindex).
 */
function sitemap_entries(mysqli $link): array
{
    $root = dirname(__DIR__);
    $entries = [];
    $add = function (string $path, string $priority, array $files, string $data = '') use (&$entries, $root): void {
        $files = array_map(fn ($f) => $root . '/' . $f, $files);
        if (is_file($files[0])) {
            $entries[$path] = ['priority' => $priority, 'files' => array_values(array_filter($files, 'is_file')), 'data' => $data];
        }
    };

    $games = unity_games_published($link);
    $gamesData = json_encode($games);

    // Main pages
    $add('/', '1.0', ['index.php', 'templates/studio-services.php', 'templates/my-games-showcase.php', 'lib/agent.php'], $gamesData);
    $add('/Unity-Games.php', '0.9', ['Unity-Games.php', 'templates/my-games-showcase.php'], $gamesData);
    $freeGamesData = json_encode(free_games($link));
    foreach (['Free-Games.php', 'IO-Games.php', 'Multiplayer-Games.php', 'FPS-Games.php', 'Car-Games.php', 'Card-Games.php', 'Strategy-Games.php'] as $page) {
        $add('/' . $page, '0.7', [$page, 'templates/free-games-page.php'], $freeGamesData);
    }
    foreach (browser_games() as $bg) {
        $add($bg['url'], '0.6', ['Play/' . $bg['slug'] . '/info.php', 'game.php']);
    }
    foreach (['Store.php', 'Scoreboard.php', 'about.php'] as $page) {
        $add('/' . $page, '0.5', [$page]);
    }

    // Our games (from the unity_games table) come first after the main pages.
    $ours = [];
    foreach ($games as $game) {
        $slug = $game['slug'];
        $kit = is_file($root . '/' . $slug . '/press-kit.php');
        $files = $kit ? [$slug . '/index.php', $slug . '/press-kit.php', 'templates/game-landing.php'] : [$slug . '/index.php', 'game.php'];
        $add('/' . rawurlencode($slug) . '/', '0.9', $files, $kit ? '' : json_encode($game));
        $ours[$slug] = true;
    }

    // Showcase: the list, then each live game's page (other developers' games).
    $showcase = showcase_games_live($link);
    $add('/Showcase/', '0.8', ['Showcase/index.php', 'css/showcase.css'], json_encode($showcase));
    foreach ($showcase as $sg) {
        $dir = 'Showcase/' . $sg['slug'];
        $add(showcase_url($sg), '0.7', [$dir . '/index.php', $dir . '/press-kit.php', 'templates/game-landing.php']);
    }

    // Third-party game pages: every top-level folder with an index.php that isn't ours.
    foreach (glob($root . '/*/index.php') as $index) {
        $slug = basename(dirname($index));
        if (isset($ours[$slug]) || in_array($slug, ['blog', 'lib', 'templates', 'tests', 'db', 'docs', 'css', 'js', 'social', 'Showcase', 'Play', 'browser-games'], true)) {
            continue;
        }
        // Hidden games of ours have a row with published = 0 and a game.php page: leave them out.
        if (strpos((string) file_get_contents($index), 'game.php') !== false) {
            continue;
        }
        $add('/' . rawurlencode($slug) . '/', '0.6', [$slug . '/index.php']);
    }

    // Blog: the list, and each post with its row in the posts table.
    $posts = [];
    $res = db_query($link, 'SELECT title, summary, posted, href, content FROM posts ORDER BY posted DESC, aid DESC');
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        $posts[basename((string) parse_url((string) $row['href'], PHP_URL_PATH))][] = $row;
    }
    $add('/blog/', '0.7', ['blog/index.php', 'posts.inc.php'], json_encode(array_map(fn ($p) => [$p[0]['title'], $p[0]['posted'], $p[0]['summary']], $posts)));
    foreach (glob($root . '/blog/*.php') as $post) {
        $name = basename($post);
        if ($name !== 'index.php') {
            $add('/blog/' . rawurlencode($name), '0.6', ['blog/' . $name], json_encode($posts[$name] ?? []));
        }
    }

    // Contact and policy pages
    foreach (array_merge(['contactform.html', 'terms.html', 'privacyPolicy.html'], array_map('basename', glob($root . '/*PrivacyPolicy.html'))) as $page) {
        $add('/' . $page, '0.3', [$page]);
    }
    return $entries;
}

/** A page's fingerprint: its files' contents plus the data it shows. */
function sitemap_fingerprint(array $entry): string
{
    $ctx = hash_init('sha1');
    foreach ($entry['files'] as $file) {
        hash_update($ctx, (string) file_get_contents($file));
    }
    hash_update($ctx, $entry['data']);
    return hash_final($ctx);
}

/**
 * Last-changed date (YYYY-MM-DD) for each page, updating page_lastmod where
 * a page's fingerprint changed. Empty if the table isn't there yet.
 */
function sitemap_lastmods(mysqli $link, array $entries): array
{
    try {
        $stored = [];
        $res = db_query($link, 'SELECT path, hash, lastmod FROM page_lastmod');
        if ($res === false) {
            return [];
        }
        while ($res && ($row = mysqli_fetch_assoc($res))) {
            $stored[$row['path']] = $row;
        }
        $today = (new DateTime('now', new DateTimeZone('America/Chicago')))->format('Y-m-d');
        $dates = [];
        foreach ($entries as $path => $entry) {
            $hash = sitemap_fingerprint($entry);
            $row = $stored[$path] ?? null;
            if ($row === null) {
                db_query($link, 'INSERT INTO page_lastmod (path, hash, lastmod) VALUES (?, ?, ?)', [$path, $hash, $today]);
                $dates[$path] = $today;
            } elseif ($row['hash'] === null) {
                // Seeded from git: keep that date, remember today's content.
                db_query($link, 'UPDATE page_lastmod SET hash = ? WHERE path = ?', [$hash, $path]);
                $dates[$path] = $row['lastmod'];
            } elseif ($row['hash'] !== $hash) {
                db_query($link, 'UPDATE page_lastmod SET hash = ?, lastmod = ? WHERE path = ?', [$hash, $today, $path]);
                $dates[$path] = $today;
            } else {
                $dates[$path] = $row['lastmod'];
            }
        }
        return $dates;
    } catch (mysqli_sql_exception $e) {
        error_log('MMsGaming: page_lastmod not available: ' . $e->getMessage());
        return [];
    }
}
