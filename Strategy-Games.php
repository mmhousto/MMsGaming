<?php
// Play online strategy games. Layout: templates/free-games-page.php. Games: lib/free-games.php.
$pageFile = 'Strategy-Games.php';
$category = 'strategy';
$pageTitle = 'Play Thinking Games for Kids Online [Strategy Gaming]';
$pageDescription = 'Play free thinking games that are great for kids, such as, Little Alchemy 2, Duo with Friends, and more! Online Strategy fun for all @ MM\'s Gaming Co!';
$heading = 'Play online strategy games';
$intro = 'Puzzles and thinking games for all ages.';
$about = function () { ?>
<h2>Strategy gaming</h2>
        <p>Play strategy games here at MM's Gaming Co. Strategy games are great thinking games for kids. If they aren't educational, you still obtain good problem solving skills. Not only are you learning, but you are having fun too!</p>
        <h2>Missing a game?</h2>
        <p>Want to see more games? <a href="/contactform.html">Send me the best HTML5 strategy games</a> and I will add them soon.</p>
<?php };
include __DIR__ . '/templates/free-games-page.php';
