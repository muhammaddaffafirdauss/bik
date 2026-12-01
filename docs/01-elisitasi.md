# 01. Elisitasi Kebutuhan (pipeline Tahap 1 → MDI → TEO → Final)

> Daftar lengkap kebutuhan ada di berkas PDF pengguna (`W11_StudiKasusBIK.pdf`, versi revisi). Di sini hanya hasil dan aturan penyaringannya.

## Alur
| Tahap | Hasil |
|---|---|
| Tahap 1 (daftar awal) | 27 kebutuhan fungsional + 5 non-fungsional (NFR) |
| Tahap 2 MDI (Mandatory / Desirable / Inessential) | Inessential dibuang: fungsional **5, 25, 26, 27** dan NFR **5** |
| Tahap 3 TEO (Technical, Economic, Operational; nilai H/M/L) | Dibuang bila bernilai **L pada minimal 2 aspek**. Hanya fungsional **#24** yang gugur |
| Final | **22 fungsional + 4 NFR** |

## Pemetaan kebutuhan final → use case
| Use case | Nomor kebutuhan fungsional |
|---|---|
| UC-01 Registrasi dan UC-02 Login | #5 (login/registrasi akun) |
| UC-03 Lihat Kegiatan dan Informasi | 1–4 |
| UC-04 Ikuti dan Pantau Kegiatan | 6, 7, 8, 9, 13 |
| UC-05 Kirim dan Pantau Donasi | 10–12 |
| UC-06 Kelola Kegiatan | 14–15 |
| UC-07 Kelola Pendaftaran dan Kehadiran | 16–18 |
| UC-08 Verifikasi Donasi | 19–20 |
| UC-09 Lihat Laporan | 21–22 |

## Catatan dari pemeriksaan PDF pengguna (belum tentu sudah diperbaiki)
- Typo "Elitasi" dan "dam".
- Kontak BIK masih muncul di Tahap 3.
- Label "Admin" terpotong di tepi kanan diagram use case.
- Slide spesifikasi use case (6–9) dan slide diagram (14, 15) masih memakai versi lama dan perlu diperbarui sendiri oleh pengguna.
