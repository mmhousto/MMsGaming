/* Magnet Destroyer: no longer on Google Play; add its itch.io page and
   today's description.
   Its page (/Magnet-Destroyer/) now comes from Magnet-Destroyer/press-kit.php;
   the browser build stays at /Magnet-Destroyer/Play-Magnet-Destroyer/. */
UPDATE unity_games SET
  play_store_url = '',
  itch_url = 'https://mms-gaming-co.itch.io/magnet-destroyer',
  app_store_url = 'https://apps.apple.com/us/app/magnet-destroyer/id1622929531',
  privacy_url = '/MagnetDestroyerPrivacyPolicy.html',
  tagline = 'Flip your polarity. Wreck the office. A free arcade endless runner.',
  meta_description = 'Magnet Destroyer is a free arcade endless runner. Flip between red and blue polarity, dodge magnetic beams and launch office furniture through walls. On iPhone, iPad, PC and Mac, or play free in your browser.'
WHERE slug = 'Magnet-Destroyer';
