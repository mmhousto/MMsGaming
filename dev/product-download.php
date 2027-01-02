<?php
// The file of a paid download, only for the signed-in buyer (or the studio's admins).
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../templates/dev-layout.php';

$acct = dev_require_login($link);
$order = dev_order_by_ref($link, is_string($_GET['ref'] ?? null) ? $_GET['ref'] : '');
$mine = $order && ((int) $order['account_id'] === (int) $acct['id'] || dev_is_admin($acct));
$path = $mine && dev_can_download($order) ? dev_product_path($order['service']) : null;
if ($path === null) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Not found');
}
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . DEV_PRODUCTS[$order['service']]['file'] . '"');
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex');
header('Cache-Control: private, no-store');
while (ob_get_level() > 0) {
    ob_end_clean();
}
readfile($path);
