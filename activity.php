<?php require 'includes/bootstrap.php';
$a = Activity::cariById((int)($_GET['id'] ?? 0));    // UC-03 langkah 2
if (!$a) { http_response_code(404); header_html('Tidak ditemukan'); echo '<div class="empty">Kegiatan tidak ditemukan.</div><p><a href="' . url('activities.php') . '">Kembali ke daftar kegiatan</a></p>'; footer_html(); exit; }
$dok = Documentation::cariByKegiatan((int)$a['activity_id']);
$belum = Activity::belumLewat($a); $u = user();
$sudah = ($u && $u['role'] === 'volunteer') ? Registration::cekPendaftaran($u['user_id'], (int)$a['activity_id']) : null;
header_html($a['name'], 'activities.php'); ?>
<p><a href="<?= url('activities.php') ?>">&larr; Semua kegiatan</a></p>
<h1><?= e($a['name']) ?> <?= status_label($a['status']) ?></h1>
<p class="meta"><?= tanggal($a['date']) ?>, <?= e(substr($a['time'],0,5)) ?> &middot; <?= e($a['location']) ?> &middot; Kuota terisi <?= (int)$a['terisi'] ?> dari <?= (int)$a['capacity'] ?></p>
<p style="max-width:70ch"><?= nl2br(e($a['description'])) ?></p>
<?php if ($belum && !($u && $u['role'] === 'admin')): ?>
  <?php if ($sudah): ?><p>Anda sudah mendaftar pada kegiatan ini (status <?= status_label($sudah['status']) ?>). <a href="<?= url('my_activities.php') ?>">Lihat My Activities</a></p>
  <?php else: ?><form method="post" action="<?= url('register_activity.php') ?>"><?= csrf_field() ?><input type="hidden" name="activity_id" value="<?= (int)$a['activity_id'] ?>"><button class="btn">Register as Volunteer</button></form>
  <?php if (!$u): ?><p class="note">Anda akan diminta login terlebih dahulu.</p><?php endif; endif; ?>
<?php elseif (!$belum): ?><p class="note">Kegiatan ini sudah lewat, jadi pendaftaran ditutup.</p><?php endif; ?>
<h2>Dokumentasi</h2>
<?php if (!$dok): ?><div class="empty">Belum ada dokumentasi untuk kegiatan ini.</div><?php else: ?><div class="grid doc">
<?php foreach ($dok as $d): ?><div class="card"><?php if ($d['image']): ?><img src="<?= url('doc_image.php?id=' . $d['documentation_id']) ?>" alt="<?= e($d['title']) ?>"><?php endif; ?>
<h3><?= e($d['title']) ?></h3><p class="meta"><?= e($d['description']) ?></p></div><?php endforeach; ?></div><?php endif; footer_html();
