/* Ricomet: new game page at /Ricomet/ (trailer, screenshots, press kit).
   The page itself is built from Ricomet/press-kit.php; this row adds Ricomet
   to "Play Our Games" on the home page, the Our Games page and the sitemap.
   Also updates ZombCube's description to say "Contact Us".
   Run once in phpMyAdmin (SQL tab). */

INSERT INTO unity_games (slug, title, tagline, description, thumbnail, play_type,
  app_store_url, privacy_url, meta_description, published, sort_order)
VALUES ('Ricomet', 'Ricomet', 'A one-finger neon arcade roguelite. Coming to iOS January 4.',
  'Drag. Release. Ricochet. You are a comet of neon light: drag anywhere to aim, let go, and smash through everything in your path.',
  '/Ricomet/images/icon-256.png', 'store',
  'https://apps.apple.com/app/id6839930359', '/OurGames/PrivacyPolicy.html',
  'Ricomet is a retro neon arcade roguelite for iPhone and iPad. Coming to the App Store January 4, 2027. Play the TestFlight beta now.',
  1, 1)
ON DUPLICATE KEY UPDATE tagline = VALUES(tagline), thumbnail = VALUES(thumbnail), play_type = VALUES(play_type),
  app_store_url = VALUES(app_store_url), privacy_url = VALUES(privacy_url), published = 1, sort_order = 1;

UPDATE unity_games SET description = REPLACE(description, 'Contact Me page', 'Contact Us page') WHERE slug = 'ZombCube';
