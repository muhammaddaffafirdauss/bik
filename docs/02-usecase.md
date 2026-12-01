# 02. Use Case (maksimal 9, keputusan dosen)

## Aturan dosen
- Maksimal **9 use case**.
- **Registrasi dan Login dipisah.** Registrasi milik Guest. Semua tugas Volunteer dan Admin «include» Login.
- Sequence harus mengikuti success scenario spesifikasi. Class diagram mengikuti sequence (lihat 04 dan 05).

## Daftar use case
| ID | Nama | Aktor | Relasi |
|---|---|---|---|
| UC-01 | Registrasi | Guest | - |
| UC-02 | Login | Volunteer, Admin | Di-include oleh UC-04 s.d. UC-09 |
| UC-03 | Lihat Kegiatan dan Informasi | Guest, Volunteer | Publik, **tanpa** include Login |
| UC-04 | Ikuti dan Pantau Kegiatan | Volunteer | «include» UC-02 |
| UC-05 | Kirim dan Pantau Donasi | Volunteer (sebagai donor) | «include» UC-02 |
| UC-06 | Kelola Kegiatan | Admin | «include» UC-02 |
| UC-07 | Kelola Pendaftaran dan Kehadiran | Admin | «include» UC-02 |
| UC-08 | Verifikasi Donasi | Admin | «include» UC-02 |
| UC-09 | Lihat Laporan | Admin | «include» UC-02 |

## Keputusan notasi
- Panah «include» dari use case dasar ke yang di-include (garis putus-putus, kepala panah terbuka).
- Asosiasi aktor tanpa kepala panah. Aktor tidak harus terhubung ke semua use case.
- Tidak ada generalisasi Volunteer → Guest. Volunteer terhubung langsung ke UC-03.
- Guest menjadi Volunteer **hanya lewat UC-01** (role = volunteer, tanpa persetujuan admin). Persetujuan admin hanya untuk pendaftaran kegiatan (UC-07).
- Guest yang hanya ingin melihat kegiatan memakai UC-03 tanpa registrasi.

## Aturan bisnis
| Kode | Aturan |
|---|---|
| BR-01 | Mendaftar kegiatan, berdonasi, dan semua fitur Admin wajib login |
| BR-02 | Satu volunteer hanya boleh satu pendaftaran per kegiatan |
| BR-03 | Pendaftaran dibatasi kuota kegiatan |
| BR-04 | Alur status pendaftaran: Pending → Approved/Rejected → Completed |
| BR-05 | Sertifikat dan feedback hanya untuk pendaftaran berstatus Completed |
| BR-06 | Completed hanya bila volunteer hadir (present) |
| BR-07 | Donasi: Pending → Verified/Rejected. Receipt hanya bila Verified |
| BR-08 | Angka impact dihitung dari database, bukan ditulis manual |

Artefak (milik akun lama, privat): halaman use case https://claude.ai/artifact/5ik9ZNaCym6iHag16wJ7L4
