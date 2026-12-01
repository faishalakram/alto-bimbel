<?php
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('siswa/');
}
cek_csrf();

$id = (int) ($_POST['id'] ?? 0);
$s = query_one($db, 'SELECT nama FROM siswa WHERE siswa_id = ?', [$id]);
if (!$s) {
    flash('error', 'Siswa tidak ditemukan.');
    redirect('siswa/');
}

try {
    // fk_pendaftaran_siswa dan fk_calon_siswa memakai ON DELETE RESTRICT,
    // sehingga siswa yang punya riwayat pendaftaran ditolak oleh basis data
    execute($db, 'DELETE FROM siswa WHERE siswa_id = ?', [$id]);
    flash('success', "Siswa {$s['nama']} berhasil dihapus.");
} catch (mysqli_sql_exception $ex) {
    if ($ex->getCode() === 1451) {
        flash('error', "Siswa {$s['nama']} tidak dapat dihapus karena masih memiliki riwayat pendaftaran "
            . 'atau data calon siswa (ON DELETE RESTRICT). Ubah statusnya menjadi NONAKTIF atau ALUMNI.');
    } else {
        flash('error', pesan_error_db($ex));
    }
}
redirect('siswa/');
