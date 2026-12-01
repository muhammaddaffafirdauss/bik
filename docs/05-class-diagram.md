# 05. Class Diagram (satu diagram, 9 kelas)

Sumber: `uml5/spec.py` (`ENT`, `ERELS`) dan `uml5/model.py` (method diturunkan otomatis dari pesan sequence).

## Keputusan

- Dosen: class diagram **mengikuti sequence**, dan berjumlah **9 kelas** dalam satu diagram.
- **User** mencakup Volunteer dan Admin lewat atribut `role` (keputusan pengguna). Guest bukan kelas.
- 7 entitas database + **DonationReceipt** + **Report** = 9. Report tidak punya tabel inti (dihitung dari entitas lain); DonationReceipt belum ada di rancangan database awal.
- Skrip memeriksa: semua method di class diagram muncul di sequence, dan sebaliknya (0 selisih).

## Kelas, atribut, method

### User

Dipakai di: uc01, uc02, uc09

**Atribut:** `user_id: String`, `name: String`, `email: String`, `password: String`, `phone: String`, `role: String`

**Method:**
- `cekEmail(email)`
- `simpanAkun(data)`
- `cariAkun(email)`
- `cocokkanPassword(password)`
- `buatSesi(user_id, role)`
- `hitungVolunteer()`

### Activity

Dipakai di: uc03, uc04, uc05, uc06, uc07, uc09

**Atribut:** `activity_id: String`, `name: String`, `description: String`, `date: Date`, `time: Time`, `location: String`, `capacity: int`, `status: String`

**Method:**
- `cariSemua()`
- `cariById(activity_id)`
- `cekKuota(activity_id)`
- `cariProgramAktif()`
- `simpanKegiatan(data)`
- `hapusKegiatan(activity_id)`
- `tandaiSelesai(activity_id)`
- `hitungKegiatan()`

### Documentation

Dipakai di: uc03, uc06

**Atribut:** `documentation_id: String`, `activity_id: String`, `title: String`, `image: String`, `description: String`

**Method:**
- `cariByKegiatan(activity_id)`
- `simpanDokumentasi(activity_id, dokumentasi)`

### Registration

Dipakai di: uc04, uc07, uc09

**Atribut:** `registration_id: String`, `user_id: String`, `activity_id: String`, `registration_date: Date`, `status: String`, `attendance: String`

**Method:**
- `cekPendaftaran(user_id, activity_id)`
- `simpanPendaftaran(user_id, activity_id)`
- `cariByUser(user_id)`
- `cariByStatus(Pending)`
- `ubahStatus(registration_id, Rejected)`
- `ubahStatus(registration_id, Approved)`
- `ubahKehadiran(registration_id, attendance)`
- `selesaikanYangHadir(activity_id)`
- `cekCompletedDanHadir(registration_id)`
- `hitungPeserta()`

### Donation

Dipakai di: uc03, uc05, uc08, uc09

**Atribut:** `donation_id: String`, `user_id: String`, `activity_id: String`, `amount: int`, `payment_method: String`, `proof: String`, `status: String`, `donation_date: Date`

**Method:**
- `hitungTotalDonasi()`
- `simpanDonasi(data)`
- `cariByUser(user_id)`
- `cekStatus(donation_id)`
- `cariByStatus(Pending)`
- `cariById(donation_id)`
- `ubahStatus(donation_id, Verified)`
- `ubahStatus(donation_id, Rejected)`
- `hitungDonasiVerified()`

### DonationReceipt

Dipakai di: uc05, uc08

**Atribut:** `receipt_id: String`, `donation_id: String`, `receipt_number: String`, `issued_date: Date`, `receipt_file: String`

**Method:**
- `ambilFile(donation_id)`
- `buatReceipt(donation_id)`

### Certificate

Dipakai di: uc04, uc07

**Atribut:** `certificate_id: String`, `registration_id: String`, `certificate_number: String`, `issued_date: Date`, `certificate_file: String`

**Method:**
- `cariSertifikatCompleted(user_id)`
- `ambilFile(certificate_id)`
- `buatNomorSertifikat()`
- `simpanSertifikat(registration_id, nomor)`

### Feedback

Dipakai di: uc04, uc09

**Atribut:** `feedback_id: String`, `registration_id: String`, `rating: int`, `comment: String`, `suggestion: String`, `submitted_at: Date`

**Method:**
- `cekFeedback(registration_id)`
- `simpanFeedback(registration_id, data)`
- `ambilFeedbackDanRating()`

### Report

Dipakai di: uc08, uc09

**Atribut:** `totalVolunteer: int`, `totalKegiatan: int`, `kegiatanSelesai: int`, `totalDonasi: int`, `totalPeserta: int`, `rataRating: float`

**Method:**
- `tambahDonasi(donation_id)`
- `susunLaporan()`

## Relasi

| Dari | Mult | Ke | Mult | Label |
|---|---|---|---|---|
| User | 1 | Registration | 0..* | melakukan |
| Activity | 1 | Registration | 0..* | memiliki |
| User | 1 | Donation | 0..* | memberi |
| Activity | 1 | Donation | 0..* | menerima |
| Registration | 1 | Certificate | 0..1 | menghasilkan |
| Registration | 1 | Feedback | 0..1 | memiliki |
| Donation | 1 | DonationReceipt | 0..1 | menghasilkan |
| Activity | 1 | Documentation | 0..* | didokumentasikan |

Dependensi (garis putus-putus): Report → User, Report → Activity, Report → Donation, Report → Registration, Report → Feedback  (Report menghitung dari entitas lain).

## Pasangan sequence ↔ kelas

| Kelas | Dipakai di sequence |
|---|---|
| User | uc01, uc02, uc09 |
| Activity | uc03, uc04, uc05, uc06, uc07, uc09 |
| Documentation | uc03, uc06 |
| Registration | uc04, uc07, uc09 |
| Donation | uc03, uc05, uc08, uc09 |
| DonationReceipt | uc05, uc08 |
| Certificate | uc04, uc07 |
| Feedback | uc04, uc09 |
| Report | uc08, uc09 |

## Mermaid

```mermaid
classDiagram
    class User {
        -String user_id
        -String name
        -String email
        -String password
        -String phone
        -String role
        +cekEmail(email)
        +simpanAkun(data)
        +cariAkun(email)
        +cocokkanPassword(password)
        +buatSesi(user_id, role)
        +hitungVolunteer()
    }
    class Activity {
        -String activity_id
        -String name
        -String description
        -Date date
        -Time time
        -String location
        -int capacity
        -String status
        +cariSemua()
        +cariById(activity_id)
        +cekKuota(activity_id)
        +cariProgramAktif()
        +simpanKegiatan(data)
        +hapusKegiatan(activity_id)
        +tandaiSelesai(activity_id)
        +hitungKegiatan()
    }
    class Documentation {
        -String documentation_id
        -String activity_id
        -String title
        -String image
        -String description
        +cariByKegiatan(activity_id)
        +simpanDokumentasi(activity_id, dokumentasi)
    }
    class Registration {
        -String registration_id
        -String user_id
        -String activity_id
        -Date registration_date
        -String status
        -String attendance
        +cekPendaftaran(user_id, activity_id)
        +simpanPendaftaran(user_id, activity_id)
        +cariByUser(user_id)
        +cariByStatus(Pending)
        +ubahStatus(registration_id, Rejected)
        +ubahStatus(registration_id, Approved)
        +ubahKehadiran(registration_id, attendance)
        +selesaikanYangHadir(activity_id)
        +cekCompletedDanHadir(registration_id)
        +hitungPeserta()
    }
    class Donation {
        -String donation_id
        -String user_id
        -String activity_id
        -int amount
        -String payment_method
        -String proof
        -String status
        -Date donation_date
        +hitungTotalDonasi()
        +simpanDonasi(data)
        +cariByUser(user_id)
        +cekStatus(donation_id)
        +cariByStatus(Pending)
        +cariById(donation_id)
        +ubahStatus(donation_id, Verified)
        +ubahStatus(donation_id, Rejected)
        +hitungDonasiVerified()
    }
    class DonationReceipt {
        -String receipt_id
        -String donation_id
        -String receipt_number
        -Date issued_date
        -String receipt_file
        +ambilFile(donation_id)
        +buatReceipt(donation_id)
    }
    class Certificate {
        -String certificate_id
        -String registration_id
        -String certificate_number
        -Date issued_date
        -String certificate_file
        +cariSertifikatCompleted(user_id)
        +ambilFile(certificate_id)
        +buatNomorSertifikat()
        +simpanSertifikat(registration_id, nomor)
    }
    class Feedback {
        -String feedback_id
        -String registration_id
        -int rating
        -String comment
        -String suggestion
        -Date submitted_at
        +cekFeedback(registration_id)
        +simpanFeedback(registration_id, data)
        +ambilFeedbackDanRating()
    }
    class Report {
        -int totalVolunteer
        -int totalKegiatan
        -int kegiatanSelesai
        -int totalDonasi
        -int totalPeserta
        -float rataRating
        +tambahDonasi(donation_id)
        +susunLaporan()
    }
    User "1" --> "0..*" Registration : melakukan
    Activity "1" --> "0..*" Registration : memiliki
    User "1" --> "0..*" Donation : memberi
    Activity "1" --> "0..*" Donation : menerima
    Registration "1" --> "0..1" Certificate : menghasilkan
    Registration "1" --> "0..1" Feedback : memiliki
    Donation "1" --> "0..1" DonationReceipt : menghasilkan
    Activity "1" --> "0..*" Documentation : didokumentasikan
    Report ..> User : menghitung dari
    Report ..> Activity : menghitung dari
    Report ..> Donation : menghitung dari
    Report ..> Registration : menghitung dari
    Report ..> Feedback : menghitung dari
```
