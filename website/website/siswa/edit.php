<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/_form.php';

$id = (int) ($_GET['id'] ?? 0);
$lama = query_one($db, 'SELECT * FROM siswa WHERE siswa_id = ?', [$id]);
if (!$lama) {
    flash('error', 'Siswa tidak ditemukan.');
    redirect('siswa/');
}

$d = $lama + ['wali_mode' => 'lama'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    [$d, $errors] = baca_form_siswa($db);
    if (!$errors) {
        try {
            $db->begin_transaction();
            $wali_id = simpan_wali($db, $d);
            execute($db, 'UPDATE siswa SET nama = ?, tgl_lahir = ?, asal_sekolah = ?, alamat = ?, no_telp = ?,
                                  status = ?, wali_id = ?
                            WHERE siswa_id = ?',
                [$d['nama'], $d['tgl_lahir'], $d['asal_sekolah'], $d['alamat'], $d['no_telp'], $d['status'], $wali_id, $id]);
            $db->commit();
            flash('success', "Data siswa {$d['nama']} berhasil diperbarui.");
            redirect('siswa/');
        } catch (mysqli_sql_exception $ex) {
            $db->rollback();
            $errors[] = pesan_error_db($ex);
        }
    }
}

$judul = 'Ubah siswa';
$menu = 'siswa';
require __DIR__ . '/../layout/header.php';
?>
<div class="head">
  <div>
    <div class="crumb"><a href="index.php">Siswa</a> / Ubah</div>
    <h1>Ubah data siswa</h1>
    <p>ID siswa <?= $id ?> · data lama sudah terisi, ubah lalu simpan.</p>
  </div>
</div>
<?php tampil_form_siswa($db, $d, 'Simpan perubahan'); ?>
<?php require __DIR__ . '/../layout/footer.php'; ?>
