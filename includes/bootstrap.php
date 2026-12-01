<?php
if (session_status() === PHP_SESSION_NONE) { session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']); session_start(); }
require_once __DIR__ . '/db.php';
foreach (['User','Activity','Documentation','Registration','Donation','DonationReceipt','Certificate','Feedback','Report'] as $k) require_once __DIR__ . "/../models/$k.php";
require_once __DIR__ . '/dokumen.php';

/** Alamat dasar aplikasi, mis. "/bik" di XAMPP atau "" bila di root. */
function base(): string {
    static $b = null;
    if ($b === null) {
        $root = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: ''), '/');
        $app  = str_replace('\\', '/', realpath(__DIR__ . '/..'));
        $b = ($root !== '' && strpos($app, $root) === 0) ? substr($app, strlen($root)) : '';
    }
    return $b;
}
function url(string $p = ''): string { return base() . '/' . ltrim($p, '/'); }
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }
function tanggal(string $d): string {
    $b = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    [$y,$m,$dd] = explode('-', substr($d, 0, 10)); return (int)$dd . ' ' . $b[(int)$m] . ' ' . $y;
}
function redirect(string $p): never { header('Location: ' . (preg_match('#^https?://#', $p) ? url('') : url($p))); exit; }
function flash(?string $msg = null, string $tipe = 'ok') {
    if ($msg !== null) { $_SESSION['flash'][] = [$tipe, $msg]; return null; }
    $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f;
}
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_cek(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_token(), $_POST['csrf'] ?? '')) { http_response_code(400); exit('Permintaan tidak valid. Muat ulang halaman dan coba lagi.'); }
}
function user(): ?array { return $_SESSION['user'] ?? null; }
/** Halaman asal yang aman untuk kembali setelah login (hanya jalur relatif aplikasi). */
function next_aman(?string $n): string { return ($n && preg_match('#^[a-z_/]+\.php(\?[\w=&%.-]*)?$#', $n)) ? $n : ''; }
/** UC-02 sebagai prasyarat: belum login diarahkan ke Login lalu kembali ke halaman asal. */
function wajib_login(?string $role = null): array {
    $u = user();
    if (!$u) {
        $asal = ltrim(substr($_SERVER['REQUEST_URI'] ?? '', strlen(base())), '/');
        flash('Silakan login terlebih dahulu.', 'info');
        redirect('login.php' . (next_aman($asal) && $_SERVER['REQUEST_METHOD'] === 'GET' ? '?next=' . urlencode($asal) : ''));
    }
    if ($role && $u['role'] !== $role) { flash('Halaman ini bukan untuk peran Anda.', 'err'); redirect($u['role'] === 'admin' ? 'admin/index.php' : 'my_activities.php'); }
    return $u;
}
function status_label(string $s): string {
    $m = ['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected','completed'=>'Completed','verified'=>'Verified','upcoming'=>'Upcoming','ongoing'=>'Ongoing'];
    return '<span class="badge b-' . e($s) . '">' . ($m[$s] ?? e($s)) . '</span>';
}
function header_html(string $judul, string $aktif = ''): void {
    $u = user(); $admin = $u && $u['role'] === 'admin';
    $menu = [['index.php','Home'],['about.php','About'],['activities.php','Activities'],['donation.php','Donation'],['impact.php','Impact']];
    if ($u && !$admin) { $menu[] = ['my_activities.php','My Activities']; $menu[] = ['my_certificates.php','My Certificates']; $menu[] = ['my_donations.php','My Donations']; }
    if ($admin) { $menu = [['admin/index.php','Dashboard'],['admin/activities.php','Activities'],['admin/volunteers.php','Volunteers'],['admin/donations.php','Donations'],['admin/reports.php','Reports']]; }
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($judul) . ' | ' . BIK_NAMA . '</title>
          <link rel="stylesheet" href="' . url('assets/style.css') . '"></head><body><header class="top"><div class="wrap bar">
          <a class="brand" href="' . url($admin ? 'admin/index.php' : 'index.php') . '">Bloom <span>in</span> Kindness</a>
          <input type="checkbox" id="nv" class="nvc"><label for="nv" class="nvb" aria-label="Menu">Menu</label><nav class="nav">';
    foreach ($menu as [$p, $t]) echo '<a href="' . url($p) . '"' . ($aktif === $p ? ' class="on"' : '') . '>' . $t . '</a>';
    if ($u) echo '<span class="who">' . e($u['name']) . '</span><a class="btn sm ghost" href="' . url('logout.php') . '">Logout</a>';
    else echo '<a class="btn sm ghost" href="' . url('login.php') . '">Login</a><a class="btn sm" href="' . url('register.php') . '">Register</a>';
    echo '</nav></div></header><main class="wrap">';
    foreach (flash() as [$t, $m]) echo '<div class="flash f-' . e($t) . '" role="status">' . e($m) . '</div>';
}
function footer_html(): void { echo '</main><footer class="foot"><div class="wrap">&copy; ' . date('Y') . ' ' . BIK_NAMA . ' &middot; Sistem informasi kegiatan sosial, volunteer, dan donasi</div></footer></body></html>'; }
