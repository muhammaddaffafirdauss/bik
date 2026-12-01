<?php require 'includes/bootstrap.php';
if (user()) redirect(user()['role'] === 'admin' ? 'admin/index.php' : 'my_activities.php');
$err = []; $in = ['name'=>'','email'=>'','phone'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_cek();                                   // UC-01
    $in = ['name'=>trim($_POST['name'] ?? ''), 'email'=>trim($_POST['email'] ?? ''), 'phone'=>trim($_POST['phone'] ?? '')]; $pw = $_POST['password'] ?? '';
    foreach (['name'=>'Nama','email'=>'Email','phone'=>'Telepon'] as $k => $l) if ($in[$k] === '') $err[$k] = "$l wajib diisi.";   // alt: kolom kosong
    if ($pw === '') $err['password'] = 'Password wajib diisi.';
    if (!$err) {
        if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'Format email tidak valid.';
        elseif (strlen($pw) < 6) $err['password'] = 'Password minimal 6 karakter.';
        elseif (User::cekEmail($in['email'])) $err['email'] = 'Email sudah terdaftar. Gunakan email lain atau login.';   // alt: email ganda
        else { User::simpanAkun($in + ['password' => $pw]); flash('Registrasi berhasil. Silakan login.'); redirect('login.php'); }
    }
}
header_html('Register', 'register.php'); ?>
<h1>Registrasi</h1><p class="lede">Buat akun volunteer untuk mendaftar kegiatan dan berdonasi.</p>
<form class="f" method="post" novalidate><?= csrf_field() ?>
<?php foreach ([['name','Nama','text'],['email','Email','email'],['phone','Telepon','tel'],['password','Password','password']] as [$k,$l,$t]): ?>
<label><?= $l ?><input type="<?= $t ?>" name="<?= $k ?>" value="<?= $k === 'password' ? '' : e($in[$k]) ?>" class="<?= isset($err[$k]) ? 'err-f' : '' ?>"><?php if (isset($err[$k])): ?><span class="note" style="color:var(--red)"><?= e($err[$k]) ?></span><?php endif; ?></label><?php endforeach; ?>
<button class="btn">Submit</button><p class="note">Sudah punya akun? <a href="<?= url('login.php') ?>">Login</a></p></form><?php footer_html();
