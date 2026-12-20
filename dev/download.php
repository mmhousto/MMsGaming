<?php
// An uploaded press kit, for the studio (the link is in the work prompt) and its owner.
require_once __DIR__ . '/../config.php';

$token = (string) ($_GET['f'] ?? '');
$order = null;
if (preg_match('/^[0-9a-f]{40}$/', $token)) {
    $res = db_query($link, 'SELECT * FROM dev_orders WHERE press_kit_token = ?', [$token]);
    $order = $res ? mysqli_fetch_assoc($res) : null;
}
$path = $order && $order['press_kit_file'] && preg_match('/^[0-9a-f]{32}\.(zip|pdf)$/', $order['press_kit_file'])
    ? dev_upload_dir() . '/' . $order['press_kit_file'] : '';
if ($path === '' || !is_file($path)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Not found');
}
$isPdf = substr($path, -4) === '.pdf';
$name = preg_replace('/[^A-Za-z0-9._ -]+/', '_', $order['press_kit_name']) ?: ('press-kit' . ($isPdf ? '.pdf' : '.zip'));
header('Content-Type: ' . ($isPdf ? 'application/pdf' : 'application/zip'));
header('Content-Disposition: attachment; filename="' . $name . '"');
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex');
header('Cache-Control: private, no-store');
while (ob_get_level() > 0) {
    ob_end_clean();
}
readfile($path);
