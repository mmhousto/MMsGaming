<?php
// Where PayPal sends donors back after the Store's Donate button. Points are
// added by donate.php once PayPal confirms the payment (lib/donations.php),
// which can be a little after the donor lands here.
require_once __DIR__ . '/config.php';

$signedIn = is_logged_in();
$username = $signedIn ? (string) ($_SESSION['username'] ?? '') : '';
$id = $signedIn ? (int) ($_SESSION['id'] ?? 0) : 0;
$stats = $signedIn ? player_stats($link, $username) : null;
$isDonor = $signedIn && !empty(player_custom($link, $id)['Donor']);

// The player's latest donation from the last day, if PayPal has confirmed it.
$recent = null;
if ($signedIn) {
    try {
        $res = db_query($link, "SELECT amount, points FROM donations WHERE user_id = ? AND status = 'completed' AND created_at >= ? ORDER BY id DESC LIMIT 1", [$id, date('Y-m-d H:i:s', time() - 86400)]);
        $recent = $res ? mysqli_fetch_assoc($res) : null;
    } catch (mysqli_sql_exception $e) {
        $recent = null;
    }
}

$footerClass = 'footer';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/templates/analytics.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Donating | MM's Gaming Community</title>
    <meta name="description" content="Thank you for donating to MM's Gaming Community. Donations help keep the site running and earn you points and Donor status.">
    <meta name="robots" content="noindex">
    <link rel="canonical" href="https://mms-gaming.com/thankYou.php">
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="manifest" href="site.webmanifest">
    <link rel="stylesheet" href="css/thank-you.css">
</head>
<body style="background-color: <?php if ($signedIn) { include __DIR__ . '/loadBg.php'; } else { echo '#38b6ff'; } ?>;">
<main class="ty-page">
    <a class="ty-logo" href="/index.php"><picture><source srcset="/Icons/mms-gaming-community-logo-720.webp" type="image/webp"><img src="/Icons/mms-gaming-community-logo-720.png" alt="MM's Gaming Community" width="360" height="142"></picture></a>

    <section class="ty-card" aria-labelledby="ty-title">
        <div class="ty-heart" aria-hidden="true">&#9829;</div>
        <h1 id="ty-title">Thank you<?php echo $username !== '' ? ', ' . e($username) : ''; ?>!</h1>
        <p class="ty-lead">Your donation helps keep MM's Gaming Community running, with new games and updates for everyone.</p>

        <?php if ($signedIn && $recent) { ?>
        <div class="ty-status ty-status-done" role="status">
            <strong>+<?php echo number_format((int) $recent['points']); ?> points added</strong>
            <span>for your $<?php echo e(number_format((float) $recent['amount'], 2)); ?> donation. You now have <?php echo number_format((int) $stats['points']); ?> points.</span>
        </div>
        <?php } elseif ($signedIn) { ?>
        <div class="ty-status" role="status">
            <strong>Your points are on the way</strong>
            <span>They're added as soon as PayPal confirms the payment, usually within a few minutes. <a href="thankYou.php">Refresh to check</a>.</span>
        </div>
        <?php } else { ?>
        <div class="ty-status ty-status-note" role="status">
            <strong>Your donation went through</strong>
            <span>You weren't signed in, so it isn't linked to a player account. Next time, <a href="login.php">sign in</a> before donating to get points and Donor status.</span>
        </div>
        <?php } ?>

        <?php if ($signedIn) { ?>
        <dl class="ty-stats">
            <div><dt>Player</dt><dd><a href="profile.php"><?php echo e($username); ?></a><?php if ($isDonor) { ?><span class="ty-badge">Donor</span><?php } ?></dd></div>
            <div><dt>Rank</dt><dd><?php echo e($stats['rank']); ?></dd></div>
            <div><dt>Points</dt><dd><?php echo number_format((int) $stats['points']); ?></dd></div>
        </dl>
        <?php } ?>

        <h2>What you get</h2>
        <ul class="ty-perks">
            <li><strong>1,000 points for every $1</strong> to spend in the Store on trails, backgrounds, cursors and fonts.</li>
            <li><strong>Your name in green</strong> on the Scoreboard and your account stats.</li>
            <li><strong>Donor status</strong> on your profile.</li>
        </ul>

        <div class="ty-actions">
            <?php if ($signedIn) { ?>
            <a class="ty-btn" href="Store.php">Spend points in the Store</a>
            <a class="ty-btn ty-btn-ghost" href="Scoreboard.php">See the Scoreboard</a>
            <?php } else { ?>
            <a class="ty-btn" href="login.php">Sign in</a>
            <a class="ty-btn ty-btn-ghost" href="register.php">Create an account</a>
            <?php } ?>
            <a class="ty-btn ty-btn-ghost" href="Free-Games.php">Play games</a>
        </div>
    </section>
</main>
<?php include __DIR__ . '/templates/footer.php'; ?>
</body>
</html>
