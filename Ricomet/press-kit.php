<?php
/*
 * Ricomet's page content: everything templates/game-landing.php shows.
 * To make a page like this for another game, copy this file into that game's
 * folder, change the content and images, and point its index.php at it.
 */
return [
    'slug' => 'Ricomet',
    'title' => 'Ricomet',
    'full_title' => 'Ricomet: Ricochet Roguelite',
    'tagline' => 'Drag. Release. Ricochet.',
    'subtitle' => 'A one-finger neon arcade roguelite for iPhone and iPad.',
    'meta_description' => 'Ricomet is a retro neon arcade roguelite for iPhone and iPad. Drag, release and ricochet through waves, bosses and wild upgrade builds. Coming to the App Store January 4, 2027. Play the TestFlight beta now.',
    'theme' => 'neon',

    // Release: before this date the page shows the beta and "coming soon";
    // from this date (US Central time) it shows the App Store button instead.
    'release_date' => '2027-01-04',
    'release_label' => 'January 4, 2027',
    'platforms_label' => 'iOS',

    'hero' => ['base' => '/Ricomet/images/keyart', 'width' => 1200, 'height' => 514,
        'alt' => 'Ricomet key art: a neon comet ricocheting across a synthwave grid. Drag. Release. Ricochet.'],
    'icon' => '/Ricomet/images/icon-256',

    // Store buttons at the top. 'until' hides a button from that date,
    // 'from' shows it only from that date (and 'soon' is shown before it).
    'stores' => [
        ['type' => 'testflight', 'label' => 'Play the beta on TestFlight', 'url' => 'https://testflight.apple.com/join/Zy8x9raz', 'until' => '2027-01-04'],
        ['type' => 'appstore', 'label' => 'Download on the App Store', 'url' => 'https://apps.apple.com/app/id6839930359', 'from' => '2027-01-04',
            'soon' => 'On the App Store January 4, 2027'],
        ['type' => 'discord', 'label' => 'Join our Discord', 'url' => 'https://discord.gg/BvEqRUh'],
    ],

    'trailer' => ['youtube' => 'ebt9Yq6dm8w', 'title' => 'Ricomet gameplay trailer'],

    'about' => [
        'You are a comet of neon light. Drag anywhere to aim, let go, and smash through everything in your path. Every kill gives some dash back, so a good chain keeps you flying and a miss leaves you stranded in the middle of the swarm.',
        'Pick an upgrade after every wave, combine the right pairs into legendary evolutions, and fight through three sectors and three bosses. Runs take 3 to 8 minutes: perfect for a coffee break.',
    ],
    'features' => [
        'One finger, total chaos' => [
            'Drag anywhere to aim. Time slows while you line up the shot.',
            'Bounce off walls and ricochet off shields to chain kills.',
            'Multi kills, mega kills and combos that keep climbing.',
        ],
        'Build something ridiculous' => [
            'Shockwaves, plasma trails, chain lightning, seeking dashes and more.',
            'Combine the right pairs into legendary evolutions.',
            'Spend Sparks in the shop between sectors.',
        ],
        'Three sectors, three bosses' => [
            'Eight enemy types across three sectors.',
            'Take down the Prism, the Serpent and the Core.',
            'Quick 3 to 8 minute runs.',
        ],
        'Keep coming back' => [
            'A new Daily Run every day, on the same seed for everyone.',
            'Six comets to unlock, permanent upgrades in the Lab and 39 skins and trails.',
            'Game Center leaderboards and achievements, cloud saves, and it works offline.',
        ],
    ],

    'screenshots' => [
        ['base' => '/Ricomet/images/screenshot-01', 'caption' => 'Drag. Release. Ricochet.'],
        ['base' => '/Ricomet/images/screenshot-02', 'caption' => 'Every kill refunds your dash'],
        ['base' => '/Ricomet/images/screenshot-03', 'caption' => 'Build something ridiculous'],
        ['base' => '/Ricomet/images/screenshot-04', 'caption' => 'Take down 3 bosses'],
        ['base' => '/Ricomet/images/screenshot-05', 'caption' => 'Quick runs. Big combos.'],
        ['base' => '/Ricomet/images/screenshot-06', 'caption' => 'Survive the Core'],
        ['base' => '/Ricomet/images/screenshot-07', 'caption' => 'A new Daily Run every day'],
        ['base' => '/Ricomet/images/screenshot-08', 'caption' => 'Unlock comets, skins and trails'],
    ],
    'screenshot_size' => [800, 368],

    // Press kit
    'facts' => [
        'Title' => 'Ricomet: Ricochet Roguelite',
        'Developer' => "MM's Gaming Community LLC",
        'Publisher' => "MM's Gaming Community LLC",
        'Release date' => 'January 4, 2027',
        'Platforms' => 'iPhone and iPad (iOS)',
        'Genre' => 'Action, arcade roguelite',
        'Price' => 'Free, with optional in-app purchases',
        'Run length' => '3 to 8 minutes',
        'Languages' => 'English',
        'Website' => 'https://mms-gaming.com/Ricomet/',
    ],
    'short_description' => "Ricomet is a one-finger neon arcade roguelite. Drag to aim, release to dash, and ricochet through waves of enemies. Every kill refunds some dash, so a good chain keeps you flying. Pick upgrades, build wild combos, beat three bosses and play a new Daily Run every day.",
    'monetization_note' => 'Free to play. Ads are optional rewards you choose (revive, double Shards, a free reroll), plus an occasional ad between runs that a one-time purchase removes.',
    'downloads' => [
        ['label' => 'Full press kit (.zip)', 'detail' => 'App icon, key art, 16 screenshots (iPhone and iPad) and fact sheet', 'url' => '/Ricomet/press/Ricomet-Press-Kit.zip'],
        ['label' => 'App icon', 'detail' => 'PNG, 1024 x 1024', 'url' => '/Ricomet/press/Ricomet_AppIcon_1024.png'],
        ['label' => 'Key art', 'detail' => 'JPG, 3840 x 1646', 'url' => '/Ricomet/press/Ricomet_KeyArt_3840x1646.jpg'],
    ],
    'press_contact' => 'For press, creator and review requests, including TestFlight access and promo codes, contact us.',

    'privacy_url' => '/OurGames/PrivacyPolicy.html',
    'copyright' => "2026 MM's Gaming Community LLC",
];
