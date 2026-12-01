# 03. Spesifikasi Use Case BIK (format tabel Actor | System)

Sumber: `uc9/gen2.py` (daftar `UCS`). Format mengikuti contoh dosen: tabel Item, tabel Success Scenario Actor|System, lalu alur alternatif.

> Catatan: teks *Trigger* ditulis Claude, bukan dari dosen. Aturan hapus kegiatan di UC-06 (konfirmasi bila sudah punya pendaftar) adalah **asumsi** yang belum divalidasi pengurus BIK.


## UC-01 Registrasi

- **Aktor:** Guest
- **Relasi:** -
- **Deskripsi:** Pengunjung membuat akun baru agar dapat mendaftar kegiatan dan berdonasi.
- **Prasyarat:** Pengunjung belum punya akun dan belum login.
- **Pascakondisi:** Akun tersimpan dengan role volunteer dan pengguna dapat login.

| No | Actor | System |
|---|---|---|
| 1 | Membuka halaman Register | Menampilkan form registrasi |
| 2 | Mengisi nama, email, password, dan telepon lalu menekan Submit | Memvalidasi data |
| 3 | - | Menyimpan akun dengan password terenkripsi, lalu menampilkan informasi bahwa registrasi berhasil |

**Alur alternatif:**

- Email sudah terdaftar: sistem menampilkan pesan dan meminta email lain.
- Ada kolom kosong: sistem menandai kolom yang harus diisi.

## UC-02 Login

- **Aktor:** Volunteer, Admin
- **Relasi:** Di-include oleh UC-04, UC-05, UC-06, UC-07, UC-08, dan UC-09
- **Deskripsi:** Pengguna masuk ke sistem dengan email dan password. Semua use case Volunteer dan Admin menjalankan Login lebih dulu bila sesi belum aktif.
- **Prasyarat:** Pengguna sudah punya akun dan belum login.
- **Pascakondisi:** Sesi aktif dan pengguna berada di dashboard sesuai role.

| No | Actor | System |
|---|---|---|
| 1 | Membuka halaman Login | Menampilkan form login |
| 2 | Mengisi email dan password lalu menekan Login | Memeriksa email dan password |
| 3 | - | Membuat sesi, lalu mengarahkan ke dashboard sesuai role atau kembali ke halaman asal |

**Alur alternatif:**

- Email atau password salah: sistem menampilkan pesan kesalahan.
- Ada kolom kosong: sistem menandai kolom yang harus diisi.
- Akun belum terdaftar: sistem menawarkan UC-01 Registrasi.

## UC-03 Lihat Kegiatan dan Informasi

- **Aktor:** Guest, Volunteer
- **Relasi:** -
- **Deskripsi:** Pengunjung dan volunteer melihat halaman publik: profil BIK, daftar dan detail kegiatan, dokumentasi, informasi donasi, dan laporan impact.
- **Prasyarat:** Tidak ada. Halaman ini terbuka untuk semua pengunjung.
- **Pascakondisi:** Informasi yang diminta tampil di layar.

| No | Actor | System |
|---|---|---|
| 1 | Membuka Home, About, atau halaman Activities | Menampilkan profil BIK atau daftar kegiatan (nama, tanggal, lokasi, kuota, status) |
| 2 | Memilih View Details pada satu kegiatan | Menampilkan detail kegiatan, dokumentasi, dan tombol Register as Volunteer bila kegiatan belum lewat |
| 3 | Membuka halaman Donation atau Impact | Menampilkan informasi donasi dan laporan impact yang dihitung dari database |

**Alur alternatif:**

- Belum ada kegiatan: sistem menampilkan pesan bahwa kegiatan belum tersedia.

## UC-04 Ikuti dan Pantau Kegiatan

- **Aktor:** Volunteer
- **Relasi:** «include» UC-02 Login
- **Deskripsi:** Volunteer mendaftar pada kegiatan, memantau status dan riwayatnya di My Activities, lalu setelah kegiatan selesai mengunduh e-certificate dan memberi feedback.
- **Prasyarat:** Volunteer sudah login (UC-02) dan kegiatan belum lewat. Sertifikat dan feedback hanya untuk pendaftaran berstatus Completed.
- **Pascakondisi:** Pendaftaran tersimpan dengan status Pending. Setelah Completed, sertifikat dapat diunduh dan feedback tersimpan.

| No | Actor | System |
|---|---|---|
| 1 | Menekan Register as Volunteer pada detail kegiatan | Menjalankan UC-02 Login bila belum login, lalu memeriksa kuota dan pendaftaran ganda |
| 2 | - | Menyimpan pendaftaran berstatus Pending dan menampilkan konfirmasi |
| 3 | Membuka My Activities | Menampilkan kegiatan beserta status Pending, Approved, Rejected, atau Completed, serta riwayat dan kehadiran |
| 4 | Membuka My Certificates lalu menekan Download E-Certificate | Menampilkan sertifikat untuk kegiatan Completed dan mengirim file sertifikat |
| 5 | Mengisi rating, komentar, dan saran lalu menekan Submit Feedback | Memeriksa status Completed dan feedback belum pernah dikirim, lalu menyimpan feedback |

**Alur alternatif:**

- Kuota penuh: sistem menampilkan pesan pendaftaran gagal.
- Sudah pernah mendaftar pada kegiatan yang sama: sistem menolak dan menampilkan pesan.
- Status belum Completed: tombol unduh dan form feedback tidak ditampilkan.
- Feedback sudah pernah dikirim untuk kegiatan itu: sistem menampilkan pesan dan tidak menyimpan ulang.

## UC-05 Kirim dan Pantau Donasi

- **Aktor:** Volunteer (sebagai donor)
- **Relasi:** «include» UC-02 Login
- **Deskripsi:** Donor memilih program, nominal, dan metode pembayaran, mengunggah bukti transfer, lalu memantau status donasi dan mengunduh receipt.
- **Prasyarat:** Donor sudah login (UC-02).
- **Pascakondisi:** Donasi tersimpan dengan status Pending. Receipt tersedia setelah donasi Verified.

| No | Actor | System |
|---|---|---|
| 1 | Membuka halaman Donation, lalu memilih program, nominal, dan metode pembayaran | Menampilkan form donasi |
| 2 | Mengunggah bukti transfer lalu menekan Submit Donation | Memvalidasi nominal dan file, lalu menyimpan donasi berstatus Pending |
| 3 | Membuka My Donations | Menampilkan riwayat dan status donasi (Pending, Verified, Rejected) |
| 4 | Menekan Download Receipt pada donasi Verified | Mengirim file donation receipt |

**Alur alternatif:**

- Nominal kosong atau file tidak sesuai tipe atau ukuran: sistem menampilkan pesan kesalahan dan kembali ke form.
- Donasi ditolak Admin: status menjadi Rejected dan receipt tidak tersedia.

## UC-06 Kelola Kegiatan

- **Aktor:** Admin
- **Relasi:** «include» UC-02 Login
- **Deskripsi:** Admin menambah, mengubah, dan menghapus data kegiatan, termasuk kapasitas, tanggal, lokasi, status, dan dokumentasi.
- **Prasyarat:** Admin sudah login (UC-02).
- **Pascakondisi:** Data kegiatan dan dokumentasi diperbarui dan tampil di halaman publik.

| No | Actor | System |
|---|---|---|
| 1 | Membuka menu Activities dan memilih tambah, ubah, atau hapus kegiatan | Menampilkan daftar kegiatan dan form yang sesuai |
| 2 | Mengisi nama, deskripsi, tanggal, lokasi, kapasitas, status, dan dokumentasi lalu menyimpan | Memvalidasi data, lalu menambah, memperbarui, atau menghapus data kegiatan |
| 3 | - | Menampilkan hasil perubahan di halaman publik |

**Alur alternatif:**

- Data tidak lengkap: sistem menampilkan pesan kesalahan.
- Menghapus kegiatan yang sudah punya pendaftar: sistem meminta konfirmasi. Aturan ini asumsi dan perlu divalidasi dengan pengurus BIK.

## UC-07 Kelola Pendaftaran dan Kehadiran

- **Aktor:** Admin
- **Relasi:** «include» UC-02 Login
- **Deskripsi:** Admin menyetujui atau menolak pendaftaran, mencatat kehadiran, menandai kegiatan selesai, dan menerbitkan e-certificate.
- **Prasyarat:** Admin sudah login (UC-02) dan ada pendaftaran volunteer.
- **Pascakondisi:** Status pendaftaran diperbarui. Volunteer yang hadir menjadi Completed dan menerima sertifikat.

| No | Actor | System |
|---|---|---|
| 1 | Membuka menu Volunteers dan memilih pendaftaran berstatus Pending | Menampilkan data volunteer dan kegiatan yang didaftar |
| 2 | Menekan Approve atau Reject | Memperbarui status pendaftaran menjadi Approved atau Rejected |
| 3 | Setelah kegiatan, mengisi attendance (present atau absent) lalu menandai kegiatan selesai | Menyimpan attendance dan mengubah status volunteer yang hadir menjadi Completed |
| 4 | Menekan Terbitkan Sertifikat untuk volunteer Completed | Membuat nomor sertifikat dan menyimpan e-certificate |

**Alur alternatif:**

- Kuota penuh saat Approve: sistem menolak dan menampilkan pesan.
- Volunteer berstatus absent: status tidak menjadi Completed dan sertifikat tidak dapat diterbitkan.

## UC-08 Verifikasi Donasi

- **Aktor:** Admin
- **Relasi:** «include» UC-02 Login
- **Deskripsi:** Admin memeriksa bukti transfer, lalu memverifikasi atau menolak donasi. Donasi yang diverifikasi mendapat donation receipt.
- **Prasyarat:** Admin sudah login (UC-02) dan ada donasi berstatus Pending.
- **Pascakondisi:** Donasi berstatus Verified atau Rejected. Receipt tersedia untuk donasi Verified.

| No | Actor | System |
|---|---|---|
| 1 | Membuka menu Donations dan memilih donasi Pending | Menampilkan detail donasi dan bukti transfer |
| 2 | Memeriksa bukti lalu menekan Verify atau Reject | Memperbarui status donasi menjadi Verified atau Rejected |
| 3 | - | Untuk donasi Verified, menyediakan donation receipt dan menghitung donasi ke laporan |

**Alur alternatif:**

- Bukti tidak sesuai nominal atau tidak terbaca: Admin menekan Reject dan donor melihat status Rejected.

## UC-09 Lihat Laporan

- **Aktor:** Admin
- **Relasi:** «include» UC-02 Login
- **Deskripsi:** Admin melihat angka ringkasan sistem dan masukan volunteer. Angka diambil dari database dengan query, bukan ditulis manual.
- **Prasyarat:** Admin sudah login (UC-02).
- **Pascakondisi:** Laporan dan feedback tampil di layar.

| No | Actor | System |
|---|---|---|
| 1 | Membuka menu Reports atau Feedback | Menjalankan query ke database |
| 2 | - | Menampilkan total volunteer, kegiatan, donasi, peserta, kegiatan selesai, serta feedback dan rating |

**Alur alternatif:**

- Data masih kosong: sistem menampilkan angka 0 dan pesan belum ada data.
