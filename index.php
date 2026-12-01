<?php require 'includes/bootstrap.php';
$akan = array_slice(array_values(array_filter(Activity::cariSemua(), fn($a) => Activity::belumLewat($a))), 0, 3);
header_html('Home', 'index.php'); ?>
<section class="hero"><h1>Tebar kebaikan, mulai dari satu kegiatan.</h1>
<p class="lede">Bloom in Kindness mempertemukan relawan, kegiatan sosial, dan donasi dalam satu tempat. Lihat kegiatan yang sedang dibuka, daftar sebagai volunteer, atau salurkan donasi Anda.</p>
<div class="row"><a class="btn" href="<?= url('activities.php') ?>">Lihat kegiatan</a><a class="btn ghost" href="<?= url('register.php') ?>">Daftar sebagai volunteer</a></div></section>
<h2>Kegiatan terdekat</h2>
<?php if (!$akan): ?><div class="empty">Belum ada kegiatan yang tersedia.</div><?php else: ?><div class="grid">
<?php foreach ($akan as $a): ?><div class="card"><h3><?= e($a['name']) ?></h3><p class="meta"><?= tanggal($a['date']) ?> &middot; <?= e(substr($a['time'],0,5)) ?> &middot; <?= e($a['location']) ?></p>
<p class="meta">Kuota terisi <?= (int)$a['terisi'] ?> dari <?= (int)$a['capacity'] ?></p><a class="btn sm ghost" href="<?= url('activity.php?id=' . $a['activity_id']) ?>">View Details</a></div><?php endforeach; ?></div><?php endif;
footer_html();
