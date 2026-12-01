<?php
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pendaftaran/');
}
cek_csrf();

$id = (int) ($_POST['id'] ?? 0);
$p = query_one($db, 'SELECT s.nama, (SELECT COUNT(*) FROM angsuran a WHERE a.pendaftaran_id = p.pendaftaran_id) AS n
                       FROM pendaftaran p JOIN siswa s ON s.siswa_id = p.siswa_id
                      WHERE p.pendaftaran_id = ?', [$id]);
if (!$p) {
    flash('error', 'Pendaftaran tidak ditemukan.');
    redirect('pendaftaran/');
}

try {
    // fk_angsuran_pendaftaran ON DELETE CASCADE: angsuran (entitas lemah) ikut terhapus
    execute($db, 'DELETE FROM pendaftaran WHERE pendaftaran_id = ?', [$id]);
    flash('success', "Pendaftaran #$id ({$p['nama']}) dihapus" . ($p['n'] ? " beserta {$p['n']} angsurannya." : '.'));
} catch (mysqli_sql_exception $ex) {
    flash('error', pesan_error_db($ex));
}
redirect('pendaftaran/');
