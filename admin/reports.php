<?php require '../includes/bootstrap.php'; wajib_login('admin');                       // UC-09
$r = Report::susunLaporan();
$kosong = !$r['totalVolunteer'] && !$r['totalKegiatan'] && !$r['totalPeserta'] && !$r['jumlahDonasi'] && !$r['jumlahFeedback'];   // alt: data kosong
header_html('Laporan', 'admin/reports.php'); ?>
<h1>Laporan dan Feedback</h1><p class="lede">Semua angka dihitung dari database setiap kali halaman dibuka.</p>
<?php if ($kosong): ?><div class="flash f-info">Belum ada data. Semua angka bernilai 0.</div><?php endif; ?>
<div class="grid"><?php foreach ([['totalVolunteer','Volunteer'],['totalKegiatan','Kegiatan'],['kegiatanSelesai','Kegiatan selesai'],['totalPeserta','Peserta diterima']] as [$k,$l]): ?><div class="card"><div class="stat"><?= (int)$r[$k] ?><small><?= $l ?></small></div></div><?php endforeach; ?>
<div class="card"><div class="stat"><?= rupiah($r['totalDonasi']) ?><small>donasi Verified (<?= (int)$r['jumlahDonasi'] ?>)</small></div></div>
<div class="card"><div class="stat"><?= $r['jumlahFeedback'] ? e($r['rataRating']) . ' / 5' : '-' ?><small>rata-rata rating (<?= (int)$r['jumlahFeedback'] ?> feedback)</small></div></div></div>
<h2>Feedback volunteer</h2><?php if (!$r['feedback']): ?><div class="empty">Belum ada feedback.</div><?php else: ?>
<div class="tw"><table><thead><tr><th>Volunteer</th><th>Kegiatan</th><th>Rating</th><th>Komentar</th><th>Saran</th></tr></thead><tbody>
<?php foreach ($r['feedback'] as $f): ?><tr><td><?= e($f['user_name']) ?></td><td><?= e($f['activity_name']) ?></td><td><?= (int)$f['rating'] ?> / 5</td><td><?= e($f['comment']) ?></td><td><?= e($f['suggestion']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; footer_html();
