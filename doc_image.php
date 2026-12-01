<?php require 'includes/bootstrap.php';
$r = one('SELECT image FROM documentation WHERE documentation_id = ?', [(int)($_GET['id'] ?? 0)]);
$f = $r && $r['image'] ? __DIR__ . '/storage/docs/' . basename($r['image']) : '';
if (!$f || !is_file($f)) { http_response_code(404); exit; }
$t = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png'][strtolower(pathinfo($f, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
header('Content-Type: ' . $t); header('X-Content-Type-Options: nosniff'); readfile($f);
