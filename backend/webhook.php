<?php
/**
 * Webhook Otomatis Pembayaran Masuk
 * Menghubungkan langsung ke MikroTik untuk membuat User Voucher Hotspot
 */
header('Content-Type: application/json');

$config = require_once __DIR__ . '/config.php';
require_once __DIR__ . '/RouterOS_API.php';

// Terima payload notifikasi
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true) ?: $_POST;

$amount = isset($data['amount']) ? (int)$data['amount'] : (isset($_GET['amount']) ? (int)$_GET['amount'] : 0);
if ($amount <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Nominal amount tidak valid']);
    exit;
}

// Cari profil MikroTik sesuai nominal harga
$profile = isset($config['profiles'][$amount]) ? $config['profiles'][$amount] : 'default';

// Buat kode voucher acak (Contoh: TRZ-7K9A)
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$voucherCode = 'TRZ-';
for ($i = 0; $i < 4; $i++) {
    $voucherCode .= $chars[random_int(0, strlen($chars) - 1)];
}

// Hubungkan ke RouterOS API MikroTik
$API = new RouterosAPI();
$mt = $config['mikrotik'];

$mikrotikSuccess = false;
$errorMsg = '';

if ($API->connect($mt['host'], $mt['user'], $mt['password'])) {
    // Eksekusi perintah MikroTik: /ip hotspot user add name=... password=... profile=...
    $res = $API->comm('/ip/hotspot/user/add', [
        'server'   => $mt['server'],
        'name'     => $voucherCode,
        'password' => $voucherCode,
        'profile'  => $profile,
        'comment'  => 'QRIS-TRZHSFT-' . date('Y-m-d H:i:s')
    ]);
    $API->disconnect();
    $mikrotikSuccess = true;
} else {
    $errorMsg = 'Gagal terhubung ke router MikroTik pada IP ' . $mt['host'];
}

// Simpan riwayat transaksi lokal
$dbFile = __DIR__ . '/transactions.json';
$transactions = file_exists($dbFile) ? json_decode(file_get_contents($dbFile), true) : [];

$transactions[] = [
    'order_id'   => 'TRZ' . time(),
    'amount'     => $amount,
    'voucher'    => $voucherCode,
    'profile'    => $profile,
    'status'     => 'PAID',
    'mikrotik'   => $mikrotikSuccess,
    'time'       => date('Y-m-d H:i:s')
];
file_put_contents($dbFile, json_encode($transactions, JSON_PRETTY_PRINT));

echo json_encode([
    'status'   => 'success',
    'paid'     => true,
    'voucher'  => $voucherCode,
    'mikrotik' => $mikrotikSuccess,
    'error'    => $errorMsg
]);
