<?php require 'includes/bootstrap.php'; $u = wajib_login('volunteer');
$c = Certificate::ambilFile((int)($_GET['id'] ?? 0), $u['user_id']); $f = $c ? __DIR__ . '/storage/certificates/' . basename($c['certificate_file']) : '';
if (!$c || !is_file($f)) { flash('Sertifikat tidak tersedia.', 'err'); redirect('my_certificates.php'); }
header('Content-Type: text/html; charset=utf-8'); header('Content-Disposition: attachment; filename="E-Certificate-' . str_replace('/', '-', $c['certificate_number']) . '.html"'); readfile($f);
