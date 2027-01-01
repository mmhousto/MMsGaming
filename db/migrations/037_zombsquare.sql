/* ZombSquare: new game page at /ZombSquare/ (trailer, screenshots, itch.io link,
   Steam and Xbox coming soon, press kit). The page itself is built from
   ZombSquare/press-kit.php; this row adds it to Our Games, the home page
   showcase, the sitemap, llms.txt and the MCP endpoint. When the Steam or
   Xbox page opens, set steam_url or xbox_url here too. */
INSERT INTO unity_games (slug, title, tagline, description, thumbnail, play_type,
  itch_url, privacy_url, meta_description, published, sort_order)
VALUES ('ZombSquare', 'ZombSquare', 'Two hands. Two blasters. A lot of squares. Coming to Steam and Xbox June 7, 2027.',
  'You wake up in a lab. The doors are locked, the staff is gone, and what is left of them has corners. Grab a blaster for each hand and shoot your way out, alone or online with up to four players.',
  '/ZombSquare/images/icon-256.png', 'store',
  'https://mms-gaming-co.itch.io/zombsquare', '/OurGames/PrivacyPolicy.html#zombsquare',
  'ZombSquare is a top-down zombie shooter with a blaster in each hand and cross-platform online co-op for up to 4 players. Out now on itch.io for Windows, coming to Steam and Xbox June 7, 2027.',
  1, 2)
ON DUPLICATE KEY UPDATE title = VALUES(title), tagline = VALUES(tagline), description = VALUES(description),
  thumbnail = VALUES(thumbnail), itch_url = VALUES(itch_url), privacy_url = VALUES(privacy_url),
  meta_description = VALUES(meta_description), published = 1, sort_order = 2;
