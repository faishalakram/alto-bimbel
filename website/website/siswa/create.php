<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/_form.php';

$d = ['status' => 'AKTIF', 'wali_mode' => 'lama'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    [$d, $errors] = baca_form_siswa($db);
    if (!$errors) {
        try {
            // wali baru dan siswa disimpan dalam satu transaksi
            $db->begin_transaction();
            $wali_id = simpan_wali($db, $d);
            execute($db, 'INSERT INTO siswa (nama, tgl_lahir, asal_sekolah, alamat, no_telp, status, wali_id)
                          VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$d['nama'], $d['tgl_lahir'], $d['asal_sekolah'], $d['alamat'], $d['no_telp'], $d['status'], $wali_id]);
            $id = $db->insert_id;
            $db->commit();
            flash('success', "Siswa {$d['nama']} berhasil ditambahkan (ID $id).");
            redirect('siswa/');
        } catch (mysqli_sql_exception $ex) {
            $db->rollback();
            $errors[] = pesan_error_db($ex);
        }
    }
}

$judul = 'Tambah siswa';
$menu = 'siswa';
require __DIR__ . '/../layout/header.php';
?>
<div class="head">
  <div>
    <div class="crumb"><a href="index.php">Siswa</a> / Tambah</div>
    <h1>Tambah siswa</h1>
    <p>Kolom bertanda <span style="color:var(--bad)">*</span> wajib diisi.</p>
  </div>
</div>
<?php tampil_form_siswa($db, $d, 'Simpan siswa'); ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
