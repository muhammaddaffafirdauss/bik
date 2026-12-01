<?php require 'includes/bootstrap.php'; $u = wajib_login('volunteer');                    // UC-05 langkah 1 dan 2
$program = Activity::cariProgramAktif(); $err = ''; $in = ['activity_id' => '', 'amount' => '', 'payment_method' => 'Transfer Bank'];
$metode = ['Transfer Bank', 'E-Wallet', 'QRIS'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_cek();
    $in = ['activity_id' => $_POST['activity_id'] ?? '', 'amount' => trim($_POST['amount'] ?? ''), 'payment_method' => $_POST['payment_method'] ?? ''];
    $f = $_FILES['proof'] ?? null; $ext = '';
    if ($in['amount'] === '' || !ctype_digit($in['amount']) || (int)$in['amount'] < 1000) $err = 'Nominal wajib diisi dengan angka, minimal Rp 1.000.';
    elseif (!in_array($in['payment_method'], $metode, true)) $err = 'Pilih metode pembayaran.';
    elseif (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) $err = 'Bukti transfer wajib diunggah.';
    elseif ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > BIK_MAX_UPLOAD) $err = 'File bukti transfer gagal diunggah atau lebih dari 2 MB.';
    else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
        if (!isset($map[$mime])) $err = 'Tipe file harus JPG, PNG, atau PDF.'; else $ext = $map[$mime];
    }
    if ($in['activity_id'] !== '' && !$err && !in_array((int)$in['activity_id'], array_map('intval', array_column($program, 'activity_id')), true)) $err = 'Program donasi tidak valid.';
    if (!$err) {                                                                         // data valid -> simpan Pending
        $nama = 'proof_' . $u['user_id'] . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        move_uploaded_file($f['tmp_name'], __DIR__ . '/storage/proofs/' . $nama);
        Donation::simpanDonasi(['user_id' => $u['user_id'], 'activity_id' => $in['activity_id'] === '' ? null : (int)$in['activity_id'],
                                'amount' => (int)$in['amount'], 'payment_method' => $in['payment_method'], 'proof' => $nama]);
        flash('Donasi diterima dengan status Pending. Admin akan memeriksa bukti transfer Anda.'); redirect('my_donations.php');
    }
}
header_html('Kirim Donasi', 'donation.php'); ?>
<h1>Kirim Donasi</h1><p class="lede">Transfer ke <strong><?= e(BIK_REKENING) ?></strong>, lalu unggah bukti transfer di bawah ini.</p>
<?php if ($err): ?><div class="flash f-err"><?= e($err) ?></div><?php endif; ?>
<form class="f" method="post" enctype="multipart/form-data"><?= csrf_field() ?>
<label>Program<select name="activity_id"><option value="">Donasi umum BIK</option><?php foreach ($program as $p): ?><option value="<?= (int)$p['activity_id'] ?>" <?= (string)$in['activity_id'] === (string)$p['activity_id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?></select></label>
<label>Nominal (Rp)<input name="amount" inputmode="numeric" value="<?= e($in['amount']) ?>" placeholder="50000"></label>
<label>Metode pembayaran<select name="payment_method"><?php foreach ($metode as $m): ?><option <?= $in['payment_method'] === $m ? 'selected' : '' ?>><?= $m ?></option><?php endforeach; ?></select></label>
<label>Bukti transfer (JPG, PNG, atau PDF, maks 2 MB)<input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf"></label>
<button class="btn">Submit Donation</button></form><?php footer_html();
