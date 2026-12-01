<?php require 'includes/bootstrap.php'; $u = wajib_login('volunteer');                    // UC-04 langkah 4 dan 5
$selesai = array_values(array_filter(Registration::cariByUser($u['user_id']), fn($r) => $r['status'] === 'completed'));
header_html('My Certificates', 'my_certificates.php'); ?>
<h1>My Certificates</h1><p class="lede">Sertifikat dan feedback hanya tersedia untuk kegiatan berstatus Completed.</p>
<?php if (!$selesai): ?><div class="empty">Belum ada kegiatan berstatus Completed, jadi sertifikat dan form feedback belum ditampilkan.</div><?php else: ?>
<?php foreach ($selesai as $r): $c = Certificate::cariSertifikatCompleted($u['user_id']); $cid = null; foreach ($c as $x) if ((int)$x['registration_id'] === (int)$r['registration_id']) $cid = $x; ?>
<div class="card" style="margin-bottom:16px"><h3><?= e($r['activity_name']) ?> <?= status_label('completed') ?></h3><p class="meta"><?= tanggal($r['date']) ?> &middot; <?= e($r['location']) ?></p>
<?php if ($cid): ?><p>Nomor sertifikat <strong><?= e($cid['certificate_number']) ?></strong></p><a class="btn" href="<?= url('download_certificate.php?id=' . $cid['certificate_id']) ?>">Download E-Certificate</a>
<?php else: ?><p class="note">Sertifikat belum diterbitkan Admin.</p><?php endif; ?>
<h3>Feedback</h3>
<?php if ($r['punya_feedback']): ?><p class="note">Terima kasih, feedback untuk kegiatan ini sudah Anda kirim.</p>
<?php else: ?><form class="f" method="post" action="<?= url('feedback_submit.php') ?>"><?= csrf_field() ?><input type="hidden" name="registration_id" value="<?= (int)$r['registration_id'] ?>">
<label>Rating<select name="rating" required><option value="">Pilih</option><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> / 5</option><?php endfor; ?></select></label>
<label>Komentar<textarea name="comment" rows="3"></textarea></label><label>Saran<textarea name="suggestion" rows="2"></textarea></label><button class="btn">Submit Feedback</button></form><?php endif; ?></div>
<?php endforeach; endif; footer_html();
