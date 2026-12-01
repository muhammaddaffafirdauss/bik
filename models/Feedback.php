<?php
class Feedback {
    public static function cekFeedback(int $registration_id): bool {                   // UC-04
        return (int)val('SELECT COUNT(*) FROM feedback WHERE registration_id = ?', [$registration_id]) > 0;
    }
    public static function simpanFeedback(int $registration_id, array $d): int {       // UC-04
        q('INSERT INTO feedback (registration_id,rating,comment,suggestion,submitted_at) VALUES (?,?,?,?,?)',
          [$registration_id, (int)$d['rating'], trim($d['comment'] ?? ''), trim($d['suggestion'] ?? ''), now()]);
        return (int)db()->lastInsertId();
    }
    public static function ambilFeedbackDanRating(): array {                           // UC-09
        $daftar = all('SELECT f.*, u.name AS user_name, a.name AS activity_name FROM feedback f
                       JOIN registrations r ON r.registration_id = f.registration_id
                       JOIN users u ON u.user_id = r.user_id JOIN activities a ON a.activity_id = r.activity_id
                       ORDER BY f.feedback_id DESC');
        $rata = val('SELECT AVG(rating) FROM feedback');
        return ['daftar' => $daftar, 'jumlah' => count($daftar), 'rata' => $rata === null ? 0.0 : round((float)$rata, 1)];
    }
}
