# Adding a free browser game

Games in `/Play/` are hosted on the site itself. They need no database change:
merging the pull request puts them live and into the lists, newest first.

## Choosing a game

Every game must pass all of these. If one is unclear, leave the game out.

1. **Licence allows commercial use** (the site has ads): MIT, BSD, Apache 2.0,
   ISC, zlib, CC0 or public domain. Not "non-commercial" (NC), not "no licence".
   Look inside the source files too: HexGL says MIT in its README but
   "non-commercial" in its code, so it could not be used.
2. **Art, sound and fonts are covered too.** Replace or remove anything that
   comes from somewhere else or does not say where it is from.
3. **No copies of famous games or characters** (Tetris, Pac-Man, Mario...).
4. **Runs from plain files**: no server, no sign-in, no build step that has to
   run the downloaded project's own scripts.
5. **Plays well**: loads without errors, and is fun for more than a minute.
   Prefer games that also work on phones, and genres the site is short of.

## Adding it

1. Copy only the files the game needs to `browser-games/<slug>/` with its
   licence file and an `index.html`. The slug is lowercase words with dashes.
2. In `index.html`, load `../sandbox-storage.js` before any other script, and
   remove analytics, ads, payment tags, share buttons and links to other sites.
3. Copy an existing `Play/<slug>/index.php` and `info.php` and change them.
   `genre` uses the list words (Multiplayer, IO, Strategy, FPS, Car, Card);
   anything else shows only under all games. `added` is the date, YYYY-MM-DD.
   `controls` is one control per line, `KEYS | what they do`, for example
   `W A S D | move`, `LEFT RIGHT | steer`, `SPACE | jump` or `CLICK | shoot`.
   Spaces separate keys and `/` means "or" (`WASD/Left Stick | move`). The page
   draws the keys (`lib/game-details.php`), so leave out quotes and HTML.
4. Save a 600x400 picture of the game being played as `Play/<slug>/cover.webp`.
5. Play it at `/Play/<slug>/`, then run `npx playwright test browser-games`.

## Safety

Games run in a sandboxed frame (`lib/browser-games.php`), and
`browser-games/.htaccess` sends the same sandbox if a game is opened directly.
A game cannot read cookies, logins or the page around it, and cannot contact
other sites. **Never add `allow-same-origin`**: it removes that protection.
Because of this, high scores last only until the page is closed.

## Removing one

Delete `Play/<slug>/` and `browser-games/<slug>/`, and add a redirect in
`.htaccess` like the ones for the removed .io games.
