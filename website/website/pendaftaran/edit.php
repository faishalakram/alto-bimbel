<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/aturan.php';
require __DIR__ . '/_form.php';

$id = (int) ($_GET['id'] ?? 0);
$lama = query_one($db, "SELECT p.*, s.nama AS nama_siswa, t.total_tagihan, t.total_dibayar
                          FROM pendaftaran p
                          JOIN siswa s ON s.siswa_id = p.siswa_id
                          JOIN v_tagihan t ON t.pendaftaran_id = p.pendaftaran_id
                         WHERE p.pendaftaran_id = ?", [$id]);
if (!$lama) {
    flash('error', 'Pendaftaran tidak ditemukan.');
    redirect('pendaftaran/');
}

$kelas = daftar_kelas($db, true, (int) $lama['kelas_id']);
$kelas_map = array_column($kelas, null, 'kelas_id');
$staf = daftar_staf($db);
$d = $lama;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach (['kelas_id', 'jenis_paket', 'persen_diskon', 'staf_id', 'status'] as $f) {
        $d[$f] = post($f);
    }
    $errors = cek_field_pendaftaran($d, $kelas_map, array_column($staf, 'pegawai_id'));

    if (!$errors) {
        // Harga lama dipertahankan (data temporal) kecuali kelas atau paket diganti
        $ganti = $d['kelas_id'] != $lama['kelas_id'] || $d['jenis_paket'] !== $lama['jenis_paket'];
        $harga = $ganti ? harga_program($kelas_map[$d['kelas_id']], $d['jenis_paket']) : (float) $lama['harga_saat_daftar'];
        $tagihan = hitung_tagihan($harga, (int) $d['persen_diskon'], (float) $lama['biaya_pendaftaran']);
        try {
            $db->begin_transaction();
            // Trigger Fase 3 hanya BEFORE INSERT, maka aturan 1, 2, dan 4 diperiksa di sini untuk UPDATE
            $errors = cek_pendaftaran_aktif($db, $id, (int) $lama['siswa_id'], (int) $d['kelas_id'], $d['status']);
            $terjadwal = total_angsuran($db, $id);
            if ($terjadwal > $tagihan) {
                $errors[] = 'Total angsuran yang sudah dijadwalkan (' . rupiah($terjadwal) . ') melebihi tagihan baru ('
                    . rupiah($tagihan) . '). Kurangi atau hapus angsuran terlebih dahulu.';
            }
            if ($errors) {
                $db->rollback();
            } else {
                execute($db, 'UPDATE pendaftaran SET kelas_id = ?, jenis_paket = ?, persen_diskon = ?, staf_id = ?,
                                     status = ?, harga_saat_daftar = ?
                               WHERE pendaftaran_id = ?',
                    [$d['kelas_id'], $d['jenis_paket'], $d['persen_diskon'], $d['staf_id'], $d['status'], $harga, $id]);
                $db->commit();
                $catatan = $terjadwal != $tagihan && $terjadwal > 0
                    ? ' Total angsuran terjadwal ' . rupiah($terjadwal) . ' belum sama dengan tagihan ' . rupiah($tagihan) . '; sesuaikan jadwal angsuran.'
                    : '';
                flash($catatan ? 'info' : 'success', "Pendaftaran #$id berhasil diperbarui." . $catatan);
                redirect('pendaftaran/');
            }
        } catch (mysqli_sql_exception $ex) {
            $db->rollback();
            $errors[] = pesan_error_db($ex);
        }
    }
}

$judul = 'Ubah pendaftaran';
$menu = 'pendaftaran';
require __DIR__ . '/../layout/header.php';
?>
<div class="head">
  <div>
    <div class="crumb"><a href="index.php">Pendaftaran</a> / Ubah #<?= $id ?></div>
    <h1>Ubah pendaftaran</h1>
    <p>Ubah kelas, paket, diskon, atau status. Siswa dan tanggal daftar tidak dapat diganti.</p>
  </div>
</div>

<form method="post" class="form card" novalidate>
  <?= csrf_field() ?>
  <div class="fields">
    <div>
      <label>Siswa</label>
      <input value="<?= e($lama['nama_siswa']) ?>" readonly>
    </div>
    <div>
      <label>Tanggal daftar</label>
      <input value="<?= tgl($lama['tgl_daftar']) ?>" readonly>
    </div>
    <?php field_kelas_paket($kelas, $d, $staf); ?>
    <div class="full preview">
      Harga: <strong id="pv-harga">–</strong> &nbsp;·&nbsp; Total tagihan: <strong id="pv-tagihan">–</strong>
      <span id="pv-biaya" data-v="<?= (float) $lama['biaya_pendaftaran'] ?>"></span>
      <div class="hint">Harga saat daftar (<?= rupiah($lama['harga_saat_daftar']) ?>) tetap dipakai selama kelas dan paket tidak diganti.
        Sudah dibayar: <?= rupiah($lama['total_dibayar']) ?>.</div>
    </div>
  </div>
  <div class="form-actions">
    <button class="btn primary" type="submit">Simpan perubahan</button>
    <a class="btn" href="index.php">Batal</a>
  </div>
</form>
<?php script_pratinjau(['kelas_id' => $lama['kelas_id'], 'paket' => $lama['jenis_paket'], 'harga' => (float) $lama['harga_saat_daftar']]); ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
