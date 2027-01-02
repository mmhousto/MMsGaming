/* Ricomet: Apple is still reviewing it, so the January 4 date is wrong.
   The home page and Our Games text no longer names a date, so it stays
   right before and after launch. The date itself lives only in
   Ricomet/press-kit.php. Run once in phpMyAdmin (SQL tab); safe to re-run. */
UPDATE unity_games SET
  tagline = 'A one-finger neon arcade roguelite for iPhone and iPad.',
  meta_description = 'Ricomet is a retro neon arcade roguelite for iPhone and iPad. Drag, release and ricochet through waves, bosses and wild upgrade builds.'
WHERE slug = 'Ricomet';
