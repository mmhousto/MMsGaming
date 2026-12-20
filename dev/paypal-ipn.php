<?php
/*
 * PayPal posts its payment notices (IPN) for portal orders here. See
 * dev_handle_ipn() in lib/devportal.php. Always answers 200 so PayPal stops
 * re-sending, except when something broke on our side (then PayPal retries).
 */
require_once __DIR__ . '/../config.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}
$mmsgResult = dev_handle_ipn($link, (string) file_get_contents('php://input'), $_POST);
if ($mmsgResult === 'error') {
    http_response_code(500);
}
header('Content-Type: text/plain; charset=utf-8');
echo $mmsgResult;
