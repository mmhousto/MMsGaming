<?php
/*
 * Showcase: other developers' games with their own page on our site
 * (the showcase_games table, filled when a Showcase Game Page order is done).
 * The list is /Showcase/; each game's page is /Showcase/<slug>/, built from
 * Showcase/<slug>/press-kit.php with templates/game-landing.php.
 */

/** Today in US Central time (the studio's time zone), as Y-m-d. */
function showcase_today(): string
{
    return (new DateTime('now', new DateTimeZone('America/Chicago')))->format('Y-m-d');
}

/** Games that are live now (published, and live_from reached), in display order. */
function showcase_games_live(mysqli $link): array
{
    try {
        $res = db_query($link, 'SELECT * FROM showcase_games WHERE published = 1 AND (live_from IS NULL OR live_from <= ?) ORDER BY sort_order, title', [showcase_today()]);
    } catch (mysqli_sql_exception $e) {
        error_log('MMsGaming: showcase_games not available: ' . $e->getMessage());
        return [];
    }
    $games = [];
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        if (preg_match('/^[A-Za-z0-9_-]{1,50}$/', $row['slug'])) {
            $games[] = $row;
        }
    }
    return $games;
}

/** A showcase game's page address, e.g. /Showcase/Starfall-Courier/. */
function showcase_url(array $game): string
{
    return '/Showcase/' . rawurlencode($game['slug']) . '/';
}
