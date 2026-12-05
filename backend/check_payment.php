<?php
/**
 * Endpoint Pengecekan Status Pembayaran
 * Dipanggil oleh JavaScript pada login.html
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$config = require_once __DIR__ . '/config.php';
$amount = isset($_GET['amount']) ? (int)$_GET['amount'] : 0;
$orderId = isset($_GET['order_id']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['order_id']) : '';

$dbFile = __DIR__ . '/transactions.json';
$transactions = file_exists($dbFile) ? json_decode(file_get_contents($dbFile), true) : [];

$found = false;
$voucherCode = null;

if (!empty($transactions)) {
    foreach ($transactions as $tx) {
        if (($orderId && isset($tx['order_id']) && $tx['order_id'] === $orderId) ||
            (!$orderId && $amount > 0 && isset($tx['amount']) && $tx['amount'] == $amount && $tx['status'] === 'PAID')) {
            $found = true;
            $voucherCode = $tx['voucher'];
            break;
        }
    }
}

if ($found) {
    echo json_encode([
        'status'  => 'success',
        'paid'    => true,
        'voucher' => $voucherCode
    ]);
} else {
    echo json_encode([
        'status' => 'pending',
        'paid'   => false,
        'message'=> 'Pembayaran belum terdeteksi'
    ]);
}
