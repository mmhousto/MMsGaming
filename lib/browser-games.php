<?php
/*
 * Free browser games the site hosts itself (open-source games by other people).
 * No database rows: a game is two folders, so adding one is a normal pull request.
 *
 *   Play/<slug>/info.php       title, genre, date added, credits, text
 *   Play/<slug>/index.php      the page (three lines, the same for every game)
 *   Play/<slug>/cover.webp     600x400 picture for the lists
 *   browser-games/<slug>/      the game's own files, opened in a sandboxed frame
 *
 * How to add one: docs/adding-a-browser-game.md. The older third-party games
 * stay in the `games` table.
 */

// allow-same-origin must never be added: without it a game cannot read the
// player's session, cookies or anything else belonging to the site.
const BROWSER_GAME_SANDBOX = 'allow-scripts allow-pointer-lock';

/** One game by its slug, in the shape game.php and the lists use, or null. */
function browser_game(string $slug): ?array
{
    if (!preg_match('/^[a-z0-9-]{1,50}$/', $slug)) {
        return null;
    }
    $root = dirname(__DIR__);
    $file = $root . '/Play/' . $slug . '/info.php';
    if (!is_file($file) || !is_file($root . '/browser-games/' . $slug . '/index.html')) {
        return null;
    }
    $info = require $file;
    $url = '/Play/' . $slug . '/';
    return $info + [
        'slug' => $slug,
        'url' => $url,
        'img' => $url . 'cover.webp',
        'thumbnail' => $url . 'cover.webp',
        'play_type' => 'sandbox',
        'width' => 960,
        'height' => 600,
        'tips' => '',
        'build_path' => '', 'build_name' => '', 'build_ext' => '', 'template_path' => '', // Unity only
        'privacy_url' => '',
        'credits' => $info['title'] . ' was made by ' . $info['developer'] . ' and is shared under the ' . $info['license'] . '.'
            . (empty($info['changes']) ? '' : ' ' . $info['changes'])
            . "\n\nSource: " . $info['source'],
    ];
}

/**
 * All the games, newest first; with $genre, only those with that word in
 * their genre (the same words as games.genre: IO, FPS, Car, Card, Strategy,
 * Multiplayer). Rows have title, url, img, imgDesc, genre and added.
 */
function browser_games(?string $genre = null): array
{
    $games = [];
    foreach (glob(dirname(__DIR__) . '/Play/*/info.php') as $file) {
        $game = browser_game(basename(dirname($file)));
        if ($game && ($genre === null || in_array($genre, explode(' ', $game['genre']), true))) {
            $games[] = $game;
        }
    }
    usort($games, fn ($a, $b) => [$b['added'], $a['title']] <=> [$a['added'], $b['title']]);
    return $games;
}

/** The games as list items, in the same markup as the lists in games.inc.php. */
function browser_games_list(?string $genre = null): string
{
    $html = '';
    foreach (browser_games($genre) as $g) {
        $html .= "<li>
        <a href='" . e($g['url']) . "'><img src='" . e($g['img']) . "' style='max-width:100%;height:200px;' loading='lazy' alt='" . e($g['imgDesc']) . "' title='Play " . e($g['title']) . "'><br>
        <font size='+3'>" . e($g['title']) . "</font>
        </a>
        </li>
        <br/>";
    }
    return $html;
}
