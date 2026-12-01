<?php
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('angsuran/');
}
cek_csrf();

$pid = (int) ($_POST['pendaftaran_id'] ?? 0);
$ke = (int) ($_POST['ke'] ?? 0);
try {
    // PK gabungan (pendaftaran_id, angsuran_ke) mengidentifikasi satu angsuran
    $n = execute($db, 'DELETE FROM angsuran WHERE pendaftaran_id = ? AND angsuran_ke = ?', [$pid, $ke]);
    flash($n ? 'success' : 'error', $n ? "Angsuran ke-$ke berhasil dihapus." : 'Angsuran tidak ditemukan.');
} catch (mysqli_sql_exception $ex) {
    flash('error', pesan_error_db($ex));
}
redirect('angsuran/?pendaftaran_id=' . $pid);
