# 04. Sequence Diagram (9 buah, satu per use case)

Sumber: `uml5/spec.py` (Mermaid). Dibuat dari **success scenario** dan **alur alternatif** pada spesifikasi use case (revisi dosen).

## Aturan penyusunan

- Lifeline: Aktor, **Sistem**, dan kelas domain (nama kelas = nama di class diagram). Tanpa Halaman/Controller.
- Pesan solid dari Sistem ke sebuah kelas = **method kelas itu**.
- Pesan putus-putus ke aktor = tampilan UI (bukan method kelas). Pesan putus-putus antar kelas = nilai kembalian.
- `alt` = alur alternatif spesifikasi. `opt` + catatan "include UC-02 Login" hanya di UC-04 (UC lain menganggap login sebagai prasyarat).
- UC-02: `buatSesi` dipindah ke kelas **User** (bukan Sistem) supaya Login punya pasangan di class diagram.

## Kelas yang dipakai tiap sequence

| Sequence | Kelas di lifeline |
|---|---|
| UC-01 Registrasi | User |
| UC-02 Login | User |
| UC-03 Lihat Kegiatan dan Informasi | Activity, Documentation, Donation |
| UC-04 Ikuti dan Pantau Kegiatan | Activity, Registration, Certificate, Feedback |
| UC-05 Kirim dan Pantau Donasi | Activity, Donation, DonationReceipt |
| UC-06 Kelola Kegiatan | Activity, Documentation |
| UC-07 Kelola Pendaftaran dan Kehadiran | Activity, Registration, Certificate |
| UC-08 Verifikasi Donasi | Donation, DonationReceipt, Report |
| UC-09 Lihat Laporan | Report, User, Activity, Donation, Registration, Feedback |

## UC-01 Registrasi

```mermaid
sequenceDiagram
    autonumber
    actor G as Guest
    participant S as Sistem
    participant U as User
    G->>S: bukaHalamanRegister()
    S-->>G: tampilkanFormRegistrasi()
    G->>S: isiDanSubmit(nama, email, password, telepon)
    S->>S: validasiData(data)
    alt Ada kolom kosong
        S-->>G: tandaiKolomKosong()
    else Data lengkap
        S->>U: cekEmail(email)
        U-->>S: hasil cek email
        alt Email sudah terdaftar
            S-->>G: tampilkanPesanEmailTerdaftar()
        else Email belum terdaftar
            S->>U: simpanAkun(data)
            U-->>S: user_id
            S-->>G: tampilkanInfoRegistrasiBerhasil()
        end
    end
```

## UC-02 Login

```mermaid
sequenceDiagram
    autonumber
    actor P as Volunteer / Admin
    participant S as Sistem
    participant U as User
    P->>S: bukaHalamanLogin()
    S-->>P: tampilkanFormLogin()
    P->>S: isiDanLogin(email, password)
    S->>S: validasiKolom(email, password)
    alt Ada kolom kosong
        S-->>P: tandaiKolomKosong()
    else Kolom lengkap
        S->>U: cariAkun(email)
        U-->>S: data akun
        alt Akun belum terdaftar
            S-->>P: tampilkanTawaranRegistrasi()
        else Akun ditemukan
            S->>U: cocokkanPassword(password)
            U-->>S: hasil pencocokan
            alt Email atau password salah
                S-->>P: tampilkanPesanLoginGagal()
            else Cocok
                S->>U: buatSesi(user_id, role)
                U-->>S: sesi dibuat
                S-->>P: tampilkanDashboard(role)
            end
        end
    end
```

## UC-03 Lihat Kegiatan dan Informasi

```mermaid
sequenceDiagram
    autonumber
    actor P as Guest / Volunteer
    participant S as Sistem
    participant A as Activity
    participant D as Documentation
    participant N as Donation
    P->>S: bukaHalaman(Home, About, Activities)
    S->>A: cariSemua()
    A-->>S: daftar kegiatan
    alt Belum ada kegiatan
        S-->>P: tampilkanPesanBelumAdaKegiatan()
    else Kegiatan tersedia
        S-->>P: tampilkanDaftarKegiatan()
    end
    P->>S: pilihViewDetails(activity_id)
    S->>A: cariById(activity_id)
    A-->>S: detail kegiatan
    S->>D: cariByKegiatan(activity_id)
    D-->>S: dokumentasi
    S-->>P: tampilkanDetailKegiatan()
    P->>S: bukaHalaman(Donation, Impact)
    S->>N: hitungTotalDonasi()
    N-->>S: total donasi
    S-->>P: tampilkanInfoDonasiDanImpact()
```

## UC-04 Ikuti dan Pantau Kegiatan

```mermaid
sequenceDiagram
    autonumber
    actor V as Volunteer
    participant S as Sistem
    participant A as Activity
    participant R as Registration
    participant C as Certificate
    participant F as Feedback
    V->>S: tekanRegisterAsVolunteer(activity_id)
    opt Belum login
        Note over V,S: include UC-02 Login
    end
    S->>A: cekKuota(activity_id)
    A-->>S: sisa kuota
    S->>R: cekPendaftaran(user_id, activity_id)
    R-->>S: hasil cek
    alt Kuota penuh
        S-->>V: tampilkanPesanKuotaPenuh()
    else Sudah pernah mendaftar
        S-->>V: tampilkanPesanSudahTerdaftar()
    else Kuota tersedia
        S->>R: simpanPendaftaran(user_id, activity_id)
        R-->>S: registration_id berstatus Pending
        S-->>V: tampilkanKonfirmasiPendaftaran()
    end
    V->>S: bukaMyActivities()
    S->>R: cariByUser(user_id)
    R-->>S: pendaftaran, status, kehadiran
    S-->>V: tampilkanStatusKegiatan()
    V->>S: bukaMyCertificates()
    S->>C: cariSertifikatCompleted(user_id)
    C-->>S: daftar sertifikat
    alt Status belum Completed
        S-->>V: sembunyikanUnduhDanFeedback()
    else Status Completed
        S-->>V: tampilkanSertifikat()
        V->>S: tekanDownloadECertificate(certificate_id)
        S->>C: ambilFile(certificate_id)
        C-->>S: file sertifikat
        S-->>V: kirimFileSertifikat()
        V->>S: isiDanSubmitFeedback(rating, komentar, saran)
        S->>F: cekFeedback(registration_id)
        F-->>S: hasil cek
        alt Feedback sudah pernah dikirim
            S-->>V: tampilkanPesanFeedbackSudahAda()
        else Feedback belum pernah dikirim
            S->>F: simpanFeedback(registration_id, data)
            F-->>S: feedback_id
            S-->>V: tampilkanKonfirmasiFeedback()
        end
    end
```

## UC-05 Kirim dan Pantau Donasi

```mermaid
sequenceDiagram
    autonumber
    actor V as Volunteer (donor)
    participant S as Sistem
    participant A as Activity
    participant N as Donation
    participant E as DonationReceipt
    V->>S: bukaHalamanDonation()
    S->>A: cariProgramAktif()
    A-->>S: daftar program
    S-->>V: tampilkanFormDonasi()
    V->>S: pilihDanKirimDonasi(activity_id, amount, metode, bukti)
    S->>S: validasiNominalDanFile(data)
    alt Nominal kosong atau file tidak sesuai
        S-->>V: tampilkanPesanKesalahan()
    else Data valid
        S->>N: simpanDonasi(data)
        N-->>S: donation_id berstatus Pending
        S-->>V: tampilkanKonfirmasiDonasi()
    end
    V->>S: bukaMyDonations()
    S->>N: cariByUser(user_id)
    N-->>S: daftar donasi dan status
    S-->>V: tampilkanRiwayatDonasi()
    V->>S: tekanDownloadReceipt(donation_id)
    S->>N: cekStatus(donation_id)
    N-->>S: status donasi
    alt Status Verified
        S->>E: ambilFile(donation_id)
        E-->>S: file receipt
        S-->>V: kirimFileReceipt()
    else Status Rejected atau Pending
        S-->>V: tampilkanReceiptTidakTersedia()
    end
```

## UC-06 Kelola Kegiatan

```mermaid
sequenceDiagram
    autonumber
    actor M as Admin
    participant S as Sistem
    participant K as Activity
    participant D as Documentation
    M->>S: bukaMenuActivities()
    S->>K: cariSemua()
    K-->>S: daftar kegiatan
    S-->>M: tampilkanDaftarDanForm()
    M->>S: isiDataDanSimpan(aksi, data)
    S->>S: validasiData(data)
    alt Data tidak lengkap
        S-->>M: tampilkanPesanKesalahan()
    else Data valid
        alt Tambah atau ubah
            S->>K: simpanKegiatan(data)
            K-->>S: activity_id
            S->>D: simpanDokumentasi(activity_id, dokumentasi)
            D-->>S: OK
            S-->>M: tampilkanHasilPerubahan()
        else Hapus kegiatan tanpa pendaftar
            S->>K: hapusKegiatan(activity_id)
            K-->>S: OK
            S-->>M: tampilkanHasilPerubahan()
        else Hapus kegiatan yang sudah punya pendaftar
            S-->>M: mintaKonfirmasiHapus()
        end
    end
```

## UC-07 Kelola Pendaftaran dan Kehadiran

```mermaid
sequenceDiagram
    autonumber
    actor M as Admin
    participant S as Sistem
    participant K as Activity
    participant R as Registration
    participant C as Certificate
    M->>S: bukaMenuVolunteers()
    S->>R: cariByStatus(Pending)
    R-->>S: daftar pendaftaran
    S-->>M: tampilkanDataPendaftaran()
    M->>S: tekanApproveAtauReject(registration_id, keputusan)
    alt Reject
        S->>R: ubahStatus(registration_id, Rejected)
        R-->>S: OK
        S-->>M: tampilkanHasilKeputusan()
    else Approve
        S->>K: cekKuota(activity_id)
        K-->>S: sisa kuota
        alt Kuota penuh
            S-->>M: tampilkanPesanKuotaPenuh()
        else Kuota tersedia
            S->>R: ubahStatus(registration_id, Approved)
            R-->>S: OK
            S-->>M: tampilkanHasilKeputusan()
        end
    end
    M->>S: isiAttendanceDanTandaiSelesai(activity_id, attendance)
    S->>R: ubahKehadiran(registration_id, attendance)
    R-->>S: OK
    S->>K: tandaiSelesai(activity_id)
    K-->>S: OK
    S->>R: selesaikanYangHadir(activity_id)
    R-->>S: jumlah Completed
    S-->>M: tampilkanKegiatanSelesai()
    M->>S: tekanTerbitkanSertifikat(registration_id)
    S->>R: cekCompletedDanHadir(registration_id)
    R-->>S: hasil cek
    alt Status Completed dan hadir
        S->>C: buatNomorSertifikat()
        C-->>S: nomor sertifikat
        S->>C: simpanSertifikat(registration_id, nomor)
        C-->>S: certificate_id
        S-->>M: tampilkanSertifikatDiterbitkan()
    else Absent atau belum Completed
        S-->>M: tampilkanPesanTidakBisaTerbit()
    end
```

## UC-08 Verifikasi Donasi

```mermaid
sequenceDiagram
    autonumber
    actor M as Admin
    participant S as Sistem
    participant N as Donation
    participant E as DonationReceipt
    participant L as Report
    M->>S: bukaMenuDonations()
    S->>N: cariByStatus(Pending)
    N-->>S: daftar donasi
    S-->>M: tampilkanDaftarDonasi()
    M->>S: pilihDonasi(donation_id)
    S->>N: cariById(donation_id)
    N-->>S: detail dan bukti transfer
    S-->>M: tampilkanDetailDanBukti()
    M->>S: tekanVerifyAtauReject(donation_id, keputusan)
    alt Verify
        S->>N: ubahStatus(donation_id, Verified)
        N-->>S: OK
        S->>E: buatReceipt(donation_id)
        E-->>S: file receipt
        S->>L: tambahDonasi(donation_id)
        L-->>S: OK
        S-->>M: tampilkanDonasiVerified()
    else Reject (bukti tidak sesuai)
        S->>N: ubahStatus(donation_id, Rejected)
        N-->>S: OK
        S-->>M: tampilkanDonasiRejected()
    end
```

## UC-09 Lihat Laporan

```mermaid
sequenceDiagram
    autonumber
    actor M as Admin
    participant S as Sistem
    participant L as Report
    participant U as User
    participant K as Activity
    participant N as Donation
    participant R as Registration
    participant F as Feedback
    M->>S: bukaMenuReportsAtauFeedback()
    S->>L: susunLaporan()
    L->>U: hitungVolunteer()
    U-->>L: total volunteer
    L->>K: hitungKegiatan()
    K-->>L: total dan selesai
    L->>N: hitungDonasiVerified()
    N-->>L: total donasi
    L->>R: hitungPeserta()
    R-->>L: total peserta
    L->>F: ambilFeedbackDanRating()
    F-->>L: feedback dan rating
    L-->>S: ringkasan laporan
    alt Data masih kosong
        S-->>M: tampilkanAngkaNolDanPesan()
    else Data tersedia
        S-->>M: tampilkanLaporanDanFeedback()
    end
```
