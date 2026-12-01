<?php require 'includes/bootstrap.php';
if (user()) redirect(user()['role'] === 'admin' ? 'admin/index.php' : 'my_activities.php');
$err = []; $email = ''; $next = next_aman($_GET['next'] ?? $_POST['next'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_cek();                                    // UC-02
    $email = trim($_POST['email'] ?? ''); $pw = $_POST['password'] ?? '';
    if ($email === '') $err['email'] = 'Email wajib diisi.';                                // alt: kolom kosong
    if ($pw === '') $err['password'] = 'Password wajib diisi.';
    if (!$err) {
        $akun = User::cariAkun($email);
        if (!$akun) { $err['umum'] = 'Akun dengan email ini belum terdaftar.'; $tawar = true; }   // alt: akun belum terdaftar -> tawarkan UC-01
        elseif (!User::cocokkanPassword((int)$akun['user_id'], $pw)) $err['umum'] = 'Email atau password salah.'; // alt: password salah
        else { User::buatSesi((int)$akun['user_id'], $akun['role']);
               if ($akun['role'] === 'admin') redirect('admin/index.php');
               redirect($next ?: 'my_activities.php'); }                                  // halaman asal atau dashboard sesuai role
    }
}
header_html('Login', 'login.php'); ?>
<h1>Login</h1>
<?php if (isset($err['umum'])): ?><div class="flash f-err"><?= e($err['umum']) ?><?php if (!empty($tawar)): ?> <a href="<?= url('register.php') ?>">Daftar sekarang (Registrasi)</a><?php endif; ?></div><?php endif; ?>
<form class="f" method="post" novalidate><?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
<label>Email<input type="email" name="email" value="<?= e($email) ?>" class="<?= isset($err['email']) ? 'err-f' : '' ?>"><?php if (isset($err['email'])): ?><span class="note" style="color:var(--red)"><?= e($err['email']) ?></span><?php endif; ?></label>
<label>Password<input type="password" name="password" class="<?= isset($err['password']) ? 'err-f' : '' ?>"><?php if (isset($err['password'])): ?><span class="note" style="color:var(--red)"><?= e($err['password']) ?></span><?php endif; ?></label>
<button class="btn">Login</button><p class="note">Belum punya akun? <a href="<?= url('register.php') ?>">Register</a></p></form><?php footer_html();
