<?php
// Free online games. Layout: templates/free-games-page.php. Games: lib/free-games.php.
$pageFile = 'Free-Games.php';
$category = null;
$pageTitle = 'Play Free Games Online Without Downloads [MM\'s Gaming Co.]';
$pageDescription = 'While playing the best online web browser games, earn points! Choose from fun online games for free without downloads. Then buy items from my custom shop to customize the site @ MM\'s Gaming Community!';
$heading = 'Free online games';
$intro = 'Play in your browser with no downloads. Sign in to earn points while you play.';
$about = function () { ?>
<h2>We are a community</h2>
        <p>MM’s Gaming Co. is a gaming community with members from various corners of the globe. You can play free online games and make friends from all over the world at the same time. Join our <a href="https://discord.gg/BvEqRUh" rel="nofollow noopener" target="_blank">Discord server</a> where you can talk about games, suggest new games, meet awesome people, and help shape the development of games we are creating.</p>
        <h2>Customize the site</h2>
        <p>This is one of the best features of MM’s Gaming Community, which holds it a step ahead of other gaming websites. Once you actively start playing, you can earn points. Spend them in our <a href="/Store.php">custom shop</a> to change the background color or image, your cursor, the colored trail that follows it and more. You can even upload pictures of your customized layout to show your friends.</p>
        <h2>Add your game</h2>
        <p>MM’s Gaming Co. lets you add games created by you! Accepted forms are WebGL, HTML5, .io, and Unity games. <a href="/contactform.html">Contact us</a> and get your game added into our gaming community today. It’s your turn to let the world explore your game.</p>
<?php };
include __DIR__ . '/templates/free-games-page.php';
