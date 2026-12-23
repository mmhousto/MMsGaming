/* Kaleidoscopic Illusions: new app page at /Kaleidoscopic-Illusions/ (screenshots,
   App Store link, press kit). The page itself is built from
   Kaleidoscopic-Illusions/press-kit.php; this row adds it to Our Games, the home
   page showcase, the sitemap, llms.txt and the MCP endpoint. */
INSERT INTO unity_games (slug, title, tagline, description, thumbnail, play_type,
  app_store_url, privacy_url, meta_description, published, sort_order)
VALUES ('Kaleidoscopic-Illusions', 'Kaleidoscopic Illusions', '97 moving optical illusions and kaleidoscopes for iPhone and iPad.',
  'Can you trust your eyes? Watch flat shapes turn into tunnels, still pictures start to move, and kaleidoscopes bloom across your screen.',
  '/Kaleidoscopic-Illusions/images/icon-256.png', 'store',
  'https://apps.apple.com/us/app/kaleidoscopic-illusions/id6476451526', '/OurGames/PrivacyPolicy.html#kaleidoscopic-illusions',
  'Kaleidoscopic Illusions is a collection of 97 moving optical illusions and kaleidoscopes for iPhone and iPad. Start with 13 free illusions and a free pick every day.',
  1, 3);
