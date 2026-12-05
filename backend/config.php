<?php
/**
 * Konfigurasi Integrasi MikroTik & QRIS TRZHSFT Konter
 */

return [
    // Pengaturan Router MikroTik
    'mikrotik' => [
        'host'     => '192.168.88.1', // IP Router MikroTik
        'port'     => 8728,           // Port RouterOS API default
        'user'     => 'admin',        // Username MikroTik
        'password' => '',             // Password MikroTik
        'server'   => 'all',          // Hotspot server name (default: all)
    ],

    // Profil Hotspot di MikroTik untuk masing-masing paket
    // Pastikan profile ini sudah dibuat di Winbox: IP > Hotspot > User Profiles
    'profiles' => [
        2000  => '1jam',      // Paket 1 Jam Rp 2.000
        5000  => '3jam',      // Paket 3 Jam Rp 5.000
        10000 => '1hari',     // Paket 1 Hari Rp 10.000
        50000 => '7hari',     // Paket 7 Hari Rp 50.000
    ],

    // Data Merchant QRIS
    'merchant' => [
        'name'    => 'TRZHSFT, Konter',
        'nmid'    => 'ID1026622045429',
        'sub'     => 'A01',
        'payload' => '00020101021240560011ID.DANA.WWW01189360091534354780250215M IKBAL TAWAKAL5204482953033605802ID5915M IKBAL TAWAKAL6012Kab. Bandung61051279062460804DMCT9934000200012428101201202610224464215363046578'
    ]
];
