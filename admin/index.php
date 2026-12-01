<?php require '../includes/bootstrap.php'; wajib_login('admin');
$pr = count(Registration::cariByStatus('pending')); $pd = count(Donation::cariByStatus('pending')); $k = Activity::hitungKegiatan();
header_html('Dashboard Admin', 'admin/index.php'); ?>
<h1>Dashboard Admin</h1><p class="lede">Ringkasan pekerjaan yang menunggu Anda.</p>
<div class="grid">
<div class="card"><div class="stat"><?= $pr ?><small>pendaftaran Pending</small></div><p><a class="btn sm" href="<?= url('admin/volunteers.php') ?>">Kelola pendaftaran</a></p></div>
<div class="card"><div class="stat"><?= $pd ?><small>donasi Pending</small></div><p><a class="btn sm" href="<?= url('admin/donations.php') ?>">Verifikasi donasi</a></p></div>
<div class="card"><div class="stat"><?= $k['total'] ?><small>kegiatan (<?= $k['selesai'] ?> selesai)</small></div><p><a class="btn sm" href="<?= url('admin/activities.php') ?>">Kelola kegiatan</a></p></div>
<div class="card"><div class="stat">&#8721;<small>laporan dan feedback</small></div><p><a class="btn sm" href="<?= url('admin/reports.php') ?>">Lihat laporan</a></p></div></div>
<?php footer_html();
