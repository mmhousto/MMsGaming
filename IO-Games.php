<?php
// Play free IO games. Layout: templates/free-games-page.php. Games: lib/free-games.php.
$pageFile = 'IO-Games.php';
$category = 'io';
$pageTitle = 'Play Free Io Games Online [.IO Gaming]';
$pageDescription = 'Choose from a list of the best io games online, such as Krew.io, Skribbl.io, Surviv.io and more for free! All the .IO Fun @ MM\'s Gaming Co.';
$heading = 'Play free IO games';
$intro = 'Simple to learn, multiplayer, and nothing to download.';
$about = function () { ?>
<h2>IO gaming</h2>
        <p>Play io games online at MM's Gaming Co for free. IO games are great online multiplayer games and very simple to learn how to play! They require no download and can be played in the browser on desktop or mobile! These are fun to play with friends or just pass the time.</p>
        <h2>Missing a game?</h2>
        <p>Want to see more games? <a href="/contactform.html">Send me the best HTML5 io games</a> and I will add them soon.</p>
<?php };
include __DIR__ . '/templates/free-games-page.php';
