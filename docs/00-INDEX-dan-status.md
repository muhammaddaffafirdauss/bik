# Proyek Bloom in Kindness (BIK): ringkasan dan status

Tempel berkas ini (dan berkas 01–06) ke percakapan baru agar tidak mulai dari nol.

## Siapa dan apa
Mahasiswa Indonesia (mata kuliah **Konsep dan Perancangan Basis Data SIF-B**), proyek kelompok: sistem informasi web untuk kegiatan sosial, volunteer, dan donasi. Bahasa kerja: **Bahasa Indonesia**. Pengguna ingin penjelasan ringkas dan jawaban yang siap dipakai di depan dosen. Kalau ada keputusan yang meragukan, **tanya dulu** sebelum membangun.

## Status per tahap
| # | Tahap | Status | Berkas |
|---|---|---|---|
| 1 | Elisitasi kebutuhan | Selesai (22 fungsional + 4 NFR) | 01 |
| 2 | Use case (9) | Selesai | 02 |
| 3 | Spesifikasi use case (format Actor/System) | Selesai | 03 |
| 4 | Sequence diagram (9, dari success scenario) | Selesai, sesuai revisi dosen | 04 |
| 5 | Class diagram (1 diagram, 9 kelas) | Selesai, sesuai revisi dosen | 05 |
| 6 | Aplikasi PHP + MySQL | Ditulis dan lulus 65/65 uji otomatis **di SQLite**. MySQL belum dicoba | 06 |
| 7 | Activity diagram | **Tertinggal**: baru 6 dari 9 UC (UC-03, 06, 09 belum) dan belum diperiksa terhadap revisi dosen | - |
| 8 | Skrip presentasi | **Basi**: masih membahas 7 sequence dan 6 kelas | - |

## Revisi dosen (terbaru, mengikat)
1. Maksimal 9 use case. Registrasi dan Login terpisah. Semua tugas Volunteer dan Admin include Login.
2. **Sequence mengikuti success scenario spesifikasi use case**, total 9.
3. **Class diagram mengikuti sequence**, satu diagram, 9 kelas. User mencakup Volunteer dan Admin.

## Keputusan yang sudah diambil
- 9 kelas: User, Activity, Documentation, Registration, Donation, **DonationReceipt**, Certificate, Feedback, **Report**. Dua yang dicetak tebal ditambahkan agar genap 9 dan karena muncul di sequence (UC-05/08/09). Belum ada sebagai tabel di rancangan database awal; Report dihitung dari entitas lain.
- Lifeline sequence: Aktor, **Sistem**, dan kelas domain (tanpa Halaman/Controller). Method kelas diturunkan otomatis dari pesan sequence (0 selisih).
- `buatSesi` (Login) ada di kelas User.
- Teknologi aplikasi: PHP + MySQL (XAMPP).

## Hal terbuka
- Tiga selisih kecil sequence dan spesifikasi (UC-04 kegiatan belum lewat, UC-02 kembali ke halaman asal, UC-03 tombol Register bila belum lewat): **sudah ada di aplikasi, belum di sequence**. Tanyakan apakah sequence dan spesifikasi mau disamakan.
- Aturan hapus kegiatan di UC-06 adalah asumsi, perlu divalidasi pengurus BIK.
- Teks Trigger di spesifikasi ditulis Claude, perlu diperiksa pengguna.
- Berkas draw.io (sequence dan class) **belum pernah dibuka di aplikasi draw.io** oleh Claude; tata letak mungkin perlu dirapikan. Class diagram draw.io pernah rusak (teks bertumpuk) dan sudah diperbaiki.
- Slide PDF pengguna (spek use case, diagram) masih versi lama dan perlu diperbarui sendiri.

## Langkah berikutnya yang disarankan
1. Pengguna menjalankan aplikasi di XAMPP dan melapor bila ada galat (terutama impor `database.sql`).
2. Perbarui sequence, spesifikasi, dan class agar sama dengan tiga selisih di aplikasi (atau hapus selisihnya dari aplikasi).
3. Perbarui skrip presentasi ke 9 sequence + 1 class diagram 9 kelas, plus jawaban "kenapa Report dan DonationReceipt ada".
4. Lengkapi activity diagram menjadi 9 (swimlane Aktor | Sistem).

## Artefak lama (privat milik akun sebelumnya, akun lain TIDAK bisa membukanya)
- Halaman Diagram UML (sequence dan class 9 kelas, terbaru): https://claude.ai/artifact/D8UnJbifsTndtgPp3Qjjfh
- Use case: https://claude.ai/artifact/5ik9ZNaCym6iHag16wJ7L4
- Spesifikasi use case (doc): https://claude.ai/artifact/5TfQzVV3JM8NexUS1yZniy
- Analisis kebutuhan (doc): https://claude.ai/artifact/HZ7fuVmLzGSMe9dtuEMBVR
- Skrip lama (basi): https://claude.ai/artifact/1n2kBjjzH39YmoB91GszoL dan https://claude.ai/artifact/E3Qdq4xve4g65GAqPhMx3w

Berkas 03, 04, 05 memuat isi lengkapnya, jadi tidak bergantung pada tautan di atas.

## Prompt pembuka untuk akun baru
> Saya melanjutkan proyek BIK. Baca berkas 00 sampai 06 yang saya lampirkan. Status dan keputusan sudah ada di sana, jadi jangan tanya ulang. Lanjutkan dari "Langkah berikutnya yang disarankan" nomor ___.
