<?php require 'includes/bootstrap.php'; csrf_cek(); $u = wajib_login('volunteer');         // UC-04 langkah 5
$rid = (int)($_POST['registration_id'] ?? 0); $r = Registration::cariById($rid); $rating = (int)($_POST['rating'] ?? 0);
if (!$r || (int)$r['user_id'] !== $u['user_id'] || $r['status'] !== 'completed') { flash('Feedback hanya dapat dikirim untuk kegiatan Completed milik Anda.', 'err'); redirect('my_certificates.php'); }
if ($rating < 1 || $rating > 5) { flash('Pilih rating 1 sampai 5.', 'err'); redirect('my_certificates.php'); }
if (Feedback::cekFeedback($rid)) { flash('Feedback untuk kegiatan ini sudah pernah dikirim.', 'err'); redirect('my_certificates.php'); }   // alt: feedback ganda
Feedback::simpanFeedback($rid, ['rating' => $rating, 'comment' => $_POST['comment'] ?? '', 'suggestion' => $_POST['suggestion'] ?? '']);
flash('Feedback tersimpan. Terima kasih.'); redirect('my_certificates.php');
