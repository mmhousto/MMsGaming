/* Imprecision: released Xbox link, the real App Store link (it was the
   TestFlight beta), no Google Play, and no "Early Access" in its text.
   Its page (/Imprecision/) now comes from Imprecision/press-kit.php. */
UPDATE unity_games SET
  steam_url = 'https://store.steampowered.com/app/2466820/Imprecision/',
  xbox_url = 'https://www.xbox.com/en-US/games/store/imprecision/9pftxqfp0p4w',
  app_store_url = 'https://apps.apple.com/us/app/imprecision/id1611688361',
  play_store_url = '',
  privacy_url = '/ImprecisionPrivacyPolicy.html',
  tagline = 'A first/third person action-adventure rogue-lite set in the Scandinavian Middle Ages.',
  meta_description = 'Imprecision is a first/third person medieval archery action-adventure rogue-lite. Play as the lone archer Örvar and take down the Black Knights of Bjørn.'
WHERE slug = 'Imprecision';
