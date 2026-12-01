<?php
require __DIR__ . '/../config/db.php';

$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';

$sql = "SELECT s.*, w.nama AS nama_wali, w.hubungan, w.no_telp AS telp_wali,
               (SELECT COUNT(*) FROM pendaftaran p WHERE p.siswa_id = s.siswa_id) AS n_daftar
          FROM siswa s JOIN wali w ON w.wali_id = s.wali_id
         WHERE (s.nama LIKE ? OR s.asal_sekolah LIKE ? OR w.nama LIKE ?)";
$params = array_fill(0, 3, '%' . $q . '%');
if (in_array($status, ['AKTIF', 'NONAKTIF', 'ALUMNI'], true)) {
    $sql .= ' AND s.status = ?';
    $params[] = $status;
}
$siswa = query_all($db, $sql . ' ORDER BY s.nama', $params);

$judul = 'Siswa';
$menu = 'siswa';
require __DIR__ . '/../layout/header.php';
?>
<div class="head">
  <div>
    <h1>Data siswa</h1>
    <p><?= count($siswa) ?> siswa ditemukan · tabel <code>siswa</code> dan <code>wali</code></p>
  </div>
  <a class="btn primary" href="create.php">+ Tambah siswa</a>
</div>

<form class="filter" method="get">
  <input type="search" name="q" placeholder="Cari nama siswa, sekolah, atau wali" value="<?= e($q) ?>">
  <select name="status">
    <option value="">Semua status</option>
    <?php foreach (['AKTIF', 'NONAKTIF', 'ALUMNI'] as $s): ?><option<?= selected($s, $status) ?>><?= $s ?></option><?php endforeach; ?>
  </select>
  <button class="btn" type="submit">Cari</button>
  <?php if ($q !== '' || $status !== ''): ?><a class="btn" href="index.php">Reset</a><?php endif; ?>
</form>

<div class="table-wrap">
  <table>
    <thead>
      <tr><th>ID</th><th>Nama</th><th>Tgl lahir</th><th>Asal sekolah</th><th>No. HP</th>
          <th>Wali</th><th>Status</th><th class="num">Pendaftaran</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$siswa): ?>
      <tr><td colspan="9" class="empty">Tidak ada siswa yang cocok dengan pencarian.</td></tr>
    <?php endif; ?>
    <?php foreach ($siswa as $s): ?>
      <tr>
        <td><?= $s['siswa_id'] ?></td>
        <td><strong><?= e($s['nama']) ?></strong></td>
        <td><?= tgl($s['tgl_lahir']) ?></td>
        <td><?= e($s['asal_sekolah']) ?></td>
        <td><?= e($s['no_telp'] ?? '–') ?></td>
        <td><?= e($s['nama_wali']) ?> <span class="hint">(<?= $s['hubungan'] ?>)</span></td>
        <td><?= badge($s['status']) ?></td>
        <td class="num"><a href="<?= url('pendaftaran/?siswa_id=' . $s['siswa_id']) ?>"><?= $s['n_daftar'] ?></a></td>
        <td>
          <div class="aksi">
            <a class="btn sm" href="edit.php?id=<?= $s['siswa_id'] ?>">Edit</a>
            <form method="post" action="delete.php"
                  data-confirm="Hapus siswa <?= e($s['nama']) ?>? Data yang sudah dihapus tidak dapat dikembalikan.">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= $s['siswa_id'] ?>">
              <button class="btn sm danger" type="submit">Hapus</button>
            </form>
            <?php if ($s['status'] === 'AKTIF'): ?>
              <a class="btn sm" href="<?= url('pendaftaran/create.php?siswa_id=' . $s['siswa_id']) ?>">Daftarkan</a>
            <?php endif; ?>
          </div>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
