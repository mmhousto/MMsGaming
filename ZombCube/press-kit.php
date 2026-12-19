<?php
/*
 * ZombCube's page content: everything templates/game-landing.php shows
 * (see Ricomet/press-kit.php for a game that is not out yet).
 */
return [
    'slug' => 'ZombCube',
    'title' => 'ZombCube',
    'full_title' => 'ZombCube',
    'page_title' => "ZombCube | Free Zombie Survival FPS on PC, Xbox, iOS and Roblox | MM's Gaming Community",
    'tagline' => 'Survive the cube.',
    'subtitle' => 'A free first-person, wave-based zombie survival game. Play solo, couch co-op or online with up to 4 friends.',
    'meta_description' => 'ZombCube is a free first-person, wave-based zombie survival game. Play solo, split-screen co-op or online with up to 4 friends on PC, Mac, Xbox, iPhone, iPad, Apple TV and Roblox, or play it free in your browser.',
    'theme' => 'zomb',

    'release_date' => '2024-06-24',
    'release_label' => 'June 24, 2024',
    'platforms_label' => 'PC, Mac, Xbox, iOS, Apple TV and Roblox',
    'game_platforms' => ['Windows', 'macOS', 'Xbox', 'iOS', 'iPadOS', 'tvOS', 'Roblox', 'Web browser'],

    'hero' => ['base' => '/ZombCube/images/keyart', 'width' => 1200, 'height' => 514,
        'alt' => 'ZombCube key art: four players stand back to back inside a red ring while evil ZombCubes close in.'],
    'icon' => '/ZombCube/images/icon-256',

    'stores' => [
        ['type' => 'play', 'label' => 'Play free in your browser', 'url' => '/ZombCube/Play-ZombCube/'],
        ['type' => 'steam', 'label' => 'Steam', 'url' => 'https://store.steampowered.com/app/3035180/ZombCube/'],
        ['type' => 'appstore', 'label' => 'Download on the App Store', 'url' => 'https://apps.apple.com/app/zombcube/id1606013960'],
        ['type' => 'microsoft', 'label' => 'Microsoft Store', 'url' => 'https://apps.microsoft.com/detail/9pd5qmlqxw5j'],
        ['type' => 'itch', 'label' => 'itch.io', 'url' => 'https://mms-gaming-co.itch.io/zombcube'],
        ['type' => 'roblox', 'label' => 'Play on Roblox', 'url' => 'https://www.roblox.com/games/81621614524062/ZombCube'],
    ],

    'trailer' => ['youtube' => 'OX-CHuigIxU', 'title' => 'ZombCube Roblox trailer', 'heading' => 'Trailer'],

    'about' => [
        'The evil ZombCubes are coming, and every wave brings more of them. Grab a blaster, keep moving and hold out as long as you can, alone or with friends all over the world.',
        'Use teamwork, leadership and skill to survive, then climb the leaderboards. ZombCube is free to play on PC, Mac, Xbox, iPhone, iPad and Apple TV, in your browser, and now on Roblox too.',
    ],
    'features' => [
        'Play your way' => [
            'Solo, or split-screen couch co-op on one screen.',
            'Party mode: online with up to 4 players.',
            'Cross-platform multiplayer.',
        ],
        'Pick your blaster' => [
            'Pistol, Assault Blaster, Shotblaster and Sniper Blaster.',
            'Grenades for when the swarm gets too close.',
            'Power-ups: Triple Shot, Full Auto and Speed.',
        ],
        'Know your enemy' => [
            'Endless waves that keep getting harder.',
            'Shielded Cubes, Dupe Cubes that split, and the giant Boss Cube.',
            'Three maps: Arena, Spaceship and Movie Theatre.',
        ],
        'Keep coming back' => [
            'Unlock blaster and player skins.',
            'Leaderboards, stats and 16 achievements.',
            'Cloud saves across your devices.',
        ],
    ],
    'controls' => [
        'Move' => 'WASD / Left Stick',
        'Look' => 'Mouse / Right Stick',
        'Jump' => 'Space / Bottom Button',
        'Fire' => 'Left Mouse / Right Trigger',
        'Swap weapons' => 'Q / Top Button (hold to choose)',
        'Quick switch' => '1, 2, 3, 4 / D-Pad',
        'Interact' => 'Hold E / Left Button',
        'Pause' => 'Esc or P / Start',
    ],
    'credits' => [
        'Blaster model and animations' => 'Dakota Hamilton',
        'Grenade model and projectile VFX' => 'Jacob Price',
        'Zombie voice' => 'Riley Hutton',
        'Player voices' => 'Jakob Dylan Cook, Morgan Houston, Lydia Jackson, Ashton Null',
        'Music' => 'blackSnow by airtone',
        'Sci-Fi Texture Pack 1' => 'FireBolt Studios',
    ],

    'screenshots' => [
        ['base' => '/ZombCube/images/screenshot-01', 'caption' => 'Party up online with up to 4 players'],
        ['base' => '/ZombCube/images/screenshot-02', 'caption' => 'Stack power-ups and score multipliers'],
        ['base' => '/ZombCube/images/screenshot-03', 'caption' => 'Grenades clear the swarm'],
        ['base' => '/ZombCube/images/screenshot-04', 'caption' => 'Face the giant Boss Cube'],
        ['base' => '/ZombCube/images/screenshot-05', 'caption' => 'Line up the Sniper Blaster'],
        ['base' => '/ZombCube/images/screenshot-06', 'caption' => 'Pick the right blaster for each wave'],
        ['base' => '/ZombCube/images/screenshot-07', 'caption' => 'Do not get surrounded'],
        ['base' => '/ZombCube/images/screenshot-08', 'caption' => 'How long can you survive?'],
    ],
    'screenshot_size' => [800, 450],

    // Press kit
    'facts' => [
        'Title' => 'ZombCube',
        'Developer' => 'Morgan Houston',
        'Publisher' => "MM's Gaming Community LLC",
        'Release date' => 'June 24, 2024 (Steam)',
        'Platforms' => 'Windows, Mac, Xbox, iPhone, iPad, Apple TV, Roblox and web browser',
        'Genre' => 'Action, FPS, Zombie Survival, Co-op',
        'Players' => '1 to 4 (split-screen and online co-op)',
        'Price' => 'Free, with optional in-app purchases',
        'Languages' => 'English',
        'Website' => 'https://mms-gaming.com/ZombCube/',
    ],
    'short_description' => "ZombCube is a free first-person, wave-based zombie survival game. Play solo, in split-screen co-op or online with up to 4 friends, destroy wave after wave of evil ZombCubes with blasters, grenades and power-ups, and climb the leaderboards. Out now on PC, Mac, Xbox, iOS, Apple TV and Roblox.",
    'monetization_note' => 'Free to play, with optional in-app purchases for coins and cosmetic skins.',
    'downloads' => [
        ['label' => 'Full press kit (.zip)', 'detail' => 'Logo, key art, store art, 12 screenshots and fact sheet', 'url' => '/ZombCube/press/ZombCube-Press-Kit.zip'],
        ['label' => 'Logo', 'detail' => 'PNG, 1080 x 1080', 'url' => '/ZombCube/press/ZombCube_Logo_1080.png'],
        ['label' => 'Key art', 'detail' => 'JPG, 3840 x 2160', 'url' => '/ZombCube/press/ZombCube_KeyArt_3840x2160.jpg'],
    ],
    'press_contact' => 'For press, creator and review requests, including keys and promo codes, contact us.',

    'privacy_url' => '/ZombCube/PrivacyPolicy.html',
    'copyright' => "2024 MM's Gaming Community LLC",
];
