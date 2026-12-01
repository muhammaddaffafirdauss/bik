<?php
/** Pembuat berkas e-certificate dan donation receipt (HTML mandiri; dapat dicetak ke PDF dari browser). */
class Dokumen {
    private static function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
    private static function tgl(string $d): string {
        $b = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        [$y,$m,$dd] = explode('-', substr($d,0,10)); return (int)$dd . ' ' . $b[(int)$m] . ' ' . $y;
    }
    private static function bungkus(string $judul, string $isi): string {
        return '<!doctype html><html lang="id"><meta charset="utf-8"><title>' . self::h($judul) . '</title><style>
        body{margin:0;background:#f6efe9;font-family:Georgia,serif;color:#2b2326}
        .k{max-width:760px;margin:32px auto;background:#fff;border:6px double #b4325f;padding:48px 56px;text-align:center}
        h1{font-size:34px;margin:0 0 6px;color:#b4325f;letter-spacing:.04em}
        .s{font-size:14px;letter-spacing:.2em;text-transform:uppercase;color:#6b5a60}
        .n{font-size:30px;margin:22px 0 10px;border-bottom:1px solid #d9c9cf;display:inline-block;padding:0 24px 6px}
        p{line-height:1.6;font-size:17px} .no{font-size:13px;color:#6b5a60;margin-top:28px}
        table{margin:18px auto;border-collapse:collapse;font-size:16px;text-align:left} td{padding:6px 18px;border-bottom:1px solid #eee}
        @media print{body{background:#fff}.k{margin:0;border-width:6px}}</style><div class="k">' . $isi . '</div></html>';
    }
    public static function sertifikat(string $nomor, string $nama, string $kegiatan, string $tanggal): string {
        return self::bungkus('E-Certificate ' . $nomor,
            '<div class="s">Bloom in Kindness</div><h1>SERTIFIKAT</h1><p>Diberikan kepada</p>
             <div class="n">' . self::h($nama) . '</div>
             <p>atas partisipasinya sebagai relawan dalam kegiatan<br><strong>' . self::h($kegiatan) . '</strong><br>pada ' . self::tgl($tanggal) . '.</p>
             <p>Terima kasih telah menebarkan kebaikan bersama kami.</p><div class="no">Nomor sertifikat: ' . self::h($nomor) . '</div>');
    }
    public static function receipt(string $nomor, string $donatur, int $jumlah, string $metode, string $program, string $tanggal): string {
        return self::bungkus('Donation Receipt ' . $nomor,
            '<div class="s">Bloom in Kindness</div><h1>BUKTI DONASI</h1><p>Donasi Anda telah diverifikasi. Terima kasih.</p>
             <table><tr><td>Donatur</td><td>' . self::h($donatur) . '</td></tr><tr><td>Program</td><td>' . self::h($program) . '</td></tr>
             <tr><td>Nominal</td><td>Rp ' . number_format($jumlah, 0, ',', '.') . '</td></tr><tr><td>Metode</td><td>' . self::h($metode) . '</td></tr>
             <tr><td>Tanggal donasi</td><td>' . self::tgl($tanggal) . '</td></tr></table><div class="no">Nomor receipt: ' . self::h($nomor) . '</div>');
    }
}
