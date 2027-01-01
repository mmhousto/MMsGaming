<?php
/*
 * Facts about the site for AI agents and AI search, in one place:
 * /llms.txt (llms.php), the MCP agent endpoint (/mcp, mcp.php) and its
 * server card, and the browser tools (js/webmcp.js, which calls /mcp).
 *
 * Studio prices also feed the home page (templates/studio-services.php);
 * tests/e2e/agents.spec.js checks that the two agree.
 *
 * The live server runs PHP 8.3.
 */

const SITE_EMAIL = 'morgan.houston@mms-gaming.com';
const SITE_CONTACT_URL = SITE_URL . '/contactform.html';
const SITE_DISCORD = 'https://discord.gg/BvEqRUh';
const SITE_PHONE = '+1-918-606-2038';
const SITE_ADDRESS = [
    'streetAddress' => '3171 S 129th E Ave, Ste A #5197',
    'addressLocality' => 'Tulsa',
    'addressRegion' => 'OK',
    'postalCode' => '74134',
    'addressCountry' => 'US',
];
const SITE_SOCIAL = [
    'X' => 'https://x.com/MMs_Gaming_Co',
    'TikTok' => 'https://www.tiktok.com/@mmsgamingco',
    'Facebook' => 'https://www.facebook.com/MMsGamingCo/',
    'Discord' => SITE_DISCORD,
];
const SITE_SUMMARY = "MM's Gaming Community (MM's Gaming Community LLC) is an independent game studio that develops, publishes and markets indie games, mostly made in Unity. The site has the studio's own games (Ricomet, ZombCube, Imprecision and more), free browser games, an indie gaming news blog, and publishing, marketing and Unity development services for other developers.";

/** "More marketing services" on the home page: name, description, price. */
const STUDIO_MARKETING_MORE = [
    ['Single Shot', 'One custom X post about your game.', '$3'],
    ['Thread Builder', 'A 5–8 post X thread on your game’s features or dev story.', '$15'],
    ['Showcase Game Page', 'Your game’s own page on mms-gaming.com: trailer, screenshots, key facts and links to every store where it can be played or bought.', '$15'],
    ['Trailer / GIF Cut', 'Short clips or GIFs cut from your footage, ready to post.', '$25'],
    ['Launch Day Blitz', '3–5 posts on launch day plus a short thread.', '$25'],
    ['Wishlist Push', 'Posts timed to your Steam page going live, a demo or Next Fest.', '$30'],
    ['Store Page Polish', 'We rewrite your Steam or itch.io description and tags.', '$35'],
    ['Press Kit Lite', 'A one-page press kit: description, screenshots, key facts and links.', '$40'],
    ['30-Day Signal Boost', 'A daily X post for a whole month.', '$75'],
];

/** Every service the studio offers, grouped, with prices as shown on the home page. */
function agent_services(): array
{
    $marketing = [
        ['name' => 'Spotlight Combo', 'price' => '$5', 'description' => 'A blog post about your game and an X post linking to it.'],
        ['name' => '7-Day Signal Boost', 'price' => '$20', 'description' => 'A custom X post about your game every day for a week.'],
    ];
    foreach (STUDIO_MARKETING_MORE as [$name, $desc, $price]) {
        $marketing[] = ['name' => $name, 'price' => $price, 'description' => $desc];
    }
    return [
        'Publishing & Hosting' => [
            ['name' => 'Browser Game Hosting', 'price' => 'FREE', 'description' => 'Your WebGL, HTML5, .io or Unity game hosted on mms-gaming.com with its own page; players earn points while they play.'],
            ['name' => 'Publishing Package', 'price' => '$20 / platform', 'description' => 'Store page creation, compliance checks and a social media post for your launch, on any platform (Steam, Apple, Google Play, Microsoft, itch.io and more).'],
            ['name' => 'Premium Publishing', 'price' => 'Contact us for pricing', 'description' => 'The Publishing Package on every platform you choose, plus weekly social media posts until launch.'],
        ],
        'Indie Game Marketing' => $marketing,
        'Unity Game Development' => [
            ['name' => 'Unity development', 'price' => 'Quoted per project', 'description' => 'Platform integration (iOS Game Center, Google Play Games Services, Steam SDK, cross-platform), multiplayer (Photon PUN, Netcode for GameObjects), game design and UX consultation, code review and performance optimization, QA testing.'],
        ],
    ];
}

/** The phone number as people write it: "(918) 606-2038". */
function site_phone_display(): string
{
    return preg_replace('/^\+1-(\d{3})-(\d{3})-(\d{4})$/', '($1) $2-$3', SITE_PHONE);
}

/** The mailing address on one line, e.g. "3171 S 129th E Ave, Ste A #5197, Tulsa, OK 74134, US". */
function site_address_line(): string
{
    $a = SITE_ADDRESS;
    return $a['streetAddress'] . ', ' . $a['addressLocality'] . ', ' . $a['addressRegion'] . ' ' . $a['postalCode'] . ', ' . $a['addressCountry'];
}

function agent_contact(): array
{
    return [
        'organization' => "MM's Gaming Community LLC",
        'email' => SITE_EMAIL,
        'phone' => SITE_PHONE,
        'address' => site_address_line(),
        'contact_form' => SITE_CONTACT_URL,
        'discord' => SITE_DISCORD,
        'social' => SITE_SOCIAL,
        'note' => 'For quotes, publishing, marketing, press and review keys, use the contact form or email. Replies usually come within a few days.',
    ];
}

/** A game's landing-page content (press-kit.php), or null for games without one. */
function agent_press_kit(string $slug): ?array
{
    if (!preg_match('/^[A-Za-z0-9_-]{1,50}$/', $slug)) {
        return null;
    }
    $file = dirname(__DIR__) . '/' . $slug . '/press-kit.php';
    return is_file($file) ? require $file : null;
}

/** Store links for a game: from its press kit when it has one, else its unity_games row. */
function agent_game_stores(array $row, ?array $kit): array
{
    $stores = [];
    if ($kit) {
        $today = (new DateTime('now', new DateTimeZone('America/Chicago')))->format('Y-m-d');
        foreach ($kit['stores'] as $s) {
            // Skip Discord, stores that aren't open yet (no url, or a 'from' date ahead) and expired ones.
            if ($s['type'] === 'discord' || empty($s['url']) || (isset($s['until']) && $today >= $s['until']) || (isset($s['from']) && $today < $s['from'])) {
                continue;
            }
            $url = $s['url'][0] === '/' ? SITE_URL . $s['url'] : $s['url'];
            $stores[] = ['name' => $s['label'], 'url' => $url];
        }
        return $stores;
    }
    foreach (unity_game_store_links($row) as $label => $url) {
        $stores[] = ['name' => $label, 'url' => $url];
    }
    if (($row['play_type'] ?? '') !== 'store') {
        $play = ($row['play_type'] === 'launch' && !empty($row['launch_url'])) ? SITE_URL . $row['launch_url'] : SITE_URL . '/' . rawurlencode($row['slug']) . '/';
        array_unshift($stores, ['name' => 'Play free in your browser', 'url' => $play]);
    }
    return $stores;
}

/** The studio's own published games, in site order. */
function agent_games(mysqli $link): array
{
    $games = [];
    foreach (unity_games_published($link) as $row) {
        $kit = agent_press_kit($row['slug']);
        $games[] = [
            'slug' => $row['slug'],
            'title' => $row['title'],
            'summary' => $kit['subtitle'] ?? (string) $row['tagline'],
            'url' => SITE_URL . '/' . rawurlencode($row['slug']) . '/',
            'image' => $kit ? SITE_URL . $kit['icon'] . '.png' : ($row['thumbnail'] !== '' ? SITE_URL . $row['thumbnail'] : null),
            'genre' => $kit['facts']['Genre'] ?? null,
            'platforms' => $kit['facts']['Platforms'] ?? null,
            'where_to_play' => agent_game_stores($row, $kit),
            'press_kit' => $kit ? SITE_URL . '/' . rawurlencode($row['slug']) . '/#press-kit' : null,
        ];
    }
    return $games;
}

/** Everything about one of the studio's games, or null if there is no such published game. */
function agent_game(mysqli $link, string $slug): ?array
{
    $row = null;
    foreach (unity_games_published($link) as $g) {
        if (strcasecmp($g['slug'], $slug) === 0 || strcasecmp($g['title'], $slug) === 0) {
            $row = $g;
            break;
        }
    }
    if (!$row) {
        return null;
    }
    $kit = agent_press_kit($row['slug']);
    $url = SITE_URL . '/' . rawurlencode($row['slug']) . '/';
    $game = [
        'slug' => $row['slug'],
        'title' => $row['title'],
        'url' => $url,
        'where_to_play' => agent_game_stores($row, $kit),
    ];
    if ($kit) {
        $game += [
            'tagline' => $kit['tagline'],
            'description' => $kit['short_description'],
            'about' => $kit['about'],
            'features' => $kit['features'],
            'facts' => $kit['facts'],
            'controls' => $kit['controls'] ?? null,
            'trailer' => !empty($kit['trailer']['youtube']) ? 'https://youtu.be/' . $kit['trailer']['youtube']
                : (!empty($kit['trailer']['video']) ? SITE_URL . $kit['trailer']['video'] : null),
            'press_kit' => ['page' => $url . '#press-kit', 'contact' => SITE_CONTACT_URL, 'downloads' => array_map(
                fn ($d) => ['name' => $d['label'], 'detail' => $d['detail'], 'url' => SITE_URL . $d['url']], $kit['downloads'])],
            'pricing' => $kit['monetization_note'],
        ];
    } else {
        $game += [
            'tagline' => (string) $row['tagline'],
            'description' => str_replace('\n', "\n", (string) $row['description']),
            'how_to_play' => str_replace('\n', "\n", (string) $row['how_to_play']),
        ];
    }
    if (trim((string) $row['privacy_url']) !== '') {
        $game['privacy_policy'] = SITE_URL . $row['privacy_url'];
    }
    return array_filter($game, fn ($v) => $v !== null && $v !== '');
}

/** The newest blog posts: title, date, summary and address. */
function agent_blog_posts(mysqli $link, int $limit = 10): array
{
    $limit = max(1, min(50, $limit));
    $posts = [];
    $res = db_query($link, 'SELECT title, summary, posted, href FROM posts ORDER BY posted DESC, aid DESC LIMIT ?', [$limit]);
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        $href = (string) $row['href'];
        if (!preg_match('#^https?://#', $href)) {
            $href = SITE_URL . (substr($href, 0, 1) === '/' ? $href : '/blog/' . preg_replace('#^blog/#', '', $href));
        }
        $posts[] = ['title' => $row['title'], 'date' => $row['posted'], 'summary' => trim(strip_tags((string) $row['summary'])), 'url' => $href];
    }
    return $posts;
}

/** The main sections of the site, for navigation. */
function agent_pages(): array
{
    return [
        'home' => ['url' => SITE_URL . '/', 'title' => 'Home: studio services, prices and our games'],
        'showcase' => ['url' => SITE_URL . '/Showcase/', 'title' => 'Showcase: indie games from other developers, each with its own page'],
        'our_games' => ['url' => SITE_URL . '/Unity-Games.php', 'title' => "Our Games: games made by MM's Gaming"],
        'free_games' => ['url' => SITE_URL . '/Free-Games.php', 'title' => 'Free browser games to play on the site'],
        'blog' => ['url' => SITE_URL . '/blog/', 'title' => 'Indie gaming news blog'],
        'about' => ['url' => SITE_URL . '/about.php', 'title' => 'About the studio'],
        'contact' => ['url' => SITE_CONTACT_URL, 'title' => 'Contact Us form'],
        'developer_portal' => ['url' => DEV_URL . '/', 'title' => 'Developer Portal: order and pay for marketing, publishing and development, and track orders'],
        'store' => ['url' => SITE_URL . '/Store.php', 'title' => 'Points store (cursors, colors and fonts for members)'],
        'scoreboard' => ['url' => SITE_URL . '/Scoreboard.php', 'title' => 'Points leaderboard'],
    ];
}
