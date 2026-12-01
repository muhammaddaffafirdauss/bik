<?php
class DonationReceipt {
    public static function buatReceipt(int $donation_id): int {                         // UC-08 untuk donasi Verified
        $d = Donation::cariById($donation_id);
        $nomor = sprintf('BIK-DON/%s/%03d', date('Y'), (int)val('SELECT COUNT(*) FROM donation_receipts') + 1);
        $file = 'receipt_' . $donation_id . '_' . bin2hex(random_bytes(4)) . '.html';
        file_put_contents(__DIR__ . '/../storage/receipts/' . $file,
            Dokumen::receipt($nomor, $d['user_name'], (int)$d['amount'], $d['payment_method'], $d['activity_name'] ?: 'Donasi umum BIK', $d['donation_date']));
        q('INSERT INTO donation_receipts (donation_id,receipt_number,issued_date,receipt_file) VALUES (?,?,?,?)', [$donation_id, $nomor, today(), $file]);
        return (int)db()->lastInsertId();
    }
    public static function ambilFile(int $donation_id, int $user_id): ?array {          // UC-05 hanya untuk pemilik dan status Verified
        return one("SELECT r.* FROM donation_receipts r JOIN donations d ON d.donation_id = r.donation_id
                    WHERE r.donation_id = ? AND d.user_id = ? AND d.status = 'verified'", [$donation_id, $user_id]);
    }
}
