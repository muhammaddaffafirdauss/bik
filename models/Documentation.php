<?php
class Documentation {
    public static function cariByKegiatan(int $activity_id): array {      // UC-03
        return all('SELECT * FROM documentation WHERE activity_id = ? ORDER BY documentation_id', [$activity_id]);
    }
    public static function simpanDokumentasi(int $activity_id, string $title, ?string $description, string $image = ''): int { // UC-06
        q('INSERT INTO documentation (activity_id,title,image,description) VALUES (?,?,?,?)', [$activity_id, $title, $image, $description]);
        return (int)db()->lastInsertId();
    }
}
