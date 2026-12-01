<?php require '../includes/bootstrap.php'; wajib_login('admin');                       // UC-07
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_cek(); $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'putuskan') {                                                         // langkah 2: Approve atau Reject
        $rid = (int)($_POST['registration_id'] ?? 0); $r = Registration::cariById($rid); $kep = $_POST['keputusan'] ?? '';
        if (!$r || $r['status'] !== 'pending') flash('Pendaftaran tidak ditemukan atau sudah diputuskan.', 'err');
        elseif ($kep === 'reject') { Registration::ubahStatus($rid, 'rejected'); flash('Pendaftaran ditolak (Rejected).'); }
        elseif ($kep === 'approve') {
            if (Activity::cekKuota((int)$r['activity_id']) <= 0) flash('Tidak dapat menyetujui: kuota kegiatan sudah penuh.', 'err');   // alt: kuota penuh
            else { Registration::ubahStatus($rid, 'approved'); flash('Pendaftaran disetujui (Approved).'); }
        }
        redirect('admin/volunteers.php');
    }
    if ($aksi === 'kehadiran') {                                                        // langkah 3: attendance dan tandai selesai
        $aid = (int)($_POST['activity_id'] ?? 0); $a = Activity::cariById($aid);
        if (!$a) { flash('Kegiatan tidak ditemukan.', 'err'); redirect('admin/volunteers.php?tab=kehadiran'); }
        foreach (Registration::cariByKegiatan($aid) as $r) { $v = $_POST['att'][$r['registration_id']] ?? ''; if (in_array($v, ['present', 'absent'], true)) Registration::ubahKehadiran((int)$r['registration_id'], $v); }
        if (($_POST['selesai'] ?? '') === '1') { Activity::tandaiSelesai($aid); $n = Registration::selesaikanYangHadir($aid);
            flash("Kegiatan ditandai selesai. $n volunteer yang hadir menjadi Completed. Volunteer yang absent tetap Approved dan tidak dapat menerima sertifikat."); }
        else flash('Kehadiran tersimpan.');
        redirect('admin/volunteers.php?tab=kehadiran&activity=' . $aid);
    }
    if ($aksi === 'sertifikat') {                                                       // langkah 4: terbitkan sertifikat
        $rid = (int)($_POST['registration_id'] ?? 0); $aid = (int)($_POST['activity_id'] ?? 0);
        if (!Registration::cekCompletedDanHadir($rid)) flash('Sertifikat tidak dapat diterbitkan: volunteer belum Completed atau tidak hadir (absent).', 'err');   // alt: absent
        elseif (Certificate::cekSudahAda($rid)) flash('Sertifikat untuk pendaftaran ini sudah pernah diterbitkan.', 'err');
        else { $no = Certificate::buatNomorSertifikat(); Certificate::simpanSertifikat($rid, $no); flash("Sertifikat $no diterbitkan."); }
        redirect('admin/volunteers.php?tab=kehadiran&activity=' . $aid);
    }
}
$tab = ($_GET['tab'] ?? 'pending') === 'kehadiran' ? 'kehadiran' : 'pending'; $aid = (int)($_GET['activity'] ?? 0);
header_html('Kelola Pendaftaran dan Kehadiran', 'admin/volunteers.php'); ?>
<h1>Pendaftaran dan Kehadiran</h1>
<div class="row" style="margin-bottom:16px"><a class="btn sm <?= $tab === 'pending' ? '' : 'ghost' ?>" href="<?= url('admin/volunteers.php') ?>">Pendaftaran Pending</a><a class="btn sm <?= $tab === 'kehadiran' ? '' : 'ghost' ?>" href="<?= url('admin/volunteers.php?tab=kehadiran') ?>">Kehadiran dan sertifikat</a></div>
<?php if ($tab === 'pending'): $p = Registration::cariByStatus('pending'); ?>
<?php if (!$p): ?><div class="empty">Tidak ada pendaftaran Pending.</div><?php else: ?>
<div class="tw"><table><thead><tr><th>Volunteer</th><th>Kegiatan</th><th>Kuota</th><th>Tanggal daftar</th><th></th></tr></thead><tbody>
<?php foreach ($p as $r): $sisa = Activity::cekKuota((int)$r['activity_id']); ?><tr><td><strong><?= e($r['user_name']) ?></strong><div class="meta"><?= e($r['email']) ?> &middot; <?= e($r['phone']) ?></div></td><td><?= e($r['activity_name']) ?><div class="meta"><?= tanggal($r['date']) ?></div></td>
<td><?= $sisa > 0 ? "Sisa $sisa" : '<span class="badge b-rejected">Penuh</span>' ?></td><td><?= tanggal($r['registration_date']) ?></td>
<td><form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="aksi" value="putuskan"><input type="hidden" name="registration_id" value="<?= (int)$r['registration_id'] ?>">
<button class="btn sm ok" name="keputusan" value="approve">Approve</button><button class="btn sm no" name="keputusan" value="reject">Reject</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php else: $keg = Activity::cariSemua(); $a = $aid ? Activity::cariById($aid) : null; ?>
<form method="get" class="row" style="margin-bottom:16px"><input type="hidden" name="tab" value="kehadiran"><select name="activity" style="max-width:360px"><option value="">Pilih kegiatan</option>
<?php foreach ($keg as $k): ?><option value="<?= (int)$k['activity_id'] ?>" <?= $aid === (int)$k['activity_id'] ? 'selected' : '' ?>><?= e($k['name']) ?> (<?= tanggal($k['date']) ?>)</option><?php endforeach; ?></select><button class="btn sm">Tampilkan</button></form>
<?php if ($a): $rs = Registration::cariByKegiatan($aid); ?><h2><?= e($a['name']) ?> <?= status_label($a['status']) ?></h2>
<?php if (!$rs): ?><div class="empty">Belum ada volunteer berstatus Approved pada kegiatan ini.</div><?php else: ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="kehadiran"><input type="hidden" name="activity_id" value="<?= $aid ?>">
<div class="tw"><table><thead><tr><th>Volunteer</th><th>Status</th><th>Attendance</th><th>Sertifikat</th></tr></thead><tbody>
<?php foreach ($rs as $r): ?><tr><td><strong><?= e($r['user_name']) ?></strong><div class="meta"><?= e($r['email']) ?></div></td><td><?= status_label($r['status']) ?></td>
<td><select name="att[<?= (int)$r['registration_id'] ?>"><option value="">-</option><option value="present" <?= $r['attendance'] === 'present' ? 'selected' : '' ?>>Present</option><option value="absent" <?= $r['attendance'] === 'absent' ? 'selected' : '' ?>>Absent</option></select></td>
<td><?php if ($r['punya_sertifikat']): ?><span class="badge b-verified">Terbit</span><?php elseif ($r['status'] === 'completed'): ?><button class="btn sm" form="s<?= (int)$r['registration_id'] ?>">Terbitkan Sertifikat</button><?php else: ?><span class="note">Setelah Completed</span><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
<div class="row" style="margin-top:12px"><button class="btn ghost">Simpan kehadiran</button><button class="btn" name="selesai" value="1">Simpan dan tandai kegiatan selesai</button></div></form>
<?php foreach ($rs as $r): if ($r['status'] === 'completed' && !$r['punya_sertifikat']): ?><form id="s<?= (int)$r['registration_id'] ?>" method="post" hidden><?= csrf_field() ?><input type="hidden" name="aksi" value="sertifikat"><input type="hidden" name="registration_id" value="<?= (int)$r['registration_id'] ?>"><input type="hidden" name="activity_id" value="<?= $aid ?>"></form><?php endif; endforeach; ?>
<?php endif; endif; endif; footer_html();
