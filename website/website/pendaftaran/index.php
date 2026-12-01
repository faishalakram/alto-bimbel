<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/aturan.php';

$f_periode = $_GET['periode_id'] ?? (string) periode_berjalan($db)['periode_id'];
$f_kelas = $_GET['kelas_id'] ?? '';
$f_status = $_GET['status'] ?? '';
$f_siswa = $_GET['siswa_id'] ?? '';
$q = trim($_GET['q'] ?? '');

$sql = "SELECT p.*, s.nama AS nama_siswa, k.nama_kelas, pe.tahun_ajaran, pr.nama_program,
               g.nama AS nama_staf, t.total_tagihan, t.total_dibayar,
               (SELECT COUNT(*) FROM angsuran a WHERE a.pendaftaran_id = p.pendaftaran_id) AS n_angsuran
          FROM pendaftaran p
          JOIN v_tagihan t ON t.pendaftaran_id = p.pendaftaran_id
          JOIN siswa s     ON s.siswa_id = p.siswa_id
          JOIN kelas k     ON k.kelas_id = p.kelas_id
          JOIN program pr  ON pr.program_id = k.program_id
          JOIN periode pe  ON pe.periode_id = k.periode_id
          LEFT JOIN pegawai g ON g.pegawai_id = p.staf_id
         WHERE s.nama LIKE ?";
$params = ['%' . $q . '%'];
if ($f_siswa !== '') {               // dari halaman siswa: tampilkan semua periode
    $sql .= ' AND p.siswa_id = ?';
    $params[] = $f_siswa;
    $f_periode = '';
}
if ($f_periode !== '') { $sql .= ' AND k.periode_id = ?'; $params[] = $f_periode; }
if ($f_kelas !== '')   { $sql .= ' AND p.kelas_id = ?';   $params[] = $f_kelas; }
if ($f_status !== '')  { $sql .= ' AND p.status = ?';     $params[] = $f_status; }
$rows = query_all($db, $sql . ' ORDER BY pe.tahun_ajaran DESC, k.nama_kelas, s.nama', $params);

$periode = query_all($db, 'SELECT periode_id, tahun_ajaran FROM periode ORDER BY tahun_ajaran DESC');
$kelas = query_all($db, 'SELECT k.kelas_id, k.nama_kelas, pe.tahun_ajaran FROM kelas k
                         JOIN periode pe ON pe.periode_id = k.periode_id ORDER BY pe.tahun_ajaran DESC, k.nama_kelas');
$tot = ['t' => array_sum(array_column($rows, 'total_tagihan')), 'b' => array_sum(array_column($rows, 'total_dibayar'))];

$judul = 'Pendaftaran';
$menu = 'pendaftaran';
require __DIR__ . '/../layout/header.php';
?>
<div class="head">
  <div>
    <h1>Pendaftaran</h1>
    <p><?= count($rows) ?> pendaftaran · tagihan dihitung dari view <code>v_tagihan</code></p>
  </div>
  <a class="btn primary" href="create.php">+ Tambah pendaftaran</a>
</div>

<form class="filter" method="get">
  <input type="search" name="q" placeholder="Cari nama siswa" value="<?= e($q) ?>">
  <select name="periode_id">
    <option value="">Semua periode</option>
    <?php foreach ($periode as $p): ?><option value="<?= $p['periode_id'] ?>"<?= selected($p['periode_id'], $f_periode) ?>><?= $p['tahun_ajaran'] ?></option><?php endforeach; ?>
  </select>
  <select name="kelas_id">
    <option value="">Semua kelas</option>
    <?php foreach ($kelas as $k): ?><option value="<?= $k['kelas_id'] ?>"<?= selected($k['kelas_id'], $f_kelas) ?>><?= e($k['nama_kelas']) ?> (<?= $k['tahun_ajaran'] ?>)</option><?php endforeach; ?>
  </select>
  <select name="status">
    <option value="">Semua status</option>
    <?php foreach (STATUS_PENDAFTARAN as $s): ?><option<?= selected($s, $f_status) ?>><?= $s ?></option><?php endforeach; ?>
  </select>
  <button class="btn" type="submit">Terapkan</button>
  <a class="btn" href="index.php">Reset</a>
</form>

<div class="table-wrap">
  <table>
    <thead>
      <tr><th>No.</th><th>Siswa</th><th>Kelas</th><th>Paket</th><th class="num">Diskon</th><th>Tgl daftar</th>
          <th class="num">Tagihan</th><th class="num">Terbayar</th><th class="num">Sisa</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="11" class="empty">Belum ada pendaftaran yang cocok dengan filter.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $r): $sisa = $r['total_tagihan'] - $r['total_dibayar']; ?>
      <tr>
        <td>#<?= $r['pendaftaran_id'] ?></td>
        <td><strong><?= e($r['nama_siswa']) ?></strong></td>
        <td><?= e($r['nama_kelas']) ?><?php if ($f_periode === ''): ?> <span class="hint"><?= e($r['tahun_ajaran']) ?></span><?php endif; ?></td>
        <td><?= $r['jenis_paket'] ?></td>
        <td class="num"><?= $r['persen_diskon'] ?>%</td>
        <td><?= tgl($r['tgl_daftar']) ?></td>
        <td class="num"><?= rupiah($r['total_tagihan']) ?></td>
        <td class="num"><?= rupiah($r['total_dibayar']) ?></td>
        <td class="num" style="<?= $sisa > 0 ? 'color:var(--bad)' : '' ?>"><?= rupiah($sisa) ?></td>
        <td><?= badge($r['status']) ?></td>
        <td>
          <div class="aksi">
            <a class="btn sm" href="<?= url('angsuran/?pendaftaran_id=' . $r['pendaftaran_id']) ?>">Angsuran</a>
            <a class="btn sm" href="edit.php?id=<?= $r['pendaftaran_id'] ?>">Edit</a>
            <form method="post" action="delete.php"
                  data-confirm="Hapus pendaftaran <?= e($r['nama_siswa']) ?> di kelas <?= e($r['nama_kelas']) ?>?<?= $r['n_angsuran'] ? "\nSemua {$r['n_angsuran']} angsurannya ikut terhapus." : '' ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= $r['pendaftaran_id'] ?>">
              <button class="btn sm danger" type="submit">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
    <?php if ($rows): ?>
    <tfoot>
      <tr><td colspan="6">Jumlah</td><td class="num"><?= rupiah($tot['t']) ?></td><td class="num"><?= rupiah($tot['b']) ?></td>
          <td class="num"><?= rupiah($tot['t'] - $tot['b']) ?></td><td colspan="2"></td></tr>
    </tfoot>
    <?php endif; ?>
  </table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
