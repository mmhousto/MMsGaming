<?php
// Play FPS games online. Layout: templates/free-games-page.php. Games: lib/free-games.php.
$pageFile = 'FPS-Games.php';
$category = 'fps';
$pageTitle = 'Play FPS Games Online in Browser [First Person Shooter Gaming]';
$pageDescription = 'Play online first person shooter games, such as, Krunker.io, Cartoon Strike and more in browser! Free FPS fun @ MM\'s Gaming Co!';
$heading = 'Play FPS games online';
$intro = 'First person shooters that run right in your browser.';
$about = function () { ?>
<h2>FPS gaming</h2>
        <p>Play fps games here at MM's Gaming Co for free. FPS stands for first person shooter, which are games that give you a first person view and usually involve a gun and eliminating the enemy team. Fps games are played, competitively or casually, online with people from all over the world.</p>
        <h2>Missing a game?</h2>
        <p>Want to see more games? <a href="/contactform.html">Send me the best HTML5 fps games</a> and I will add them soon.</p>
<?php };
include __DIR__ . '/templates/free-games-page.php';
