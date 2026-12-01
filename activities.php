<?php require 'includes/bootstrap.php';
$daftar = Activity::cariSemua();                     // UC-03 langkah 1
header_html('Activities', 'activities.php'); ?>
<h1>Kegiatan</h1><p class="lede">Daftar kegiatan sosial BIK. Pilih View Details untuk melihat informasi lengkap.</p>
<?php if (!$daftar): ?><div class="empty">Belum ada kegiatan yang tersedia.</div><?php else: ?>
<div class="tw"><table><thead><tr><th>Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Kuota</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($daftar as $a): ?><tr><td><strong><?= e($a['name']) ?></strong></td><td><?= tanggal($a['date']) ?>, <?= e(substr($a['time'],0,5)) ?></td><td><?= e($a['location']) ?></td>
<td><?= (int)$a['terisi'] ?> / <?= (int)$a['capacity'] ?></td><td><?= status_label($a['status']) ?></td><td><a class="btn sm ghost" href="<?= url('activity.php?id=' . $a['activity_id']) ?>">View Details</a></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; footer_html();
