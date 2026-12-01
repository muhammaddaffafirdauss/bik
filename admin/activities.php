<?php require '../includes/bootstrap.php'; wajib_login('admin');                       // UC-06
$statusOk = ['upcoming', 'ongoing', 'completed']; $err = []; $konfirmasi = null;
$edit = isset($_GET['edit']) ? Activity::cariById((int)$_GET['edit']) : null;
$in = $edit ?: ['name'=>'','description'=>'','date'=>'','time'=>'','location'=>'','capacity'=>'','status'=>'upcoming'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_cek();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'hapus') {
        $id = (int)($_POST['activity_id'] ?? 0); $a = Activity::cariById($id);
        if (!$a) flash('Kegiatan tidak ditemukan.', 'err');
        elseif (Activity::jumlahPendaftar($id) > 0 && ($_POST['konfirmasi'] ?? '') !== '1') $konfirmasi = $a;   // alt: sudah punya pendaftar -> minta konfirmasi
        else { Activity::hapusKegiatan($id); flash('Kegiatan dihapus.'); redirect('admin/activities.php'); }
    } elseif ($aksi === 'simpan') {
        $in = ['name'=>trim($_POST['name'] ?? ''),'description'=>trim($_POST['description'] ?? ''),'date'=>$_POST['date'] ?? '','time'=>$_POST['time'] ?? '',
               'location'=>trim($_POST['location'] ?? ''),'capacity'=>trim($_POST['capacity'] ?? ''),'status'=>$_POST['status'] ?? ''];
        $eid = (int)($_POST['activity_id'] ?? 0) ?: null;
        foreach (['name'=>'Nama','description'=>'Deskripsi','date'=>'Tanggal','time'=>'Jam','location'=>'Lokasi','capacity'=>'Kapasitas'] as $k => $l) if ($in[$k] === '') $err[$k] = "$l wajib diisi.";   // alt: data tidak lengkap
        if (!isset($err['capacity']) && (!ctype_digit($in['capacity']) || (int)$in['capacity'] < 1)) $err['capacity'] = 'Kapasitas harus angka lebih dari 0.';
        if (!isset($err['date']) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $in['date'])) $err['date'] = 'Tanggal tidak valid.';
        if (!in_array($in['status'], $statusOk, true)) $err['status'] = 'Status tidak valid.';
        $img = ''; $f = $_FILES['image'] ?? null;
        if ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
            $mime = $f['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']) : '';
            if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > BIK_MAX_UPLOAD || !in_array($mime, ['image/jpeg','image/png'], true)) $err['image'] = 'Foto dokumentasi harus JPG atau PNG, maks 2 MB.';
        }
        if (!$err) {
            $id = Activity::simpanKegiatan($in, $eid);
            if ($f && $f['error'] === UPLOAD_ERR_OK) { $img = 'doc_' . $id . '_' . bin2hex(random_bytes(5)) . '.' . ($mime === 'image/png' ? 'png' : 'jpg'); move_uploaded_file($f['tmp_name'], __DIR__ . '/../storage/docs/' . $img); }
            $jud = trim($_POST['doc_title'] ?? '');
            if ($jud !== '' || $img !== '') Documentation::simpanDokumentasi($id, $jud !== '' ? $jud : 'Dokumentasi', trim($_POST['doc_desc'] ?? ''), $img);
            flash($eid ? 'Perubahan kegiatan tersimpan.' : 'Kegiatan baru tersimpan.'); redirect('admin/activities.php');   // tampil di halaman publik
        }
    }
}
$daftar = Activity::cariSemua(); header_html('Kelola Kegiatan', 'admin/activities.php'); ?>
<h1>Kelola Kegiatan</h1>
<?php if ($konfirmasi): ?><div class="flash f-err"><strong>Konfirmasi hapus.</strong> Kegiatan "<?= e($konfirmasi['name']) ?>" sudah punya <?= Activity::jumlahPendaftar((int)$konfirmasi['activity_id']) ?> pendaftar. Menghapusnya juga menghapus pendaftaran, sertifikat, feedback, dan dokumentasi terkait.
<form method="post" class="row" style="margin-top:8px"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="activity_id" value="<?= (int)$konfirmasi['activity_id'] ?>"><input type="hidden" name="konfirmasi" value="1"><button class="btn no sm">Ya, hapus</button><a class="btn ghost sm" href="<?= url('admin/activities.php') ?>">Batal</a></form></div><?php endif; ?>
<div class="tw"><table><thead><tr><th>Kegiatan</th><th>Tanggal</th><th>Kuota</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($daftar as $a): ?><tr><td><strong><?= e($a['name']) ?></strong><div class="meta"><?= e($a['location']) ?></div></td><td><?= tanggal($a['date']) ?></td><td><?= (int)$a['terisi'] ?> / <?= (int)$a['capacity'] ?></td><td><?= status_label($a['status']) ?></td>
<td class="row"><a class="btn sm ghost" href="<?= url('admin/activities.php?edit=' . $a['activity_id']) ?>">Ubah</a>
<form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="activity_id" value="<?= (int)$a['activity_id'] ?>"><button class="btn sm no">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div>
<h2><?= $edit ? 'Ubah kegiatan' : 'Tambah kegiatan' ?></h2>
<form class="f" method="post" enctype="multipart/form-data" novalidate><?= csrf_field() ?><input type="hidden" name="aksi" value="simpan"><input type="hidden" name="activity_id" value="<?= $edit ? (int)$edit['activity_id'] : '' ?>">
<?php foreach ([['name','Nama','text'],['location','Lokasi','text'],['date','Tanggal','date'],['time','Jam','time'],['capacity','Kapasitas','number']] as [$k,$l,$t]): ?>
<label><?= $l ?><input type="<?= $t ?>" name="<?= $k ?>" value="<?= e($k === 'time' ? substr($in[$k], 0, 5) : $in[$k]) ?>" class="<?= isset($err[$k]) ? 'err-f' : '' ?>"><?php if (isset($err[$k])): ?><span class="note" style="color:var(--red)"><?= e($err[$k]) ?></span><?php endif; ?></label><?php endforeach; ?>
<label>Deskripsi<textarea name="description" rows="3" class="<?= isset($err['description']) ? 'err-f' : '' ?>"><?= e($in['description']) ?></textarea><?php if (isset($err['description'])): ?><span class="note" style="color:var(--red)"><?= e($err['description']) ?></span><?php endif; ?></label>
<label>Status<select name="status"><?php foreach ($statusOk as $s): ?><option <?= $in['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></label>
<details <?= isset($err['image']) ? 'open' : '' ?>><summary>Tambah dokumentasi (opsional)</summary>
<label>Judul dokumentasi<input name="doc_title" value="<?= e($_POST['doc_title'] ?? '') ?>"></label><label>Keterangan<input name="doc_desc" value="<?= e($_POST['doc_desc'] ?? '') ?>"></label>
<label>Foto (JPG atau PNG, maks 2 MB)<input type="file" name="image" accept=".jpg,.jpeg,.png"><?php if (isset($err['image'])): ?><span class="note" style="color:var(--red)"><?= e($err['image']) ?></span><?php endif; ?></label></details>
<?php if ($err): ?><div class="flash f-err">Data belum lengkap atau tidak valid. Periksa kolom yang ditandai.</div><?php endif; ?>
<div class="row"><button class="btn">Simpan</button><?php if ($edit): ?><a class="btn ghost" href="<?= url('admin/activities.php') ?>">Batal</a><?php endif; ?></div></form>
<?php footer_html();
