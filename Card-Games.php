<?php
// Play online card games. Layout: templates/free-games-page.php. Games: lib/free-games.php.
$pageFile = 'Card-Games.php';
$category = 'card';
$pageTitle = 'Play Free Games with Cards Online [Card Gaming]';
$pageDescription = 'Play online games with cards, such as, Duo with Friends. Best Free Card Fun @ MM\'s Gaming Co!';
$heading = 'Play online card games';
$intro = 'Classics and new twists to play with others online.';
$about = function () { ?>
<h2>Card gaming</h2>
        <p>Play free card games here at MM's Gaming Co. Card games are fun to play online with others when you can not at home! Some are just like the classics and others add a twist.</p>
        <h2>Missing a game?</h2>
        <p>Want to see more games? <a href="/contactform.html">Send me the best HTML5 card games</a> and I will add them soon.</p>
<?php };
include __DIR__ . '/templates/free-games-page.php';
