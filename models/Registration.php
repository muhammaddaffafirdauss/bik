<?php
class Registration {
    public static function cekPendaftaran(int $user_id, int $activity_id): ?array {   // UC-04: pendaftaran ganda
        return one('SELECT * FROM registrations WHERE user_id = ? AND activity_id = ?', [$user_id, $activity_id]);
    }
    public static function simpanPendaftaran(int $user_id, int $activity_id): int {   // UC-04 -> Pending
        q("INSERT INTO registrations (user_id,activity_id,registration_date,status) VALUES (?,?,?, 'pending')", [$user_id, $activity_id, today()]);
        return (int)db()->lastInsertId();
    }
    public static function cariById(int $id): ?array {
        return one('SELECT r.*, a.name AS activity_name, a.`date`, u.name AS user_name FROM registrations r
                    JOIN activities a ON a.activity_id = r.activity_id JOIN users u ON u.user_id = r.user_id WHERE r.registration_id = ?', [$id]);
    }
    public static function cariByUser(int $user_id): array {                           // UC-04 My Activities
        return all('SELECT r.*, a.name AS activity_name, a.`date`, a.`time`, a.location,
                    (SELECT COUNT(*) FROM certificates c WHERE c.registration_id = r.registration_id) AS punya_sertifikat,
                    (SELECT COUNT(*) FROM feedback f WHERE f.registration_id = r.registration_id) AS punya_feedback
                    FROM registrations r JOIN activities a ON a.activity_id = r.activity_id
                    WHERE r.user_id = ? ORDER BY a.`date` DESC', [$user_id]);
    }
    public static function cariByStatus(string $status): array {                       // UC-07
        return all('SELECT r.*, a.name AS activity_name, a.`date`, a.capacity, u.name AS user_name, u.email, u.phone
                    FROM registrations r JOIN activities a ON a.activity_id = r.activity_id JOIN users u ON u.user_id = r.user_id
                    WHERE r.status = ? ORDER BY r.registration_date ASC, r.registration_id ASC', [$status]);
    }
    public static function cariByKegiatan(int $activity_id): array {                   // UC-07 kehadiran
        return all("SELECT r.*, u.name AS user_name, u.email,
                    (SELECT COUNT(*) FROM certificates c WHERE c.registration_id = r.registration_id) AS punya_sertifikat
                    FROM registrations r JOIN users u ON u.user_id = r.user_id
                    WHERE r.activity_id = ? AND r.status IN ('approved','completed') ORDER BY u.name", [$activity_id]);
    }
    public static function ubahStatus(int $id, string $status): void {                 // UC-07
        q('UPDATE registrations SET status = ? WHERE registration_id = ?', [$status, $id]);
    }
    public static function ubahKehadiran(int $id, string $attendance): void {          // UC-07
        q('UPDATE registrations SET attendance = ? WHERE registration_id = ?', [$attendance, $id]);
    }
    /** Hanya pendaftaran Approved yang hadir (present) menjadi Completed (BR-06). */
    public static function selesaikanYangHadir(int $activity_id): int {                // UC-07
        return q("UPDATE registrations SET status = 'completed' WHERE activity_id = ? AND status = 'approved' AND attendance = 'present'", [$activity_id])->rowCount();
    }
    public static function cekCompletedDanHadir(int $id): bool {                       // UC-07 sebelum sertifikat
        return (int)val("SELECT COUNT(*) FROM registrations WHERE registration_id = ? AND status = 'completed' AND attendance = 'present'", [$id]) > 0;
    }
    public static function hitungPeserta(): int {                                      // UC-09
        return (int)val("SELECT COUNT(*) FROM registrations WHERE status IN ('approved','completed')");
    }
}
