<?php
/*
 * ZombSquare's page content: everything templates/game-landing.php shows.
 * Out now on itch.io (Windows); Steam and Xbox launch June 7, 2027. When a
 * store page opens, give its entry in 'stores' a 'url' and it becomes a button.
 */
return [
    'slug' => 'ZombSquare',
    'title' => 'ZombSquare',
    'full_title' => 'ZombSquare',
    'page_title' => "ZombSquare | Twin-Stick Zombie Shooter with Online Co-op | MM's Gaming Community",
    'tagline' => 'Two hands. Two blasters. A lot of squares.',
    'subtitle' => 'Aim a blaster in each hand and shoot your way out of a dead city, alone or online with up to four players.',
    'meta_description' => 'ZombSquare is a top-down zombie shooter: a blaster in each hand, ten story levels and an endless mode, solo or in cross-platform online co-op with up to 4 players. Out now on itch.io for Windows, coming to Steam and Xbox June 7, 2027.',
    'theme' => 'zsquare',
    'heading_font' => 'Bungee',

    // Out now on itch.io; release_date is the Steam and Xbox launch.
    'released' => true,
    'release_date' => '2027-06-07',
    'release_label' => 'June 7, 2027',
    'platforms_label' => 'itch.io for Windows',
    // Shown under the title instead of "Out now on ...".
    'release_line' => 'Coming to Steam and Xbox June 7, 2027',
    'game_platforms' => ['Windows', 'Xbox'],

    'hero' => ['base' => '/ZombSquare/images/keyart', 'width' => 1200, 'height' => 514,
        'alt' => 'ZombSquare key art: a blue ball with a blaster in each hand fights red and green zombie squares in a dark city.'],
    'icon' => '/ZombSquare/images/icon-256',

    'stores' => [
        ['type' => 'itch', 'label' => 'Download on itch.io', 'url' => 'https://mms-gaming-co.itch.io/zombsquare'],
        ['type' => 'steam', 'label' => 'Steam', 'soon' => 'Steam: coming June 7, 2027'],
        ['type' => 'microsoft', 'label' => 'Xbox', 'soon' => 'Xbox: coming June 7, 2027'],
    ],

    'trailer' => ['youtube' => 'Y-AQp6ciBdg', 'title' => 'ZombSquare trailer', 'heading' => 'Trailer'],

    'about' => [
        'You wake up in a lab. The doors are locked, the staff is gone, and what is left of them has corners. Grab a blaster for each hand, aim them in two directions at once and shoot your way out.',
    ],
    'features' => [
        'Story: carry the cure through a dead city' => [
            'Ten levels, each with its own idea.',
            'Fight in a quarantine ward, on a dark subway platform between two tracks, on a train at full speed and under searchlights that shoot whatever they see.',
            'Comic pages tell the story. Notes, relics and secret rooms tell the rest of it.',
        ],
        'Endless: how far can you get?' => [
            'Areas are put together anew each run, in nine different looks.',
            'Explore at your own speed, then hold out in the lockdown.',
            'Spend your scrap in the safe room, then choose one of two doors.',
            'Find blasters from common to legendary.',
            'Face a boss at the end of every fifth area.',
            'Play the daily run: the same rooms for everybody, new each day.',
        ],
        'Alone or with friends' => [
            'Play everything solo, or online with up to four players.',
            'Voice chat with push to talk is built in.',
            'Mute or block anybody, also in the middle of a level.',
        ],
        'Use the room' => [
            'Barrels, cars and fuel explode. Gas fills a room.',
            'Trains run over whoever stands on the tracks, square or not.',
            'Slow down time when it gets tight.',
        ],
        'Look good while doing it' => [
            '40 challenges unlock hats, faces, outfits and more.',
            'They change how you look, never how strong you are.',
        ],
        'Play it your way' => [
            'Change every key and button.',
            'Turn on larger text, signs under special enemies, fewer flashes, or tapping instead of holding.',
            'Turn the screen shake down or off. Solo games can run slower.',
        ],
    ],
    // Moving pictures inside the feature cards: the GIFs from the store description, made into small looping MP4s.
    'feature_images' => [
        'Story: carry the cure through a dead city' => ['video' => '/ZombSquare/images/quarantine-ward.mp4', 'poster' => '/ZombSquare/images/quarantine-ward-poster.jpg',
            'width' => 616, 'height' => 346, 'alt' => 'A player with two blasters lights up a quarantine ward full of hospital beds.'],
        'Endless: how far can you get?' => ['video' => '/ZombSquare/images/swarm.mp4', 'poster' => '/ZombSquare/images/swarm-poster.jpg',
            'width' => 616, 'height' => 346, 'alt' => 'A swarm of red zombie squares closes in.'],
        'Alone or with friends' => ['video' => '/ZombSquare/images/co-op.mp4', 'poster' => '/ZombSquare/images/co-op-poster.jpg',
            'width' => 616, 'height' => 346, 'alt' => 'A customized player in a helmet fights zombie squares with two blasters in a dark lab.'],
        'Use the room' => ['video' => '/ZombSquare/images/dual-blasters.mp4', 'poster' => '/ZombSquare/images/dual-blasters-poster.jpg',
            'width' => 616, 'height' => 346, 'alt' => 'The blue player aims one blaster up and one down at zombie squares.'],
        'Look good while doing it' => ['video' => '/ZombSquare/images/customize-colors.mp4', 'poster' => '/ZombSquare/images/customize-colors-poster.jpg',
            'width' => 616, 'height' => 250, 'alt' => 'Picking colors for the player in the Customize screen.'],
    ],

    'screenshots' => [
        ['base' => '/ZombSquare/images/screenshot-01', 'caption' => 'It was meant to cure everything'],
        ['base' => '/ZombSquare/images/screenshot-02', 'caption' => 'Fire, smoke and the way to the subway'],
        ['base' => '/ZombSquare/images/screenshot-03', 'caption' => 'Hold out in the quarantine ward'],
        ['base' => '/ZombSquare/images/screenshot-04', 'caption' => 'Get to the Green Line'],
        ['base' => '/ZombSquare/images/screenshot-05', 'caption' => 'Get past the turrets in the security hall'],
        ['base' => '/ZombSquare/images/screenshot-06', 'caption' => 'Barrels and fuel explode'],
        ['base' => '/ZombSquare/images/screenshot-07', 'caption' => 'Fight your way to Main Street'],
        ['base' => '/ZombSquare/images/screenshot-08', 'caption' => 'A blaster in each hand, aimed two ways'],
        ['base' => '/ZombSquare/images/screenshot-09', 'caption' => 'Do not get cornered'],
        ['base' => '/ZombSquare/images/screenshot-10', 'caption' => 'Challenges unlock hats, faces and outfits'],
    ],
    'screenshot_size' => [800, 450],

    // Press kit
    'facts' => [
        'Title' => 'ZombSquare',
        'Developer' => 'Morgan Houston',
        'Publisher' => "MM's Gaming Community LLC",
        'Release' => 'Out now on itch.io (Windows); Steam and Xbox June 7, 2027',
        'Platforms' => 'Windows (itch.io, Steam) and Xbox',
        'Genre' => 'Action, Top-Down Shooter, Zombie, Co-op',
        'Players' => '1 to 4 (cross-platform online co-op with voice chat)',
        'Modes' => 'Story (10 levels), Endless and a Daily Run',
        'Website' => 'https://mms-gaming.com/ZombSquare/',
    ],
    'short_description' => 'ZombSquare is a top-down zombie shooter with a blaster in each hand. Carry the cure through ten story levels, or see how far you get in Endless, alone or in cross-platform online co-op with up to four players. Out now on itch.io for Windows, coming to Steam and Xbox June 7, 2027.',
    'monetization_note' => 'No ads. Challenges unlock cosmetics as you play, and optional cosmetic DLC packs on Steam and Xbox add more. Cosmetics never change how strong you are.',
    'downloads' => [
        ['label' => 'Full press kit (.zip)', 'detail' => 'Logo, capsule art, icon, 10 screenshots and fact sheet', 'url' => '/ZombSquare/press/ZombSquare-Press-Kit.zip'],
        ['label' => 'Logo', 'detail' => 'PNG, 1280 x 560, transparent', 'url' => '/ZombSquare/press/ZombSquare_Logo_1280x560.png'],
        ['label' => 'Capsule art', 'detail' => 'PNG, 920 x 430', 'url' => '/ZombSquare/press/ZombSquare_Capsule_920x430.png'],
    ],
    'press_contact' => 'For press, creator and review requests, including keys, contact us.',

    'privacy_url' => '/OurGames/PrivacyPolicy.html#zombsquare',
    'copyright' => "2027 MM's Gaming Community LLC",
];
