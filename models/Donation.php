<?php
class Donation {
    public static function simpanDonasi(array $d): int {                               // UC-05 -> Pending
        q("INSERT INTO donations (user_id,activity_id,amount,payment_method,proof,status,donation_date) VALUES (?,?,?,?,?, 'pending', ?)",
          [$d['user_id'], $d['activity_id'] ?: null, (int)$d['amount'], $d['payment_method'], $d['proof'], today()]);
        return (int)db()->lastInsertId();
    }
    public static function cariByUser(int $user_id): array {                           // UC-05 My Donations
        return all('SELECT d.*, a.name AS activity_name, (SELECT COUNT(*) FROM donation_receipts r WHERE r.donation_id = d.donation_id) AS punya_receipt
                    FROM donations d LEFT JOIN activities a ON a.activity_id = d.activity_id
                    WHERE d.user_id = ? ORDER BY d.donation_id DESC', [$user_id]);
    }
    public static function cekStatus(int $id, int $user_id = 0): ?string {             // UC-05 (pemilik donasi)
        return $user_id
            ? val('SELECT status FROM donations WHERE donation_id = ? AND user_id = ?', [$id, $user_id])
            : val('SELECT status FROM donations WHERE donation_id = ?', [$id]);
    }
    public static function cariByStatus(string $status): array {                       // UC-08
        return all('SELECT d.*, u.name AS user_name, u.email, a.name AS activity_name FROM donations d
                    JOIN users u ON u.user_id = d.user_id LEFT JOIN activities a ON a.activity_id = d.activity_id
                    WHERE d.status = ? ORDER BY d.donation_id ASC', [$status]);
    }
    public static function cariById(int $id): ?array {                                 // UC-08
        return one('SELECT d.*, u.name AS user_name, u.email, a.name AS activity_name FROM donations d
                    JOIN users u ON u.user_id = d.user_id LEFT JOIN activities a ON a.activity_id = d.activity_id
                    WHERE d.donation_id = ?', [$id]);
    }
    public static function ubahStatus(int $id, string $status): void {                 // UC-08
        q('UPDATE donations SET status = ? WHERE donation_id = ?', [$status, $id]);
    }
    /** Total donasi Verified yang sudah masuk laporan (UC-03 Impact, BR-08). */
    public static function hitungTotalDonasi(): int {
        return (int)val("SELECT COALESCE(SUM(d.amount),0) FROM donations d JOIN report_donations r ON r.donation_id = d.donation_id WHERE d.status = 'verified'");
    }
    public static function hitungDonasiVerified(): array {                             // UC-09
        $r = one("SELECT COUNT(*) AS jumlah, COALESCE(SUM(d.amount),0) AS total FROM donations d JOIN report_donations r ON r.donation_id = d.donation_id WHERE d.status = 'verified'");
        return ['jumlah' => (int)$r['jumlah'], 'total' => (int)$r['total']];
    }
}
