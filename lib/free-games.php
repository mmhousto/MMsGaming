<?php
/*
 * The Free Games page and its category pages (templates/free-games-page.php):
 * which games each page lists, newest first.
 *
 * Games come from two places:
 *   - the `games` table (the older third-party games)
 *   - browser_games(), games that live in their own folder, when that is installed
 */

/** Categories in menu order: key => page, short label, word looked for in a game's genre. */
const FREE_GAME_CATEGORIES = [
    'multiplayer' => ['page' => 'Multiplayer-Games.php', 'label' => 'Multiplayer', 'word' => 'Multiplayer'],
    'io' => ['page' => 'IO-Games.php', 'label' => 'IO', 'word' => 'IO'],
    'strategy' => ['page' => 'Strategy-Games.php', 'label' => 'Strategy', 'word' => 'Strategy'],
    'fps' => ['page' => 'FPS-Games.php', 'label' => 'FPS', 'word' => 'FPS'],
    'car' => ['page' => 'Car-Games.php', 'label' => 'Car Racing', 'word' => 'Car'],
    'card' => ['page' => 'Card-Games.php', 'label' => 'Card', 'word' => 'Card'],
];

/** A game counts as new for this many days after it was added. */
const FREE_GAME_NEW_DAYS = 14;

/**
 * The category keys in a genre text such as "IO Multiplayer".
 * Rows in the `games` table match anywhere in the text, as their lists always
 * have. $wholeWords is for newer games, so "Action" is not taken for "IO".
 */
function free_game_categories(string $genre, bool $wholeWords): array
{
    $found = [];
    foreach (FREE_GAME_CATEGORIES as $key => $category) {
        $word = $category['word'];
        $match = $wholeWords
            ? preg_match('/\b' . $word . '\b/i', $genre) === 1
            : stripos($genre, $word) !== false;
        if ($key === 'car' && stripos($genre, 'Card') !== false) {
            $match = false; // "Card" contains "Car"
        }
        if ($match) {
            $found[] = $key;
        }
    }
    return $found;
}

/** Was this YYYY-MM-DD date within the last FREE_GAME_NEW_DAYS days (US Central time)? */
function free_game_is_new(?string $added): bool
{
    $zone = new DateTimeZone('America/Chicago');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $added, $zone);
    if (!$date) {
        return false;
    }
    $today = new DateTimeImmutable('today', $zone);
    return $date <= $today && $date > $today->modify('-' . FREE_GAME_NEW_DAYS . ' days');
}

/** A site address for a game's folder or picture, or '' if it isn't a plain path on this site. */
function free_game_path(string $path): string
{
    $path = '/' . ltrim($path, '/');
    return preg_match('~^/[A-Za-z0-9._/-]+$~', $path) && strpos($path, '..') === false ? $path : '';
}

/**
 * Every free game, newest first. Each row: title, url, image, alt,
 * categories (keys of FREE_GAME_CATEGORIES) and new (true / false).
 */
function free_games(mysqli $link): array
{
    $games = [];
    if (function_exists('browser_games')) {
        foreach (browser_games() as $row) {
            $games[] = [
                'title' => (string) $row['title'],
                'url' => free_game_path(rtrim((string) $row['url'], '/') . '/'),
                'image' => free_game_path((string) $row['img']),
                'alt' => (string) ($row['imgDesc'] ?? ''),
                'categories' => free_game_categories((string) $row['genre'], true),
                'new' => free_game_is_new($row['added'] ?? null),
            ];
        }
    }
    $result = mysqli_query($link, 'SELECT title, img, imgDesc, genre FROM games ORDER BY gid DESC');
    while ($result && ($row = mysqli_fetch_assoc($result))) {
        $games[] = [
            'title' => (string) $row['title'],
            'url' => free_game_path($row['img'] . '/'),
            'image' => free_game_path($row['img'] . '.webp'),
            'alt' => (string) $row['imgDesc'],
            'categories' => free_game_categories((string) $row['genre'], false),
            'new' => false,
        ];
    }
    return array_values(array_filter($games, fn ($game) => $game['title'] !== '' && $game['url'] !== ''));
}
