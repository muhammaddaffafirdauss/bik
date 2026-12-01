<?php require 'includes/bootstrap.php'; $r = Report::susunLaporan();   // UC-03 langkah 3, dihitung dari database
header_html('Impact', 'impact.php'); ?>
<h1>Impact BIK</h1><p class="lede">Angka berikut dihitung langsung dari data sistem.</p>
<div class="grid"><?php foreach ([['totalVolunteer','Volunteer terdaftar'],['totalKegiatan','Kegiatan'],['kegiatanSelesai','Kegiatan selesai'],['totalPeserta','Peserta diterima']] as [$k,$l]): ?>
<div class="card"><div class="stat"><?= (int)$r[$k] ?><small><?= $l ?></small></div></div><?php endforeach; ?>
<div class="card"><div class="stat"><?= rupiah($r['totalDonasi']) ?><small>donasi terverifikasi (<?= (int)$r['jumlahDonasi'] ?> donasi)</small></div></div>
<div class="card"><div class="stat"><?= $r['jumlahFeedback'] ? e($r['rataRating']) . ' / 5' : '-' ?><small>rata-rata rating volunteer</small></div></div></div>
<?php footer_html();
