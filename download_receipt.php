<?php require 'includes/bootstrap.php'; $u = wajib_login('volunteer');                    // UC-05 langkah 4
$did = (int)($_GET['id'] ?? 0); $r = DonationReceipt::ambilFile($did, $u['user_id']); $f = $r ? __DIR__ . '/storage/receipts/' . basename($r['receipt_file']) : '';
if (!$r || !is_file($f)) { flash('Receipt tidak tersedia. Receipt hanya ada untuk donasi Verified.', 'err'); redirect('my_donations.php'); }   // alt: Rejected / Pending
header('Content-Type: text/html; charset=utf-8'); header('Content-Disposition: attachment; filename="Receipt-' . str_replace('/', '-', $r['receipt_number']) . '.html"'); readfile($f);
