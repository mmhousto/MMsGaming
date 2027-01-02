<?php
/*
 * Studio admin: every order, the Claude prompt for each paid one, quotes and
 * status updates. Only for DEV_ADMIN_EMAILS accounts with two-factor sign-in on.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_require_login($link);
if (!dev_is_admin($acct)) {
    http_response_code(404);
    dev_page_start('Not found', ['account' => $acct]);
    echo '<div class="dp-narrow"><div class="dp-card"><h1>Page not found</h1><p><a href="dashboard.php">My orders</a></p></div></div>';
    dev_page_end();
    exit;
}
if (!dev_has_2fa($acct)) {
    dev_page_start('Admin', ['account' => $acct, 'nav' => 'admin']);
    echo '<div class="dp-narrow"><div class="dp-card"><h1>Turn on two-factor sign-in first</h1><p>The admin page needs two-factor sign-in on your account.</p><p><a class="dp-btn" href="settings.php#two-factor">Go to Settings</a></p></div></div>';
    dev_page_end();
    exit;
}

$ref = (string) ($_GET['order'] ?? $_POST['order'] ?? '');
$order = $ref !== '' ? dev_order_by_ref($link, $ref) : null;

if ($order && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $note = dev_text((string) ($_POST['note'] ?? ''), 2000);
    if (isset($_POST['quote'])) {
        $ok = dev_quote_order($link, $order, trim((string) ($_POST['amount'] ?? '')), $note);
        dev_flash($ok ? 'Quote sent to the developer.' : 'Enter a price like 40 or 40.00.', $ok ? 'ok' : 'bad');
    } elseif (isset($_POST['status'])) {
        $ok = dev_update_status($link, $order, (string) $_POST['status'], $note);
        dev_flash($ok ? 'Status updated and the developer was emailed.' : 'Only paid orders can change status.', $ok ? 'ok' : 'bad');
    } elseif (isset($_POST['cancel'])) {
        $ok = dev_cancel_order($link, $order);
        dev_flash($ok ? 'Order cancelled.' : 'Only unpaid orders can be cancelled here.', $ok ? 'ok' : 'bad');
    }
    header('Location: admin.php?order=' . rawurlencode($order['ref']));
    exit;
}

$tabs = [
    'work' => ['To do', ['paid', 'in_progress', 'scheduled']],
    'quotes' => ['Quote requests', ['quote_requested']],
    'unpaid' => ['Awaiting payment', ['awaiting_payment']],
    'done' => ['Live and done', ['live', 'completed']],
    'closed' => ['Cancelled and refunded', ['cancelled', 'refunded']],
];
$tab = isset($tabs[$_GET['tab'] ?? '']) ? (string) $_GET['tab'] : 'work';
$counts = [];
$res = db_query($link, 'SELECT status, COUNT(*) AS n FROM dev_orders GROUP BY status');
foreach ($res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [] as $r) {
    $counts[$r['status']] = (int) $r['n'];
}

dev_page_start($order ? 'Admin · ' . $order['ref'] : 'Admin', ['account' => $acct, 'nav' => 'admin']);

if ($order):
    $owner = dev_account($link, (int) $order['account_id']) ?: ['name' => '?', 'studio' => '', 'email' => ''];
    $svc = dev_service($order['service']);
    $words = dev_order_words($order['service']);
    $trailers = array_filter(explode("\n", (string) $order['trailer_urls']));
?>
<div class="dp-head">
  <div>
    <p class="dp-muted" style="margin:0"><a href="admin.php">Admin</a> /</p>
    <h1><?= e($order['ref']) ?> · <?= e($svc ? $svc['name'] : $order['service']) ?></h1>
  </div>
  <?= dev_badge($order['status']) ?>
</div>
<div class="dp-order">
  <div>
    <?php if ($order['paid_at'] !== null && !dev_is_product($order['service'])): ?>
      <div class="dp-card">
        <div class="dp-setting"><h2 style="margin:0">Prompt for Claude</h2><button type="button" class="dp-btn dp-btn-sm" data-copy="#prompt">Copy prompt</button></div>
        <p class="dp-muted dp-small">Paste it into a new Claude Code session on the MMsGaming repository.</p>
        <pre class="dp-prompt" id="prompt"><?= e(dev_work_prompt($link, $order)) ?></pre>
      </div>
    <?php endif; ?>
    <div class="dp-card">
      <h2>Details</h2>
      <dl class="dp-dl">
        <dt><?= e($words['customer']) ?></dt><dd><?= e($owner['name']) ?><?= $owner['studio'] !== '' ? ' (' . e($owner['studio']) . ')' : '' ?> · <a href="mailto:<?= e($owner['email']) ?>?subject=<?= rawurlencode('Your order ' . $order['ref']) ?>"><?= e($owner['email']) ?></a></dd>
        <dt><?= e($words['subject']) ?></dt><dd><?= e($order['game_title']) ?><?php if ($order['game_url'] !== ''): ?> · <a href="<?= e($order['game_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($order['game_url']) ?></a><?php endif; ?></dd>
        <dt>Price</dt><dd><?= $order['amount'] !== null ? e(dev_money($order['amount'])) : 'Not quoted yet' ?><?= $order['paid_at'] !== null ? ' · paid ' . e(dev_money($order['paid_amount'])) . ' on ' . e(date('M j, Y g:i a', strtotime($order['paid_at']))) . ' (PayPal ' . e($order['txn_id']) . ', ' . e($order['payer_email']) . ')' : '' ?></dd>
        <dt><?= e($words['date']) ?></dt><dd><?= e(dev_order_dates($order)) ?></dd>
        <?php if ($order['press_kit_url'] !== ''): ?><dt><?= e($words['kit']) ?></dt><dd><a href="<?= e($order['press_kit_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($order['press_kit_url']) ?></a></dd><?php endif; ?>
        <?php if ($order['press_kit_token']): ?><dt><?= e($words['kit']) ?> file</dt><dd><a href="download.php?f=<?= e($order['press_kit_token']) ?>"><?= e($order['press_kit_name']) ?></a></dd><?php endif; ?>
        <?php foreach ($trailers as $i => $t): ?><dt><?= $i === 0 ? 'Trailers' : '' ?></dt><dd><a href="<?= e($t) ?>" target="_blank" rel="noopener noreferrer"><?= e($t) ?></a></dd><?php endforeach; ?>
        <?php if ($order['details'] !== ''): ?><dt>Notes</dt><dd style="white-space:pre-wrap"><?= e($order['details']) ?></dd><?php endif; ?>
      </dl>
    </div>
    <div class="dp-card">
      <h2>History</h2>
      <ul class="dp-history">
        <?php foreach (array_reverse(dev_order_events($link, (int) $order['id'])) as $ev): ?>
          <li><time datetime="<?= e($ev['created_at']) ?>"><?= e(date('M j, Y g:i a', strtotime($ev['created_at']))) ?></time><strong><?= e(dev_status_label($ev['status'])) ?></strong><?= $ev['note'] !== '' ? ' · ' . e($ev['note']) : '' ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <aside>
    <?php if ($order['status'] === 'quote_requested'): ?>
      <div class="dp-card">
        <h2>Send a quote</h2>
        <form class="dp-form" method="post" action="admin.php">
          <input type="hidden" name="order" value="<?= e($order['ref']) ?>">
          <label for="amount" style="margin-top:0">Price (USD)</label>
          <input type="text" id="amount" name="amount" inputmode="decimal" placeholder="40.00" required>
          <label for="qnote">Message to the developer <span class="dp-hint">Optional: what’s included, timing…</span></label>
          <textarea id="qnote" name="note" maxlength="2000"></textarea>
          <div class="dp-actions"><button type="submit" name="quote" value="1" class="dp-btn dp-btn-sm">Send quote</button></div>
        </form>
      </div>
    <?php endif; ?>
    <?php if ($order['paid_at'] !== null && in_array($order['status'], DEV_WORK_STATUSES, true)): ?>
      <div class="dp-card">
        <h2>Update status</h2>
        <form class="dp-form" method="post" action="admin.php">
          <input type="hidden" name="order" value="<?= e($order['ref']) ?>">
          <label for="status" style="margin-top:0">Status</label>
          <select id="status" name="status">
            <?php foreach (DEV_WORK_STATUSES as $s): ?><option value="<?= e($s) ?>"<?= $s === $order['status'] ? ' selected' : '' ?>><?= e(dev_status_label($s)) ?></option><?php endforeach; ?>
          </select>
          <label for="snote">Note to the developer <span class="dp-hint">Optional: links to the post, schedule…</span></label>
          <textarea id="snote" name="note" maxlength="2000"></textarea>
          <div class="dp-actions"><button type="submit" class="dp-btn dp-btn-sm">Update and email developer</button></div>
        </form>
      </div>
    <?php endif; ?>
    <?php if (in_array($order['status'], ['awaiting_payment', 'quote_requested'], true)): ?>
      <div class="dp-card">
        <form method="post" action="admin.php">
          <input type="hidden" name="order" value="<?= e($order['ref']) ?>">
          <button type="submit" name="cancel" value="1" class="dp-btn dp-btn-danger dp-btn-sm">Cancel order</button>
        </form>
      </div>
    <?php endif; ?>
  </aside>
</div>
<?php else:
    $statuses = $tabs[$tab][1];
    $marks = implode(',', array_fill(0, count($statuses), '?'));
    $res = db_query($link, "SELECT o.*, a.name AS dev_name, a.studio AS dev_studio FROM dev_orders o JOIN dev_accounts a ON a.id = o.account_id WHERE o.status IN ($marks) ORDER BY (o.go_live_date IS NULL), o.go_live_date, o.id", $statuses);
    $rows = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
?>
<div class="dp-head"><h1>Orders</h1></div>
<nav class="dp-tabs" aria-label="Order lists">
  <?php foreach ($tabs as $key => [$label, $sts]): $n = 0; foreach ($sts as $s) { $n += $counts[$s] ?? 0; } ?>
    <a href="admin.php?tab=<?= e($key) ?>"<?= $key === $tab ? ' aria-current="page"' : '' ?>><?= e($label) ?> (<?= $n ?>)</a>
  <?php endforeach; ?>
</nav>
<?php if (!$rows): ?>
  <div class="dp-card dp-empty"><p class="dp-muted" style="margin:0">Nothing here.</p></div>
<?php else: ?>
  <table class="dp-table">
    <thead><tr><th>Order</th><th>Go live</th><th>Service</th><th>For</th><th>Customer</th><th>Price</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $o): $svc = dev_service($o['service']); ?>
      <tr>
        <td data-label="Order"><a href="admin.php?order=<?= e($o['ref']) ?>"><strong><?= e($o['ref']) ?></strong></a></td>
        <td data-label="Go live"><?= e(dev_order_dates($o)) ?></td>
        <td data-label="Service"><?= e($svc ? $svc['name'] : $o['service']) ?></td>
        <td data-label="For"><?= e($o['game_title']) ?></td>
        <td data-label="Customer"><?= e($o['dev_name']) ?><?= $o['dev_studio'] !== '' ? ' (' . e($o['dev_studio']) . ')' : '' ?></td>
        <td data-label="Price"><?= $o['amount'] !== null ? e(dev_money($o['amount'])) : '—' ?></td>
        <td data-label="Status"><?= dev_badge($o['status']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php endif; ?>
<?php dev_page_end(['js/portal.js']); ?>
