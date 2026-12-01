<?php
/**
 * Aturan bisnis pendaftaran dan angsuran yang dipakai beberapa halaman.
 *
 * Trigger Fase 3 (trg_pendaftaran_cek, trg_angsuran_cek) hanya berjalan
 * BEFORE INSERT. Untuk UPDATE, aturan yang sama diperiksa di sini sebelum
 * perintah UPDATE dikirim, di dalam transaksi yang sama.
 */

const DISKON = [0, 25, 30, 50];
const PAKET = ['TAHUNAN', 'SEMESTER'];
const STATUS_PENDAFTARAN = ['TERDAFTAR', 'AKTIF', 'SELESAI', 'BERHENTI'];
const STATUS_AKTIF = ['TERDAFTAR', 'AKTIF'];
const METODE_BAYAR = ['TUNAI', 'TRANSFER', 'QRIS'];
const STATUS_BAYAR = ['BELUM_BAYAR', 'TERLAMBAT', 'LUNAS'];
const MAKS_ANGSURAN = 5;

/** Tagihan = harga x (100 - diskon)% + biaya pendaftaran (sama dengan view v_tagihan) */
function hitung_tagihan(float $harga, int $diskon, float $biaya): float
{
    return round($harga * (100 - $diskon) / 100 + $biaya, 2);
}

/**
 * Daftar kelas beserta program, periode, dan jumlah kursi terisi.
 * $hanya_buka: hanya kelas pada periode yang belum berakhir; $kecuali: kelas yang tetap ikut ditampilkan.
 */
function daftar_kelas(mysqli $db, bool $hanya_buka = false, int $kecuali = 0): array
{
    $where = $hanya_buka ? 'WHERE pe.tgl_selesai >= CURDATE() OR k.kelas_id = ?' : 'WHERE ? IS NOT NULL';
    return query_all($db, "
        SELECT k.kelas_id, k.nama_kelas, k.kapasitas, k.ruang,
               pr.program_id, pr.nama_program, pr.harga_tahunan, pr.harga_semester,
               pe.periode_id, pe.tahun_ajaran,
               (SELECT COUNT(*) FROM pendaftaran p
                 WHERE p.kelas_id = k.kelas_id AND p.status IN ('TERDAFTAR','AKTIF')) AS terisi
          FROM kelas k
          JOIN program pr ON pr.program_id = k.program_id
          JOIN periode pe ON pe.periode_id = k.periode_id
         $where
         ORDER BY pe.tahun_ajaran DESC, k.nama_kelas", [$kecuali]);
}

function harga_program(array $kelas, string $paket): float
{
    return (float) ($paket === 'TAHUNAN' ? $kelas['harga_tahunan'] : $kelas['harga_semester']);
}

/**
 * Aturan 1 dan 2 untuk UPDATE pendaftaran: kapasitas kelas dan satu
 * pendaftaran aktif per siswa per periode (baris yang sedang diubah dikecualikan).
 * Mengembalikan daftar pesan pelanggaran (kosong = lolos).
 */
function cek_pendaftaran_aktif(mysqli $db, int $id, int $siswa_id, int $kelas_id, string $status): array
{
    $err = [];
    if (!in_array($status, STATUS_AKTIF, true)) {
        return $err;
    }
    $k = query_one($db, "SELECT kapasitas, periode_id FROM kelas WHERE kelas_id = ? FOR UPDATE", [$kelas_id]);
    $terisi = query_one($db, "
        SELECT COUNT(*) AS n FROM pendaftaran
         WHERE kelas_id = ? AND status IN ('TERDAFTAR','AKTIF') AND pendaftaran_id <> ?",
        [$kelas_id, $id])['n'];
    if ($terisi >= $k['kapasitas']) {
        $err[] = 'Kapasitas kelas sudah penuh';
    }
    $ganda = query_one($db, "
        SELECT COUNT(*) AS n FROM pendaftaran p JOIN kelas k ON k.kelas_id = p.kelas_id
         WHERE p.siswa_id = ? AND k.periode_id = ? AND p.status IN ('TERDAFTAR','AKTIF')
           AND p.pendaftaran_id <> ?",
        [$siswa_id, $k['periode_id'], $id])['n'];
    if ($ganda > 0) {
        $err[] = 'Siswa sudah memiliki pendaftaran aktif pada periode ini';
    }
    return $err;
}

/** Total nominal angsuran yang sudah dijadwalkan untuk satu pendaftaran (opsional kecuali satu angsuran) */
function total_angsuran(mysqli $db, int $pendaftaran_id, ?int $kecuali_ke = null): float
{
    return (float) query_one($db, "
        SELECT COALESCE(SUM(nominal), 0) AS t FROM angsuran
         WHERE pendaftaran_id = ? AND angsuran_ke <> ?",
        [$pendaftaran_id, $kecuali_ke ?? 0])['t'];
}

/**
 * Bagi tagihan menjadi n angsuran bulanan. Nominal dibulatkan ke ribuan;
 * selisih pembulatan dimasukkan ke angsuran terakhir agar totalnya tepat.
 */
function jadwal_angsuran(float $tagihan, int $n, string $tgl_mulai): array
{
    $dasar = floor($tagihan / $n / 1000) * 1000;
    $jadwal = [];
    $awal = new DateTime($tgl_mulai);
    $hari = (int) $awal->format('j');
    for ($i = 1; $i <= $n; $i++) {
        $nominal = $i < $n ? $dasar : $tagihan - $dasar * ($n - 1);
        // tanggal yang sama tiap bulan; 31 Jan -> 28/29 Feb, bukan 3 Mar
        $tgl = (clone $awal)->modify('first day of +' . ($i - 1) . ' month');
        $tgl->setDate((int) $tgl->format('Y'), (int) $tgl->format('n'), min($hari, (int) $tgl->format('t')));
        $jadwal[] = [$i, $nominal, $tgl->format('Y-m-d')];
    }
    return $jadwal;
}

/** Periode yang sedang berjalan (atau periode terakhir bila tidak ada) */
function periode_berjalan(mysqli $db): array
{
    return query_one($db, "SELECT * FROM periode WHERE CURDATE() BETWEEN tgl_mulai AND tgl_selesai")
        ?? query_one($db, "SELECT * FROM periode ORDER BY tgl_mulai DESC LIMIT 1");
}
