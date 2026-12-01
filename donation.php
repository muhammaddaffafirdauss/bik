<?php require 'includes/bootstrap.php'; $total = Donation::hitungTotalDonasi();   // UC-03 langkah 3
header_html('Donation', 'donation.php'); ?>
<h1>Donasi</h1><p class="lede">Donasi Anda membantu kegiatan sosial BIK. Setiap donasi diverifikasi pengurus sebelum dihitung ke laporan impact.</p>
<div class="grid"><div class="card"><div class="stat"><?= rupiah($total) ?><small>donasi terverifikasi</small></div></div>
<div class="card"><h3>Rekening donasi</h3><p><strong><?= e(BIK_REKENING) ?></strong></p><p class="note">Rekening ini contoh. Ganti di config.php dengan rekening resmi BIK.</p></div></div>
<h2>Cara berdonasi</h2><ol><li>Login sebagai volunteer.</li><li>Pilih program, nominal, dan metode pembayaran.</li><li>Transfer lalu unggah bukti transfer.</li><li>Pantau status di My Donations. Receipt tersedia setelah donasi Verified.</li></ol>
<a class="btn" href="<?= url('donate.php') ?>">Donasi sekarang</a><?php footer_html();
