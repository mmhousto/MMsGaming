/* ZombSquare: take "Out now on itch.io for Windows" out of the game's search
   description. Safe to run more than once. */
UPDATE unity_games
SET meta_description = REPLACE(meta_description,
  'Out now on itch.io for Windows, coming to Steam and Xbox June 7, 2027.',
  'Coming to Steam and Xbox June 7, 2027.')
WHERE slug = 'ZombSquare';
