<?php require 'includes/bootstrap.php'; $u = wajib_login('volunteer');                    // UC-04 langkah 3
$daftar = Registration::cariByUser($u['user_id']); header_html('My Activities', 'my_activities.php'); ?>
<h1>My Activities</h1><p class="lede">Status pendaftaran, riwayat, dan kehadiran Anda.</p>
<?php if (!$daftar): ?><div class="empty">Anda belum mendaftar kegiatan apa pun. <a href="<?= url('activities.php') ?>">Lihat kegiatan</a></div><?php else: ?>
<div class="tw"><table><thead><tr><th>Kegiatan</th><th>Tanggal</th><th>Status</th><th>Kehadiran</th><th></th></tr></thead><tbody>
<?php foreach ($daftar as $r): ?><tr><td><strong><?= e($r['activity_name']) ?></strong><div class="meta"><?= e($r['location']) ?></div></td><td><?= tanggal($r['date']) ?></td><td><?= status_label($r['status']) ?></td>
<td><?= $r['attendance'] === 'present' ? 'Hadir' : ($r['attendance'] === 'absent' ? 'Tidak hadir' : '-') ?></td>
<td><?php if ($r['status'] === 'completed'): ?><a class="btn sm ghost" href="<?= url('my_certificates.php') ?>">Sertifikat dan feedback</a><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; footer_html();
