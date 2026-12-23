/* 026: Kaleidoscopic Illusions gets its page in Our Games
   (/Kaleidoscopic-Illusions/), with a header picture and screenshots.
   Run once in phpMyAdmin (SQL tab) right after merging.
   Safe to run again: it skips the columns that already exist and updates
   the game's row. */

/* Step 1: new optional columns for every game page.
   header_image: wide picture at the top of the page.
   screenshots: one picture per line, written as "path | alt text".
   social_image: the picture shown when the page is shared on X and others. */
ALTER TABLE unity_games
  ADD COLUMN IF NOT EXISTS header_image varchar(255) NOT NULL DEFAULT '',
  ADD COLUMN IF NOT EXISTS screenshots text,
  ADD COLUMN IF NOT EXISTS social_image varchar(255) NOT NULL DEFAULT '';

/* Step 2: the game */
INSERT INTO unity_games (slug, title, tagline, description, how_to_play, controls, tips, credits, thumbnail,
  header_image, screenshots, social_image, play_type, app_store_url, privacy_url, meta_description, sort_order)
VALUES ('Kaleidoscopic-Illusions', 'Kaleidoscopic Illusions',
  '97 moving optical illusions and kaleidoscopes for iPhone and iPad.',
  'Can you trust your eyes? Watch flat shapes turn into tunnels, still pictures start to move, and kaleidoscopes bloom across your screen.\n\nKaleidoscopic Illusions is a collection of 97 moving optical illusions and kaleidoscopes for iPhone and iPad. Pick one, fill the screen and let it play.\n\nSTART FREE\n- 13 illusions to play as often as you like, including the original seven\n- A different illusion from the paid packs to try free every day\n\nSEASON 1: 14 THEMED PACKS\nEach pack has six illusions: Op Art, Neon Kaleidoscope, Deep Space, Ocean Trance, Sacred Geometry, Infinite Fractals, Moving Stills, Synthwave, Garden Bloom, Winter Frost, Haunted Halls, Candy Pop, Clockwork and Jewel Box.\n\nNEW IN VERSION 1.1: SEASON 1\n- 90 new illusions, joining the original seven\n- A new select screen, so you can go straight to the illusion you want\n- 14 themed Season 1 packs, from Deep Space to Candy Pop. Buy one, or get them all with the Season 1 Pass\n- Six new free illusions in the First Sight pack\n- A different illusion from the packs to try free every day\n- Autoplay, and a tip for each illusion\n- Gentle motion, for a slower and calmer picture\n- Four of the original illusions now play more slowly, to reduce flicker\nVersion 1.1 is in App Store review now.\n\nIN-APP PURCHASES\nSeason 1 packs are optional purchases. Buy one pack, or get all 14 with the Season 1 Pass. Purchases are one-time, not a subscription, and you keep what you buy. The free version shows ads, never while an illusion is playing. You can remove them with a purchase.',
  'Pick an illusion from the select screen and it fills the screen. Read its tip to know what to look for, then watch.\n\nMADE FOR WATCHING\n- Full screen, upright or sideways, on iPhone and iPad\n- A tip for each illusion that tells you what to look for\n- Autoplay moves to the next illusion for you\n- Gentle motion slows everything down',
  '',
  'Follow the tip on each illusion: many of them work best if you stare at the middle for a while, then look away.\n\nWARNING: This app contains moving patterns and changing colors that may trigger seizures in people with photosensitive epilepsy, and may cause dizziness or discomfort. Stop right away if you feel unwell. Viewer discretion is advised.',
  '',
  '/Kaleidoscopic-Illusions/images/icon.jpg',
  '/Kaleidoscopic-Illusions/images/header.jpg',
  '/Kaleidoscopic-Illusions/images/iphone-1-hypnospiral.jpg | Can you trust your eyes? The Hypno Spiral illusion\n/Kaleidoscopic-Illusions/images/iphone-2-menu.jpg | The select screen: 97 illusions to explore, 13 of them free\n/Kaleidoscopic-Illusions/images/iphone-3-laserlace.jpg | Step inside a kaleidoscope with Laser Lace\n/Kaleidoscopic-Illusions/images/iphone-4-rotatingsnakes.jpg | Rotating Wheels: this picture is not moving\n/Kaleidoscopic-Illusions/images/iphone-5-neonhighway.jpg | Neon Highway from the Synthwave pack\n/Kaleidoscopic-Illusions/images/iphone-6-galaxyspin.jpg | Drift off in deep space with Galaxy Spin\n/Kaleidoscopic-Illusions/images/iphone-7-mandeldive.jpg | Fall into a fractal with Mandelbrot Dive\n/Kaleidoscopic-Illusions/images/iphone-8-rubyrose.jpg | Ruby Rose: flower or gemstone?',
  '/Kaleidoscopic-Illusions/images/social.jpg',
  'store', 'https://apps.apple.com/us/app/kaleidoscopic-illusions/id6476451526',
  '/KaleidoscopicIllusionsPrivacyPolicy.html',
  'Kaleidoscopic Illusions: 97 moving optical illusions and kaleidoscopes for iPhone and iPad. Start with 13 free illusions, plus a free pick from the Season 1 packs every day.',
  6)
ON DUPLICATE KEY UPDATE
  title = VALUES(title), tagline = VALUES(tagline), description = VALUES(description),
  how_to_play = VALUES(how_to_play), controls = VALUES(controls), tips = VALUES(tips),
  credits = VALUES(credits), thumbnail = VALUES(thumbnail), header_image = VALUES(header_image),
  screenshots = VALUES(screenshots), social_image = VALUES(social_image), play_type = VALUES(play_type),
  app_store_url = VALUES(app_store_url), privacy_url = VALUES(privacy_url),
  meta_description = VALUES(meta_description), sort_order = VALUES(sort_order), published = 1;

/* Check: one row, and the page is at https://mms-gaming.com/Kaleidoscopic-Illusions/ */
SELECT slug, title, play_type, app_store_url, sort_order FROM unity_games WHERE slug = 'Kaleidoscopic-Illusions';
