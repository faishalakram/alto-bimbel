<?php
/** Data pendaftaran induk dan ringkasan tagihannya (dipakai create.php dan edit.php) */
function ambil_pendaftaran(mysqli $db, int $pid): array
{
    $p = query_one($db, "SELECT p.pendaftaran_id, p.tgl_daftar, s.nama AS nama_siswa, k.nama_kelas, t.total_tagihan
                           FROM pendaftaran p
                           JOIN siswa s ON s.siswa_id = p.siswa_id
                           JOIN kelas k ON k.kelas_id = p.kelas_id
                           JOIN v_tagihan t ON t.pendaftaran_id = p.pendaftaran_id
                          WHERE p.pendaftaran_id = ?", [$pid]);
    if (!$p) {
        flash('error', 'Pendaftaran tidak ditemukan.');
        redirect('angsuran/');
    }
    return $p;
}

/** Validasi nominal dan jatuh tempo (aturan 4) */
function cek_nominal_jatuh_tempo(array $d, array $p, float $terjadwal_lain): array
{
    $err = [];
    if (!is_numeric($d['nominal']) || $d['nominal'] <= 0) {
        $err[] = 'Nominal wajib diisi dan lebih dari 0.';
    } elseif ($terjadwal_lain + $d['nominal'] > $p['total_tagihan']) {
        $err[] = 'Total angsuran melebihi tagihan pendaftaran (sisa yang dapat dijadwalkan '
            . rupiah($p['total_tagihan'] - $terjadwal_lain) . ').';
    }
    if (!$d['tgl_jatuh_tempo'] || !DateTime::createFromFormat('Y-m-d', $d['tgl_jatuh_tempo'])) {
        $err[] = 'Tanggal jatuh tempo wajib diisi.';
    } elseif ($d['tgl_jatuh_tempo'] < $p['tgl_daftar']) {
        $err[] = 'Jatuh tempo tidak boleh sebelum tanggal daftar (' . tgl($p['tgl_daftar']) . ').';
    }
    return $err;
}

function info_pendaftaran(array $p, float $terjadwal_lain): void
{
    ?>
    <div class="full preview">
      Pendaftaran #<?= $p['pendaftaran_id'] ?> · <strong><?= e($p['nama_siswa']) ?></strong> · <?= e($p['nama_kelas']) ?>
      · tgl daftar <?= tgl($p['tgl_daftar']) ?>
      <div class="hint">Tagihan <?= rupiah($p['total_tagihan']) ?> · angsuran lain <?= rupiah($terjadwal_lain) ?>
        · maksimal nominal <?= rupiah($p['total_tagihan'] - $terjadwal_lain) ?></div>
    </div>
    <?php
}
