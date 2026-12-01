<?php require 'includes/bootstrap.php'; $u = wajib_login('volunteer');                    // UC-05 langkah 3
$daftar = Donation::cariByUser($u['user_id']); header_html('My Donations', 'my_donations.php'); ?>
<h1>My Donations</h1><p class="lede">Riwayat dan status donasi Anda. Receipt tersedia setelah donasi Verified.</p><p><a class="btn" href="<?= url('donate.php') ?>">Kirim donasi baru</a></p>
<?php if (!$daftar): ?><div class="empty">Anda belum pernah berdonasi.</div><?php else: ?>
<div class="tw"><table><thead><tr><th>Tanggal</th><th>Program</th><th>Nominal</th><th>Metode</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($daftar as $d): ?><tr><td><?= tanggal($d['donation_date']) ?></td><td><?= e($d['activity_name'] ?: 'Donasi umum BIK') ?></td><td><?= rupiah((int)$d['amount']) ?></td><td><?= e($d['payment_method']) ?></td><td><?= status_label($d['status']) ?></td>
<td><?php if ($d['status'] === 'verified' && $d['punya_receipt']): ?><a class="btn sm" href="<?= url('download_receipt.php?id=' . $d['donation_id']) ?>">Download Receipt</a>
<?php elseif ($d['status'] === 'rejected'): ?><span class="note">Ditolak, receipt tidak tersedia</span><?php else: ?><span class="note">Menunggu verifikasi</span><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; footer_html();
