<?php
/*
 * Kaleidoscopic Illusions' page content: everything templates/game-landing.php
 * shows (see Ricomet/press-kit.php for every field). It's an app, not a game,
 * so 'app_category' makes its structured data a MobileApplication.
 * Text and pictures come from the version 1.1 (Season 1) App Store listing.
 */
return [
    'slug' => 'Kaleidoscopic-Illusions',
    'title' => 'Kaleidoscopic Illusions',
    'full_title' => 'Kaleidoscopic Illusions',
    'page_title' => "Kaleidoscopic Illusions | 97 Moving Optical Illusions for iPhone and iPad | MM's Gaming Community",
    'tagline' => 'Can you trust your eyes?',
    'subtitle' => 'A collection of 97 moving optical illusions and kaleidoscopes for iPhone and iPad. Start with 13 free.',
    'meta_description' => 'Kaleidoscopic Illusions is a collection of 97 moving optical illusions and kaleidoscopes for iPhone and iPad. Start with 13 free illusions and a free pick every day, then explore 14 themed Season 1 packs.',
    'theme' => 'kaleido',
    'heading_font' => 'Comfortaa:wght@700',
    'app_category' => 'EntertainmentApplication',

    'release_date' => '2024-01-22',
    'release_label' => 'January 22, 2024',
    'platforms_label' => 'iPhone and iPad',
    'game_platforms' => ['iOS', 'iPadOS'],

    'hero' => ['base' => '/Kaleidoscopic-Illusions/images/keyart', 'width' => 1200, 'height' => 514,
        'alt' => 'Kaleidoscopic Illusions: glowing pink and cyan lines spiral out from a neon kaleidoscope flower.'],
    'icon' => '/Kaleidoscopic-Illusions/images/icon-256',

    'stores' => [
        ['type' => 'appstore', 'label' => 'Download on the App Store', 'url' => 'https://apps.apple.com/us/app/kaleidoscopic-illusions/id6476451526'],
    ],

    'about' => [
        'Can you trust your eyes? Watch flat shapes turn into tunnels, still pictures start to move, and kaleidoscopes bloom across your screen.',
        'Kaleidoscopic Illusions is a collection of 97 moving optical illusions and kaleidoscopes. Pick one, fill the screen and let it play. Start with 13 free illusions, plus a different free pick from the Season 1 packs every day.',
        'Warning: this app contains moving patterns and changing colors that may trigger seizures in people with photosensitive epilepsy, and may cause dizziness or discomfort. Stop right away if you feel unwell. Viewer discretion is advised.',
    ],
    'features' => [
        'Start free' => [
            '13 illusions to play as often as you like, including the original seven.',
            'A different illusion from the paid packs to try free every day.',
            'No account needed.',
        ],
        'Season 1: 14 themed packs' => [
            'Six illusions in every pack.',
            'Op Art, Neon Kaleidoscope, Deep Space, Ocean Trance, Sacred Geometry, Infinite Fractals and Moving Stills.',
            'Synthwave, Garden Bloom, Winter Frost, Haunted Halls, Candy Pop, Clockwork and Jewel Box.',
        ],
        'Made for watching' => [
            'Full screen, upright or sideways, on iPhone and iPad.',
            'A tip for each illusion that tells you what to look for.',
            'Autoplay moves to the next illusion, and Gentle motion slows everything down.',
        ],
        'Yours to keep' => [
            'Buy one pack, or get all 14 with the Season 1 Pass.',
            'One-time purchases, not a subscription.',
            'Ads never show while an illusion is playing, and a purchase removes them.',
        ],
    ],
    'credits' => [
        'Developer and designer' => 'Morgan Houston',
    ],

    'screenshots' => [
        ['base' => '/Kaleidoscopic-Illusions/images/screenshot-01', 'caption' => 'Can you trust your eyes?'],
        ['base' => '/Kaleidoscopic-Illusions/images/screenshot-02', 'caption' => '97 illusions to explore'],
        ['base' => '/Kaleidoscopic-Illusions/images/screenshot-03', 'caption' => 'Step inside a kaleidoscope'],
        ['base' => '/Kaleidoscopic-Illusions/images/screenshot-04', 'caption' => 'This picture is not moving'],
        ['base' => '/Kaleidoscopic-Illusions/images/screenshot-05', 'caption' => 'A pack for every mood'],
        ['base' => '/Kaleidoscopic-Illusions/images/screenshot-06', 'caption' => 'Drift off in deep space'],
        ['base' => '/Kaleidoscopic-Illusions/images/screenshot-07', 'caption' => 'Fall into a fractal'],
        ['base' => '/Kaleidoscopic-Illusions/images/screenshot-08', 'caption' => 'Flower or gemstone?'],
    ],
    'screenshot_size' => [600, 800],
    'screenshot_layout' => 'portrait',

    // Press kit
    'facts' => [
        'Title' => 'Kaleidoscopic Illusions',
        'Developer' => 'Morgan Houston',
        'Publisher' => "MM's Gaming Community LLC",
        'Release date' => 'January 22, 2024',
        'Latest update' => 'Season 1 (version 1.1)',
        'Platforms' => 'iPhone and iPad',
        'Genre' => 'Entertainment, Optical illusions',
        'Price' => 'Free, with optional in-app purchases',
        'Age rating' => '4+',
        'Languages' => 'English',
        'Website' => 'https://mms-gaming.com/Kaleidoscopic-Illusions/',
    ],
    'short_description' => 'Kaleidoscopic Illusions is a collection of 97 moving optical illusions and kaleidoscopes for iPhone and iPad. Watch flat shapes turn into tunnels, still pictures start to move and kaleidoscopes bloom across the screen. 13 illusions are free, with a different free pick from the 14 themed Season 1 packs every day.',
    'monetization_note' => 'Free to download with 13 free illusions. Season 1 packs, the Season 1 Pass and Remove Ads are optional one-time purchases. The free version shows ads, never while an illusion is playing.',
    'downloads' => [
        ['label' => 'Full press kit (.zip)', 'detail' => 'Icon, header and key art, 8 screenshots and fact sheet', 'url' => '/Kaleidoscopic-Illusions/press/KaleidoscopicIllusions-Press-Kit.zip'],
        ['label' => 'App icon', 'detail' => 'PNG, 1024 x 1024', 'url' => '/Kaleidoscopic-Illusions/press/KaleidoscopicIllusions_Icon_1024.png'],
        ['label' => 'Key art', 'detail' => 'JPG, 3840 x 2560', 'url' => '/Kaleidoscopic-Illusions/press/KaleidoscopicIllusions_KeyArt_3840x2560.jpg'],
    ],
    'press_contact' => 'For press, creator and review requests, contact us.',

    'privacy_url' => '/OurGames/PrivacyPolicy.html#kaleidoscopic-illusions',
    'copyright' => "2024 MM's Gaming Community LLC",
];
