<?php require '../includes/bootstrap.php'; wajib_login('admin');
$d = Donation::cariById((int)($_GET['id'] ?? 0)); $f = $d ? __DIR__ . '/../storage/proofs/' . basename($d['proof']) : '';
if (!$d || !is_file($f)) { http_response_code(404); exit('Berkas tidak ditemukan.'); }
$t = ['jpg'=>'image/jpeg','png'=>'image/png','pdf'=>'application/pdf'][strtolower(pathinfo($f, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
header('Content-Type: ' . $t); header('X-Content-Type-Options: nosniff'); readfile($f);
