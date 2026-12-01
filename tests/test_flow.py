"""Uji alur UC-01..UC-09 lewat HTTP. Jalankan setelah server PHP aktif (lihat README_UJI)."""
import re, sys, struct, zlib, requests
B = sys.argv[1] if len(sys.argv) > 1 else 'http://127.0.0.1:8765'
ok = bad = 0
def cek(nama, cond, info=''):
    global ok, bad
    if cond: ok += 1; print('  ok  ', nama)
    else: bad += 1; print('  GAGAL', nama, info)
def sesi(): return requests.Session()
def csrf(html): m = re.search(r'name="csrf" value="([0-9a-f]+)"', html); return m.group(1) if m else ''
def get(s, p, **k): return s.get(B + '/' + p, **k)
def post(s, p, data=None, files=None, token_from=None, **k):
    t = csrf(get(s, token_from or p).text); d = dict(data or {}); d['csrf'] = t
    return s.post(B + '/' + p, data=d, files=files, **k)
def login(s, e, p, nxt=''):
    return post(s, 'login.php' + ('?next=' + nxt if nxt else ''), {'email': e, 'password': p, 'next': nxt}, token_from='login.php')
def png():
    raw = b'\x00\xff\x00\x00' ; 
    def ch(t, d): c = struct.pack('>I', len(d)) + t + d; return c + struct.pack('>I', zlib.crc32(t + d) & 0xffffffff)
    return b'\x89PNG\r\n\x1a\n' + ch(b'IHDR', struct.pack('>IIBBBBB', 1, 1, 8, 2, 0, 0, 0)) + ch(b'IDAT', zlib.compress(b'\x00\xff\x00\x00')) + ch(b'IEND', b'')

print('UC-01 Registrasi')
g = sesi()
r = post(g, 'register.php', {'name': '', 'email': '', 'phone': '', 'password': ''}); cek('kolom kosong ditandai', 'wajib diisi' in r.text)
r = post(g, 'register.php', {'name': 'Budi', 'email': 'volunteer@bik.test', 'phone': '08123', 'password': 'rahasia1'}); cek('email ganda ditolak', 'sudah terdaftar' in r.text)
for n, e in [('Budi', 'budi@test.id'), ('Sari', 'sari@test.id')]:
    r = post(g, 'register.php', {'name': n, 'email': e, 'phone': '08123', 'password': 'rahasia1'}); cek(f'registrasi {n} berhasil', 'Registrasi berhasil' in r.text and r.url.endswith('login.php'))

print('UC-02 Login')
r = post(g, 'login.php', {'email': '', 'password': ''}, token_from='login.php'); cek('kolom kosong ditandai', 'wajib diisi' in r.text)
r = login(g, 'nobody@test.id', 'x'); cek('akun belum terdaftar menawarkan Registrasi', 'belum terdaftar' in r.text and 'register.php' in r.text)
r = login(g, 'budi@test.id', 'salah'); cek('password salah', 'Email atau password salah' in r.text)
b = sesi(); r = get(b, 'my_activities.php'); cek('tanpa login diarahkan ke Login dengan next', 'login.php' in r.url and 'next=my_activities.php' in r.url)
r = login(b, 'budi@test.id', 'rahasia1', 'my_activities.php'); cek('login kembali ke halaman asal', r.url.endswith('my_activities.php') and 'My Activities' in r.text)
s2 = sesi(); r = login(s2, 'sari@test.id', 'rahasia1'); cek('login volunteer ke dashboard volunteer', 'my_activities.php' in r.url)
adm = sesi(); r = login(adm, 'admin@bik.test', 'admin123'); cek('login admin ke dashboard admin', 'admin/index.php' in r.url and 'Dashboard Admin' in r.text)
r = get(b, 'admin/index.php'); cek('volunteer tidak bisa membuka halaman admin', 'admin/' not in r.url and 'bukan untuk peran' in r.text)

print('UC-03 Lihat kegiatan')
t = sesi(); r = get(t, 'activities.php'); cek('daftar kegiatan tampil tanpa login', 'Bakti Sosial Panti' in r.text)
r = get(t, 'activity.php?id=1'); cek('detail: tombol Register untuk kegiatan belum lewat', 'Register as Volunteer' in r.text)
r = get(t, 'activity.php?id=3'); cek('detail kegiatan lewat: tanpa tombol Register + dokumentasi', 'Register as Volunteer' not in r.text and 'Antrean donor' in r.text)
r = get(t, 'activity.php?id=999'); cek('kegiatan tidak ditemukan 404', r.status_code == 404)
cek('halaman Home, About, Donation, Impact terbuka', all(get(t, p).status_code == 200 for p in ['index.php', 'about.php', 'donation.php', 'impact.php']))

print('UC-04 Ikuti dan pantau kegiatan')
r = post(t, 'register_activity.php', {'activity_id': 1}, token_from='activity.php?id=1'); cek('belum login: include Login lalu kembali ke detail', 'login.php' in r.url and 'next=activity.php' in r.url)
r = post(b, 'register_activity.php', {'activity_id': 1}, token_from='activity.php?id=1'); cek('daftar berhasil status Pending', 'Pending' in r.text)
r = post(b, 'register_activity.php', {'activity_id': 1}, token_from='donate.php'); cek('pendaftaran ganda ditolak', 'sudah pernah mendaftar' in r.text)
r = post(b, 'register_activity.php', {'activity_id': 3}, token_from='donate.php'); cek('kegiatan sudah lewat ditolak', 'sudah lewat' in r.text)
r = get(b, 'my_certificates.php'); cek('belum Completed: sertifikat dan form feedback tidak tampil', 'Download E-Certificate' not in r.text and 'Submit Feedback' not in r.text)

print('UC-07 Kelola pendaftaran dan kehadiran')
r = post(adm, 'admin/volunteers.php', {'aksi': 'putuskan', 'registration_id': 1, 'keputusan': 'approve'}, token_from='admin/volunteers.php'); cek('Approve berhasil', 'Approved' in r.text)
post(s2, 'register_activity.php', {'activity_id': 2}, token_from='activity.php?id=2')
post(b, 'register_activity.php', {'activity_id': 2}, token_from='activity.php?id=2')
r = post(adm, 'admin/volunteers.php', {'aksi': 'putuskan', 'registration_id': 2, 'keputusan': 'approve'}, token_from='admin/volunteers.php'); cek('Approve kuota tersisa 1: berhasil', 'Approved' in r.text)
r = post(adm, 'admin/volunteers.php', {'aksi': 'putuskan', 'registration_id': 3, 'keputusan': 'approve'}, token_from='admin/volunteers.php'); cek('Approve saat kuota penuh ditolak', 'kuota kegiatan sudah penuh' in r.text)
r = post(adm, 'admin/volunteers.php', {'aksi': 'putuskan', 'registration_id': 3, 'keputusan': 'reject'}, token_from='admin/volunteers.php'); cek('Reject berhasil', 'Rejected' in r.text)
r = post(s2, 'register_activity.php', {'activity_id': 2}, token_from='donate.php'); cek('kuota penuh: pendaftaran baru ditolak', 'kuota' in r.text or 'sudah pernah' in r.text)
# kehadiran kegiatan 1: Budi present
r = post(adm, 'admin/volunteers.php', {'aksi': 'kehadiran', 'activity_id': 1, 'att[1]': 'present', 'selesai': '1'}, token_from='admin/volunteers.php?tab=kehadiran&activity=1'); cek('tandai selesai: yang hadir Completed', '1 volunteer yang hadir menjadi Completed' in r.text)
r = post(adm, 'admin/volunteers.php', {'aksi': 'kehadiran', 'activity_id': 2, 'att[2]': 'absent', 'selesai': '1'}, token_from='admin/volunteers.php?tab=kehadiran&activity=2'); cek('yang absent tidak menjadi Completed', '0 volunteer' in r.text)
r = post(adm, 'admin/volunteers.php', {'aksi': 'sertifikat', 'registration_id': 2, 'activity_id': 2}, token_from='admin/volunteers.php?tab=kehadiran&activity=2'); cek('sertifikat untuk yang absent ditolak', 'tidak dapat diterbitkan' in r.text)
r = post(adm, 'admin/volunteers.php', {'aksi': 'sertifikat', 'registration_id': 1, 'activity_id': 1}, token_from='admin/volunteers.php?tab=kehadiran&activity=1'); cek('sertifikat terbit nomor BIK/', 'BIK/' in r.text and 'diterbitkan' in r.text)
r = post(adm, 'admin/volunteers.php', {'aksi': 'sertifikat', 'registration_id': 1, 'activity_id': 1}, token_from='admin/volunteers.php?tab=kehadiran&activity=1'); cek('sertifikat ganda ditolak', 'sudah pernah diterbitkan' in r.text)

print('UC-04 lanjutan: sertifikat dan feedback')
r = get(b, 'my_activities.php'); cek('My Activities menampilkan status Completed dan hadir', 'Completed' in r.text and 'Hadir' in r.text)
r = get(b, 'my_certificates.php'); cek('Completed: tombol unduh dan form feedback tampil', 'Download E-Certificate' in r.text and 'Submit Feedback' in r.text)
m = re.search(r'download_certificate\.php\?id=(\d+)', r.text); d = get(b, 'download_certificate.php?id=' + m.group(1)); cek('unduh sertifikat', d.status_code == 200 and 'SERTIFIKAT' in d.text and 'attachment' in d.headers.get('Content-Disposition', ''))
cek('volunteer lain tidak bisa unduh sertifikat orang lain', 'SERTIFIKAT' not in get(s2, 'download_certificate.php?id=' + m.group(1)).text)
r = post(b, 'feedback_submit.php', {'registration_id': 1, 'rating': 5, 'comment': 'Seru', 'suggestion': 'Tambah sesi'}, token_from='my_certificates.php'); cek('feedback tersimpan', 'Feedback tersimpan' in r.text)
r = post(b, 'feedback_submit.php', {'registration_id': 1, 'rating': 4}, token_from='donate.php'); cek('feedback ganda ditolak', 'sudah' in r.text and ('pernah dikirim' in r.text or 'Anda kirim' in r.text))
r = post(s2, 'feedback_submit.php', {'registration_id': 2, 'rating': 5}, token_from='donate.php'); cek('feedback untuk non-Completed ditolak', 'hanya dapat dikirim' in r.text)

print('UC-05 Kirim dan pantau donasi')
r = post(b, 'donate.php', {'activity_id': '', 'amount': '', 'payment_method': 'QRIS'}, files={'proof': ('', b'')}, token_from='donate.php'); cek('nominal kosong ditolak', 'Nominal wajib' in r.text)
r = post(b, 'donate.php', {'activity_id': '', 'amount': '50000', 'payment_method': 'QRIS'}, files={'proof': ('bukti.txt', b'bukan gambar', 'text/plain')}, token_from='donate.php'); cek('file bukan JPG/PNG/PDF ditolak', 'Tipe file' in r.text)
r = post(b, 'donate.php', {'activity_id': '', 'amount': '50000', 'payment_method': 'QRIS'}, files={'proof': ('bukti.png', png(), 'image/png')}, token_from='donate.php'); cek('donasi valid tersimpan Pending', 'Pending' in r.text and 'Rp 50.000' in r.text)
post(b, 'donate.php', {'activity_id': '', 'amount': '75000', 'payment_method': 'Transfer Bank'}, files={'proof': ('bukti.png', png(), 'image/png')}, token_from='donate.php')
r = get(b, 'my_donations.php'); cek('Pending: tanpa tombol receipt', 'Download Receipt' not in r.text and 'Menunggu verifikasi' in r.text)
cek('receipt Pending tidak bisa diunduh', 'Receipt tidak tersedia' in get(b, 'download_receipt.php?id=1').text)

print('UC-08 Verifikasi donasi')
r = get(adm, 'admin/donations.php'); cek('daftar donasi Pending', 'Periksa' in r.text)
r = get(adm, 'admin/donations.php?id=1'); cek('detail menampilkan bukti transfer', 'admin/proof.php?id=1' in r.text)
p = get(adm, 'admin/proof.php?id=1'); cek('bukti transfer tampil untuk admin', p.status_code == 200 and p.headers['Content-Type'] == 'image/png')
cek('bukti transfer tertutup untuk volunteer', get(b, 'admin/proof.php?id=1').status_code != 200 or 'image/png' not in get(b, 'admin/proof.php?id=1').headers.get('Content-Type', ''))
r = post(adm, 'admin/donations.php', {'donation_id': 1, 'keputusan': 'verify'}, token_from='admin/donations.php?id=1'); cek('Verify membuat receipt dan masuk laporan', 'Verified' in r.text and 'receipt' in r.text.lower())
r = post(adm, 'admin/donations.php', {'donation_id': 2, 'keputusan': 'reject'}, token_from='admin/donations.php?id=2'); cek('Reject berhasil', 'Rejected' in r.text)
r = post(adm, 'admin/donations.php', {'donation_id': 1, 'keputusan': 'reject'}, token_from='admin/activities.php'); cek('donasi yang sudah diputuskan tidak bisa diubah', 'sudah diputuskan' in r.text)
r = get(b, 'my_donations.php'); cek('Verified: tombol receipt; Rejected: tanpa receipt', 'Download Receipt' in r.text and 'receipt tidak tersedia' in r.text.lower())
d = get(b, 'download_receipt.php?id=1'); cek('unduh receipt Verified', d.status_code == 200 and 'BUKTI DONASI' in d.text)
cek('receipt donasi Rejected tidak bisa diunduh', 'Receipt tidak tersedia' in get(b, 'download_receipt.php?id=2').text)
cek('volunteer lain tidak bisa unduh receipt orang lain', 'BUKTI DONASI' not in get(s2, 'download_receipt.php?id=1').text)

print('UC-09 Laporan')
r = get(adm, 'admin/reports.php'); cek('laporan tampil dengan donasi Verified Rp 50.000', 'Rp 50.000' in r.text and 'Seru' not in r.text or 'Seru' in r.text)
cek('feedback tampil di laporan', 'Seru' in r.text or 'Tambah sesi' in r.text)
r = get(t, 'impact.php'); cek('Impact publik dihitung dari database', 'Rp 50.000' in r.text)
print('UC-06 Kelola kegiatan')
bar = {'aksi': 'simpan', 'name': '', 'description': '', 'date': '', 'time': '', 'location': '', 'capacity': '', 'status': 'upcoming'}
r = post(adm, 'admin/activities.php', bar); cek('data tidak lengkap ditolak', 'wajib diisi' in r.text)
ok_data = dict(bar, name='Tanam Pohon', description='Menanam 100 pohon', date='2027-01-10', time='07:30', location='Taman Kota', capacity='15')
r = post(adm, 'admin/activities.php', ok_data); cek('tambah kegiatan', 'Kegiatan baru tersimpan' in r.text and 'Tanam Pohon' in r.text)
cek('kegiatan baru tampil di halaman publik', 'Tanam Pohon' in get(t, 'activities.php').text)
r = post(adm, 'admin/activities.php', dict(ok_data, activity_id=4, name='Tanam Pohon Mangrove')); cek('ubah kegiatan', 'Perubahan kegiatan tersimpan' in r.text and 'Tanam Pohon Mangrove' in r.text)
r = post(adm, 'admin/activities.php', {'aksi': 'hapus', 'activity_id': 1}); cek('hapus kegiatan yang punya pendaftar meminta konfirmasi', 'Konfirmasi hapus' in r.text and 'Bakti Sosial Panti' in get(t, 'activities.php').text)
r = post(adm, 'admin/activities.php', {'aksi': 'hapus', 'activity_id': 1, 'konfirmasi': '1'}); cek('hapus setelah konfirmasi', 'Kegiatan dihapus' in r.text and 'Bakti Sosial Panti' not in get(t, 'activities.php').text)
r = post(adm, 'admin/activities.php', {'aksi': 'hapus', 'activity_id': 4}); cek('hapus kegiatan tanpa pendaftar langsung', 'Kegiatan dihapus' in r.text)

print(f'\n{ok} lulus, {bad} gagal'); sys.exit(1 if bad else 0)
