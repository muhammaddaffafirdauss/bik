<?php
class Activity {
    private const AKTIF = "('approved','completed')";
    /** Daftar kegiatan beserta jumlah peserta yang sudah diterima (UC-03, UC-06). */
    public static function cariSemua(): array {
        return all("SELECT a.*, (SELECT COUNT(*) FROM registrations r WHERE r.activity_id = a.activity_id AND r.status IN " . self::AKTIF . ") AS terisi
                    FROM activities a ORDER BY a.`date` ASC, a.`time` ASC");
    }
    public static function cariById(int $id): ?array {
        return one("SELECT a.*, (SELECT COUNT(*) FROM registrations r WHERE r.activity_id = a.activity_id AND r.status IN " . self::AKTIF . ") AS terisi
                    FROM activities a WHERE a.activity_id = ?", [$id]);
    }
    /** Kegiatan dianggap lewat bila tanggalnya sudah lewat atau statusnya completed (UC-03, UC-04). */
    public static function belumLewat(array $a): bool {
        return $a['status'] !== 'completed' && $a['date'] >= today();
    }
    /** Sisa kuota = kapasitas dikurangi peserta berstatus Approved atau Completed (UC-04, UC-07). */
    public static function cekKuota(int $id): int {
        $a = self::cariById($id);
        return $a ? max(0, (int)$a['capacity'] - (int)$a['terisi']) : 0;
    }
    public static function cariProgramAktif(): array {                    // UC-05
        return all("SELECT activity_id, name, `date` FROM activities WHERE status <> 'completed' ORDER BY `date` ASC");
    }
    public static function simpanKegiatan(array $d, ?int $id = null): int { // UC-06 tambah / ubah
        $p = [trim($d['name']), trim($d['description']), $d['date'], $d['time'], trim($d['location']), (int)$d['capacity'], $d['status']];
        if ($id) {
            q('UPDATE activities SET name=?, description=?, `date`=?, `time`=?, location=?, capacity=?, status=? WHERE activity_id=?', array_merge($p, [$id]));
            return $id;
        }
        q('INSERT INTO activities (name,description,`date`,`time`,location,capacity,status) VALUES (?,?,?,?,?,?,?)', $p);
        return (int)db()->lastInsertId();
    }
    public static function jumlahPendaftar(int $id): int {
        return (int)val('SELECT COUNT(*) FROM registrations WHERE activity_id = ?', [$id]);
    }
    public static function hapusKegiatan(int $id): void {                 // UC-06 (cascade ke pendaftaran, sertifikat, feedback, dokumentasi)
        q('DELETE FROM activities WHERE activity_id = ?', [$id]);
    }
    public static function tandaiSelesai(int $id): void {                 // UC-07
        q("UPDATE activities SET status = 'completed' WHERE activity_id = ?", [$id]);
    }
    public static function hitungKegiatan(): array {                      // UC-09
        return ['total' => (int)val('SELECT COUNT(*) FROM activities'),
                'selesai' => (int)val("SELECT COUNT(*) FROM activities WHERE status = 'completed'")];
    }
}
