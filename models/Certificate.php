<?php
class Certificate {
    public static function cariSertifikatCompleted(int $user_id): array {              // UC-04 My Certificates
        return all("SELECT c.*, a.name AS activity_name, a.`date`, r.registration_id
                    FROM certificates c JOIN registrations r ON r.registration_id = c.registration_id
                    JOIN activities a ON a.activity_id = r.activity_id
                    WHERE r.user_id = ? AND r.status = 'completed' ORDER BY c.certificate_id DESC", [$user_id]);
    }
    public static function ambilFile(int $certificate_id, int $user_id): ?array {      // UC-04 (milik pengguna)
        return one("SELECT c.* FROM certificates c JOIN registrations r ON r.registration_id = c.registration_id
                    WHERE c.certificate_id = ? AND r.user_id = ? AND r.status = 'completed'", [$certificate_id, $user_id]);
    }
    public static function buatNomorSertifikat(): string {                              // UC-07
        $n = (int)val('SELECT COUNT(*) FROM certificates') + 1;
        return sprintf('BIK/%s/%03d', date('Y'), $n);
    }
    public static function simpanSertifikat(int $registration_id, string $nomor): int { // UC-07
        $reg = Registration::cariById($registration_id);
        $file = 'cert_' . $registration_id . '_' . bin2hex(random_bytes(4)) . '.html';
        $html = Dokumen::sertifikat($nomor, $reg['user_name'], $reg['activity_name'], $reg['date']);
        file_put_contents(__DIR__ . '/../storage/certificates/' . $file, $html);
        q('INSERT INTO certificates (registration_id,certificate_number,issued_date,certificate_file) VALUES (?,?,?,?)', [$registration_id, $nomor, today(), $file]);
        return (int)db()->lastInsertId();
    }
    public static function cekSudahAda(int $registration_id): bool {
        return (int)val('SELECT COUNT(*) FROM certificates WHERE registration_id = ?', [$registration_id]) > 0;
    }
}
