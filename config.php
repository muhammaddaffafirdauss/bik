<?php
// Konfigurasi database. Untuk XAMPP bawaan: user root tanpa password.
define('BIK_DSN',  getenv('BIK_DSN')  ?: 'mysql:host=localhost;dbname=bik;charset=utf8mb4');
define('BIK_DB_USER', getenv('BIK_DB_USER') !== false ? getenv('BIK_DB_USER') : 'root');
define('BIK_DB_PASS', getenv('BIK_DB_PASS') !== false ? getenv('BIK_DB_PASS') : '');
define('BIK_NAMA', 'Bloom in Kindness');
define('BIK_REKENING', 'Bank Contoh 000-000-0000 a.n. Bloom in Kindness'); // GANTI dengan rekening resmi BIK
define('BIK_MAX_UPLOAD', 2 * 1024 * 1024); // 2 MB
