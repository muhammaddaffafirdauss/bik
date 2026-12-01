<?php
/** Report: ringkasan impact. Angkanya selalu dihitung dari database, tidak ditulis manual (BR-08). */
class Report {
    public static function tambahDonasi(int $donation_id): void {                       // UC-08: donasi Verified masuk laporan
        if (Donation::cekStatus($donation_id) !== 'verified') return;
        if ((int)val('SELECT COUNT(*) FROM report_donations WHERE donation_id = ?', [$donation_id]) === 0)
            q('INSERT INTO report_donations (donation_id,added_at) VALUES (?,?)', [$donation_id, now()]);
    }
    public static function susunLaporan(): array {                                      // UC-09 dan halaman Impact
        $keg = Activity::hitungKegiatan(); $don = Donation::hitungDonasiVerified(); $fb = Feedback::ambilFeedbackDanRating();
        return ['totalVolunteer' => User::hitungVolunteer(), 'totalKegiatan' => $keg['total'], 'kegiatanSelesai' => $keg['selesai'],
                'jumlahDonasi' => $don['jumlah'], 'totalDonasi' => $don['total'], 'totalPeserta' => Registration::hitungPeserta(),
                'rataRating' => $fb['rata'], 'jumlahFeedback' => $fb['jumlah'], 'feedback' => $fb['daftar']];
    }
}
