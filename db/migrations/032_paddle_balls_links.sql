/* Paddle Balls: no longer on Google Play; add its itch.io page and today's
   description. Its page (/Gravity-Balls/) now comes from
   Gravity-Balls/press-kit.php and the browser version is /Gravity-Balls/Play/. */
UPDATE unity_games SET
  play_store_url = '',
  itch_url = 'https://mms-gaming-co.itch.io/paddle-balls',
  app_store_url = 'https://apps.apple.com/us/app/paddle-balls/id1549834349',
  tagline = 'Old-school Pong with a twist: gravity. Can you beat the hi-score?',
  meta_description = 'Play Paddle Balls free in your browser: a Pong-style arcade game with gravity. Keep the balls bouncing, collect coins and power-ups and beat the hi-score. Also on iPhone and iPad.'
WHERE slug = 'Gravity-Balls';
