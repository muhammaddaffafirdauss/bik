<?php require 'includes/bootstrap.php'; csrf_cek();                                       // UC-04 langkah 1
$aid = (int)($_POST['activity_id'] ?? 0); $balik = 'activity.php?id=' . $aid;
if (!user()) { flash('Silakan login terlebih dahulu untuk mendaftar kegiatan.', 'info'); redirect('login.php?next=' . urlencode($balik)); }   // include UC-02
$u = wajib_login('volunteer');
$a = Activity::cariById($aid);
if (!$a) { flash('Kegiatan tidak ditemukan.', 'err'); redirect('activities.php'); }
if (!Activity::belumLewat($a)) { flash('Kegiatan sudah lewat, pendaftaran ditutup.', 'err'); redirect($balik); }
if (Activity::cekKuota($aid) <= 0) { flash('Pendaftaran gagal: kuota kegiatan sudah penuh.', 'err'); redirect($balik); }                 // alt: kuota penuh
if (Registration::cekPendaftaran($u['user_id'], $aid)) { flash('Anda sudah pernah mendaftar pada kegiatan ini.', 'err'); redirect($balik); } // alt: pendaftaran ganda
Registration::simpanPendaftaran($u['user_id'], $aid);
flash('Pendaftaran berhasil dikirim dengan status Pending. Tunggu persetujuan Admin.'); redirect('my_activities.php');
