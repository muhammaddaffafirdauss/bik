# 06. Aplikasi BIK (PHP + MySQL / XAMPP)

Keputusan pengguna: **PHP + MySQL (XAMPP)**, dan tiga selisih kecil spesifikasi **diterapkan di aplikasi** (lihat bawah).

## Cara menjalankan (XAMPP)
1. Ekstrak `bik-app.zip` ke `C:\xampp\htdocs\bik`.
2. Nyalakan Apache dan MySQL di XAMPP.
3. Di phpMyAdmin: **Import** `database.sql` (membuat database `bik`, tabel, dan data awal).
4. Bila perlu ubah kredensial di `config.php` (bawaan XAMPP: user `root`, tanpa password).
5. Buka http://localhost/bik/
6. Pastikan folder `storage/` bisa ditulis (untuk bukti transfer, sertifikat, receipt).

Akun contoh: `admin@bik.test` / `admin123` dan `volunteer@bik.test` / `volunteer123`. **Ganti sebelum dipakai sungguhan.**
Rekening donasi di `config.php` hanya contoh. Teks halaman About juga contoh.

## Struktur dan pasangan dengan rancangan
- `models/*.php`: **9 kelas = 9 class diagram**, nama method sama dengan class diagram: User, Activity, Documentation, Registration, Donation, DonationReceipt, Certificate, Feedback, Report.
- Halaman publik (UC-01..03): `index, about, activities, activity, donation, impact, register, login, logout`.
- Volunteer (UC-04, UC-05): `register_activity, my_activities, my_certificates, download_certificate, feedback_submit, donate, my_donations, download_receipt`.
- Admin (UC-06..09): `admin/activities, admin/volunteers, admin/donations, admin/proof, admin/reports, admin/index`.
- `includes/bootstrap.php` (session, CSRF, helper, layout), `includes/db.php` (PDO), `includes/dokumen.php` (pembuat sertifikat dan receipt).

## Tiga selisih spesifikasi yang diterapkan di aplikasi (belum ada di sequence)
1. UC-04: pendaftaran ditolak bila kegiatan sudah lewat (tanggal lewat atau status completed).
2. UC-02: setelah login kembali ke halaman asal (parameter `next`, hanya jalur internal yang diizinkan).
3. UC-03: tombol *Register as Volunteer* hanya tampil bila kegiatan belum lewat.

## Keputusan perilaku yang perlu diketahui
- **Kuota** = kapasitas dikurangi pendaftaran berstatus Approved dan Completed. Pending tidak menahan kursi. Kuota diperiksa saat mendaftar **dan** saat Approve.
- **Completed** hanya untuk pendaftaran Approved dengan attendance = present. Yang absent tetap Approved dan sertifikatnya ditolak.
- **Hapus kegiatan** yang sudah punya pendaftar meminta konfirmasi, lalu ikut menghapus pendaftaran, sertifikat, feedback, dokumentasi (aturan ini asumsi, belum divalidasi pengurus BIK).
- **Report.tambahDonasi**: donasi Verified dicatat ke tabel `report_donations`. Angka laporan dan Impact hanya menghitung donasi yang tercatat di sana. Tabel ini **tidak ada** di class diagram (persistensi kelas Report).
- Sertifikat dan receipt dibuat sebagai berkas **HTML** (cetak ke PDF dari browser), bukan PDF.
- Ukuran unggahan maksimal 2 MB (JPG/PNG/PDF untuk bukti transfer; JPG/PNG untuk dokumentasi). Tipe file dicek dari isi berkas, bukan ekstensi.
- Keamanan dasar: `password_hash`, token CSRF di semua POST, query berparameter (PDO), berkas bukti/sertifikat/receipt hanya bisa diunduh pemiliknya atau admin.
- `logout.php` bisa dipicu lewat GET (risiko CSRF kecil, belum diubah ke POST).

## Status pengujian
- Skrip uji `tests/test_flow.py` menjalankan **65 pemeriksaan** lintas UC-01..UC-09 lewat HTTP (alur utama, semua alur alternatif, hak akses, unduhan). **Hasil: 65 lulus, 0 gagal.**
- **Pengujian memakai SQLite**, bukan MySQL, karena MySQL tidak bisa dipasang di lingkungan Claude. Query ditulis standar dan memakai PDO, tetapi **`database.sql` (MySQL) belum pernah dijalankan**. Kemungkinan perbedaan kecil saat impor atau query di MySQL: cek saat pertama kali dicoba.
- Belum diuji: tampilan di browser sungguhan, perangkat seluler, dan unggahan berkas besar.
- Cara uji ulang: `php tests/make_sqlite.php /tmp/bik.db`, lalu `BIK_DSN=sqlite:/tmp/bik.db BIK_DB_USER= BIK_DB_PASS= php -S 127.0.0.1:8765 -t .`, lalu `python3 tests/test_flow.py`.

## Yang belum dikerjakan
- Sequence dan class diagram belum diperbarui untuk tiga selisih di atas (aplikasi sudah mengikuti spesifikasi, diagram belum).
- Skrip presentasi lama dan activity diagram (6 dari 9) belum disesuaikan dengan revisi dosen.
- Tabel `report_donations` perlu dijelaskan bila dosen menanyakan kelas Report.
