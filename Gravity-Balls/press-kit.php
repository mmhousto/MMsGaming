<?php
/*
 * Paddle Balls' page content: everything templates/game-landing.php shows
 * (see Ricomet/press-kit.php for every field). The page keeps the game's old
 * address, /Gravity-Balls/; the browser version is at /Gravity-Balls/Play/.
 */
return [
    'slug' => 'Gravity-Balls',
    'title' => 'Paddle Balls',
    'full_title' => 'Paddle Balls',
    'page_title' => "Paddle Balls | Free Pong-Style Arcade Game for iPhone, iPad and Browser | MM's Gaming Community",
    'tagline' => 'Can you beat the hi-score?',
    'subtitle' => 'Old-school Pong with a twist: gravity. Keep every ball bouncing.',
    'meta_description' => 'Paddle Balls is a free Pong-style arcade game with gravity. Keep the balls bouncing in Solo, Skill Check and Versus, collect coins and power-ups, unlock new paddles and climb the leaderboards. On iPhone and iPad, or play free in your browser.',
    'theme' => 'paddle',
    'heading_font' => 'Righteous',

    'release_date' => '2021-02-12',
    'release_label' => 'February 12, 2021',
    'platforms_label' => 'iPhone, iPad and the web',
    'game_platforms' => ['iOS', 'iPadOS', 'Windows', 'Web browser'],

    'hero' => ['base' => '/Gravity-Balls/images/keyart', 'width' => 1200, 'height' => 514,
        'alt' => 'Paddle Balls key art: the neon Paddle Balls logo over a green paddle and bouncing balls, next to three phones showing the game.'],
    'icon' => '/Gravity-Balls/images/icon-256',

    'stores' => [
        ['type' => 'play', 'label' => 'Play free in your browser', 'url' => '/Gravity-Balls/Play/'],
        ['type' => 'appstore', 'label' => 'Download on the App Store', 'url' => 'https://apps.apple.com/us/app/paddle-balls/id1549834349'],
        ['type' => 'itch', 'label' => 'itch.io', 'url' => 'https://mms-gaming-co.itch.io/paddle-balls'],
    ],

    'about' => [
        'Paddle Balls is a different take on old-school Pong: the balls fall with gravity, so every bounce plays out differently. Slide your paddle left and right, keep every ball in the air and push your score as high as it will go.',
        'Collect coins and power-ups as you play, spend your coins on new paddles in the store, and see how you stack up on the Game Center leaderboards.',
    ],
    'features' => [
        'Three ways to play' => [
            'Solo: five lives, power-ups and more and more balls to juggle.',
            'Skill Check: one life, one ball and a much smaller paddle. Good luck!',
            'Versus: old-school Pong against a friend. Host a room and share its code.',
        ],
        'Pong, with gravity' => [
            'Balls fall, bounce and pile up, so no two runs are the same.',
            'Go off one side of the screen and come back on the other.',
            'Double tap to teleport your paddle.',
        ],
        'Collect and unlock' => [
            'Grab coins and power-ups while you play.',
            'Extra lives to keep a good run going.',
            'Spend coins on new paddles in the store.',
        ],
        'Beat the hi-score' => [
            'Game Center leaderboards, global and friends.',
            'Quick runs that last a few minutes.',
            'Music, sound effects and settings to make it yours.',
        ],
    ],
    'controls' => [
        'Move the paddle' => 'Slide your finger left and right / A and D',
        'Teleport' => 'Double tap where you want to go',
        'Wrap around' => 'Keep going past one edge to come out on the other',
    ],
    'credits' => [
        'Game' => 'Morgan Houston',
        'Music' => 'Strapped Beat by Shaolin Dub, licensed under CC BY-NC-ND 4.0',
        'Icons' => 'Good Ware, Freepik, Kiranshastry and Those Icons from flaticon.com',
    ],

    'screenshots' => [
        ['base' => '/Gravity-Balls/images/screenshot-01', 'caption' => 'Can you beat the hi-score?'],
        ['base' => '/Gravity-Balls/images/screenshot-02', 'caption' => 'Pick Solo or Skill Check'],
        ['base' => '/Gravity-Balls/images/screenshot-03', 'caption' => 'Keep every ball bouncing'],
        ['base' => '/Gravity-Balls/images/screenshot-04', 'caption' => 'One more run?'],
        ['base' => '/Gravity-Balls/images/screenshot-05', 'caption' => 'Spend coins on new paddles'],
        ['base' => '/Gravity-Balls/images/screenshot-06', 'caption' => 'Made for iPad too'],
    ],
    'screenshot_size' => [600, 1067],
    'screenshot_layout' => 'portrait',

    // Press kit
    'facts' => [
        'Title' => 'Paddle Balls',
        'Developer' => 'Morgan Houston',
        'Publisher' => "MM's Gaming Community LLC",
        'Release date' => 'February 12, 2021 (itch.io), February 17, 2021 (App Store)',
        'Platforms' => 'iPhone, iPad, Windows and web browser',
        'Genre' => 'Arcade, Casual, Action',
        'Players' => 'Single player, 2-player Versus',
        'Price' => 'Free, with optional coin packs',
        'Age rating' => '4+',
        'Languages' => 'English',
        'Website' => 'https://mms-gaming.com/Gravity-Balls/',
    ],
    'short_description' => 'Paddle Balls is a fun, Pong-like arcade game that takes gravity into effect, so every run plays out differently. Keep the balls bouncing in Solo, test yourself in Skill Check with one ball and a tiny paddle, or take on a friend in Versus. Collect coins and power-ups, unlock new paddles and climb the Game Center leaderboards.',
    'monetization_note' => 'Free to play, with optional in-app coin packs and ads.',
    'downloads' => [
        ['label' => 'Full press kit (.zip)', 'detail' => 'Logo, key art, 6 screenshots and fact sheet', 'url' => '/Gravity-Balls/press/PaddleBalls-Press-Kit.zip'],
        ['label' => 'Logo', 'detail' => 'PNG, 1024 x 1024', 'url' => '/Gravity-Balls/press/PaddleBalls_Logo_1024.png'],
        ['label' => 'Key art', 'detail' => 'JPG, 3840 x 2160', 'url' => '/Gravity-Balls/press/PaddleBalls_KeyArt_3840x2160.jpg'],
    ],
    'press_contact' => 'For press, creator and review requests, contact us.',

    'privacy_url' => '/GravBallsPrivacyPolicy.html',
    'copyright' => "2021 MM's Gaming Community LLC",
];
