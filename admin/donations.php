<?php require '../includes/bootstrap.php'; wajib_login('admin');                       // UC-08
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_cek();
    $id = (int)($_POST['donation_id'] ?? 0); $kep = $_POST['keputusan'] ?? ''; $d = Donation::cariById($id);
    if (!$d || $d['status'] !== 'pending') flash('Donasi tidak ditemukan atau sudah diputuskan.', 'err');
    elseif ($kep === 'verify') { Donation::ubahStatus($id, 'verified'); DonationReceipt::buatReceipt($id); Report::tambahDonasi($id);   // receipt + masuk laporan
        flash('Donasi Verified. Receipt dibuat dan donasi dihitung ke laporan impact.'); }
    elseif ($kep === 'reject') { Donation::ubahStatus($id, 'rejected'); flash('Donasi ditolak (Rejected).'); }
    redirect('admin/donations.php');
}
$id = (int)($_GET['id'] ?? 0); $det = $id ? Donation::cariById($id) : null; $p = Donation::cariByStatus('pending');
header_html('Verifikasi Donasi', 'admin/donations.php'); ?>
<h1>Verifikasi Donasi</h1>
<?php if ($det): $img = preg_match('/\.(jpg|png)$/', $det['proof']); ?>
<p><a href="<?= url('admin/donations.php') ?>">&larr; Daftar donasi</a></p>
<div class="card"><h3>Donasi #<?= (int)$det['donation_id'] ?> <?= status_label($det['status']) ?></h3>
<p><strong><?= e($det['user_name']) ?></strong> (<?= e($det['email']) ?>)<br><?= rupiah((int)$det['amount']) ?> &middot; <?= e($det['payment_method']) ?> &middot; <?= tanggal($det['donation_date']) ?><br>Program: <?= e($det['activity_name'] ?: 'Donasi umum BIK') ?></p>
<h3>Bukti transfer</h3><?php if ($img): ?><p><img src="<?= url('admin/proof.php?id=' . $det['donation_id']) ?>" alt="Bukti transfer" style="max-width:100%;max-height:420px;border:1px solid var(--line);border-radius:8px"></p>
<?php else: ?><p><a class="btn sm ghost" href="<?= url('admin/proof.php?id=' . $det['donation_id']) ?>" target="_blank" rel="noopener">Buka bukti transfer (PDF)</a></p><?php endif; ?>
<?php if ($det['status'] === 'pending'): ?><form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="donation_id" value="<?= (int)$det['donation_id'] ?>"><button class="btn ok" name="keputusan" value="verify">Verify</button><button class="btn no" name="keputusan" value="reject">Reject</button></form>
<p class="note">Reject bila bukti tidak sesuai nominal atau tidak terbaca.</p><?php endif; ?></div>
<?php else: ?>
<?php if (!$p): ?><div class="empty">Tidak ada donasi Pending.</div><?php else: ?>
<div class="tw"><table><thead><tr><th>#</th><th>Donatur</th><th>Program</th><th>Nominal</th><th>Tanggal</th><th></th></tr></thead><tbody>
<?php foreach ($p as $d): ?><tr><td><?= (int)$d['donation_id'] ?></td><td><?= e($d['user_name']) ?></td><td><?= e($d['activity_name'] ?: 'Donasi umum BIK') ?></td><td><?= rupiah((int)$d['amount']) ?></td><td><?= tanggal($d['donation_date']) ?></td>
<td><a class="btn sm" href="<?= url('admin/donations.php?id=' . $d['donation_id']) ?>">Periksa</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<h2>Sudah diputuskan</h2><?php $h = array_merge(Donation::cariByStatus('verified'), Donation::cariByStatus('rejected')); if (!$h): ?><div class="empty">Belum ada.</div><?php else: ?>
<div class="tw"><table><thead><tr><th>#</th><th>Donatur</th><th>Nominal</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($h as $d): ?><tr><td><?= (int)$d['donation_id'] ?></td><td><?= e($d['user_name']) ?></td><td><?= rupiah((int)$d['amount']) ?></td><td><?= status_label($d['status']) ?></td><td><a class="btn sm ghost" href="<?= url('admin/donations.php?id=' . $d['donation_id']) ?>">Lihat</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; endif; footer_html();
