<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/aturan.php';

// Aksi massal: angsuran BELUM_BAYAR yang lewat jatuh tempo ditandai TERLAMBAT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tandai_terlambat') {
    cek_csrf();
    $n = execute($db, "UPDATE angsuran SET status_bayar = 'TERLAMBAT'
                        WHERE status_bayar = 'BELUM_BAYAR' AND tgl_jatuh_tempo < CURDATE()");
    flash($n ? 'success' : 'info', $n ? "$n angsuran ditandai TERLAMBAT." : 'Tidak ada angsuran baru yang lewat jatuh tempo.');
    redirect('angsuran/' . (isset($_GET['pendaftaran_id']) ? '?pendaftaran_id=' . (int) $_GET['pendaftaran_id'] : ''));
}

$pid = (int) ($_GET['pendaftaran_id'] ?? 0);
$judul = 'Angsuran';
$menu = 'angsuran';

if ($pid) {
    // ---------------- Jadwal angsuran satu pendaftaran ----------------
    $p = query_one($db, "SELECT p.*, s.nama AS nama_siswa, k.nama_kelas, pe.tahun_ajaran, t.total_tagihan, t.total_dibayar
                           FROM pendaftaran p
                           JOIN siswa s ON s.siswa_id = p.siswa_id
                           JOIN kelas k ON k.kelas_id = p.kelas_id
                           JOIN periode pe ON pe.periode_id = k.periode_id
                           JOIN v_tagihan t ON t.pendaftaran_id = p.pendaftaran_id
                          WHERE p.pendaftaran_id = ?", [$pid]);
    if (!$p) {
        flash('error', 'Pendaftaran tidak ditemukan.');
        redirect('angsuran/');
    }
    $angsuran = query_all($db, 'SELECT * FROM angsuran WHERE pendaftaran_id = ? ORDER BY angsuran_ke', [$pid]);
    $terjadwal = array_sum(array_column($angsuran, 'nominal'));
    $bisa_tambah = count($angsuran) < MAKS_ANGSURAN && $terjadwal < $p['total_tagihan'];
    $judul = 'Angsuran ' . $p['nama_siswa'];
    require __DIR__ . '/../layout/header.php';
    ?>
<div class="head">
  <div>
    <div class="crumb"><a href="index.php">Angsuran</a> / Pendaftaran #<?= $pid ?></div>
    <h1>Angsuran · <?= e($p['nama_siswa']) ?></h1>
    <p><?= e($p['nama_kelas']) ?> (<?= e($p['tahun_ajaran']) ?>) · paket <?= $p['jenis_paket'] ?> · diskon <?= $p['persen_diskon'] ?>% · <?= badge($p['status']) ?></p>
  </div>
  <div class="aksi">
    <a class="btn" href="<?= url('pendaftaran/edit.php?id=' . $pid) ?>">Ubah pendaftaran</a>
    <?php if ($bisa_tambah): ?><a class="btn primary" href="create.php?pendaftaran_id=<?= $pid ?>">+ Tambah angsuran</a><?php endif; ?>
  </div>
</div>

<div class="card summary">
  <div><span>Total tagihan</span><b><?= rupiah($p['total_tagihan']) ?></b></div>
  <div><span>Sudah dijadwalkan</span><b><?= rupiah($terjadwal) ?></b></div>
  <div><span>Sudah dibayar (LUNAS)</span><b style="color:var(--ok)"><?= rupiah($p['total_dibayar']) ?></b></div>
  <div><span>Sisa tagihan</span><b style="color:var(--bad)"><?= rupiah($p['total_tagihan'] - $p['total_dibayar']) ?></b></div>
  <div><span>Jumlah cicilan</span><b><?= count($angsuran) ?> dari maks. <?= MAKS_ANGSURAN ?></b></div>
</div>
<?php if ($angsuran && $terjadwal < $p['total_tagihan']): ?>
  <div class="alert info">Masih ada <?= rupiah($p['total_tagihan'] - $terjadwal) ?> tagihan yang belum dijadwalkan.</div>
<?php endif; ?>

<div class="table-wrap">
  <table>
    <thead><tr><th>Ke</th><th class="num">Nominal</th><th>Jatuh tempo</th><th>Tgl bayar</th><th>Metode</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$angsuran): ?>
      <tr><td colspan="7" class="empty">Belum ada jadwal angsuran. <a href="create.php?pendaftaran_id=<?= $pid ?>">Tambah angsuran ke-1</a>.</td></tr>
    <?php endif; ?>
    <?php foreach ($angsuran as $a): ?>
      <tr>
        <td><?= $a['angsuran_ke'] ?></td>
        <td class="num"><?= rupiah($a['nominal']) ?></td>
        <td><?= tgl($a['tgl_jatuh_tempo']) ?></td>
        <td><?= tgl($a['tgl_bayar']) ?></td>
        <td><?= e($a['metode_bayar'] ?? '–') ?></td>
        <td><?= badge($a['status_bayar']) ?></td>
        <td>
          <div class="aksi">
            <a class="btn sm <?= $a['status_bayar'] !== 'LUNAS' ? 'primary' : '' ?>"
               href="edit.php?pendaftaran_id=<?= $pid ?>&amp;ke=<?= $a['angsuran_ke'] ?>"><?= $a['status_bayar'] !== 'LUNAS' ? 'Catat bayar' : 'Edit' ?></a>
            <form method="post" action="delete.php"
                  data-confirm="Hapus angsuran ke-<?= $a['angsuran_ke'] ?> (<?= rupiah($a['nominal']) ?>)<?= $a['status_bayar'] === 'LUNAS' ? ' yang sudah LUNAS' : '' ?>?">
              <?= csrf_field() ?>
              <input type="hidden" name="pendaftaran_id" value="<?= $pid ?>">
              <input type="hidden" name="ke" value="<?= $a['angsuran_ke'] ?>">
              <button class="btn sm danger" type="submit">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
    <?php
    require __DIR__ . '/../layout/footer.php';
    exit;
}

// ---------------- Daftar semua angsuran (pemantauan tunggakan) ----------------
$f_status = $_GET['status'] ?? 'BELUM_LUNAS';
$q = trim($_GET['q'] ?? '');
$sql = "SELECT a.*, s.nama, k.nama_kelas, pe.tahun_ajaran
          FROM angsuran a
          JOIN pendaftaran p ON p.pendaftaran_id = a.pendaftaran_id
          JOIN siswa s ON s.siswa_id = p.siswa_id
          JOIN kelas k ON k.kelas_id = p.kelas_id
          JOIN periode pe ON pe.periode_id = k.periode_id
         WHERE s.nama LIKE ?";
$params = ['%' . $q . '%'];
if ($f_status === 'BELUM_LUNAS') {
    $sql .= " AND a.status_bayar <> 'LUNAS'";
} elseif (in_array($f_status, STATUS_BAYAR, true)) {
    $sql .= ' AND a.status_bayar = ?';
    $params[] = $f_status;
}
$rows = query_all($db, $sql . ' ORDER BY a.tgl_jatuh_tempo, s.nama', $params);
$perlu_tandai = query_one($db, "SELECT COUNT(*) AS n FROM angsuran WHERE status_bayar = 'BELUM_BAYAR' AND tgl_jatuh_tempo < CURDATE()")['n'];
$pendaftaran = query_all($db, "SELECT p.pendaftaran_id, s.nama, k.nama_kelas FROM pendaftaran p
                                 JOIN siswa s ON s.siswa_id = p.siswa_id JOIN kelas k ON k.kelas_id = p.kelas_id
                                ORDER BY s.nama");

require __DIR__ . '/../layout/header.php';
?>
<div class="head">
  <div>
    <h1>Angsuran</h1>
    <p><?= count($rows) ?> angsuran · total <?= rupiah(array_sum(array_column($rows, 'nominal'))) ?> · tabel <code>angsuran</code> (entitas lemah dari pendaftaran)</p>
  </div>
  <form method="get" class="aksi">
    <select name="pendaftaran_id" required aria-label="Pilih pendaftaran">
      <option value="">— jadwal per pendaftaran —</option>
      <?php foreach ($pendaftaran as $p): ?><option value="<?= $p['pendaftaran_id'] ?>">#<?= $p['pendaftaran_id'] ?> <?= e($p['nama']) ?> · <?= e($p['nama_kelas']) ?></option><?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Buka</button>
  </form>
</div>

<?php if ($perlu_tandai): ?>
  <form method="post" class="alert info" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <?= csrf_field() ?>
    <input type="hidden" name="aksi" value="tandai_terlambat">
    <span><?= $perlu_tandai ?> angsuran berstatus BELUM BAYAR sudah lewat jatuh tempo.</span>
    <button class="btn sm" type="submit">Tandai TERLAMBAT</button>
  </form>
<?php endif; ?>

<form class="filter" method="get">
  <input type="search" name="q" placeholder="Cari nama siswa" value="<?= e($q) ?>">
  <select name="status">
    <option value="BELUM_LUNAS"<?= selected('BELUM_LUNAS', $f_status) ?>>Belum lunas</option>
    <?php foreach (STATUS_BAYAR as $s): ?><option value="<?= $s ?>"<?= selected($s, $f_status) ?>><?= str_replace('_', ' ', $s) ?></option><?php endforeach; ?>
    <option value="SEMUA"<?= selected('SEMUA', $f_status) ?>>Semua</option>
  </select>
  <button class="btn" type="submit">Terapkan</button>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>Siswa</th><th>Kelas</th><th>Ke</th><th class="num">Nominal</th><th>Jatuh tempo</th><th>Tgl bayar</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?><tr><td colspan="8" class="empty">Tidak ada angsuran dengan status ini.</td></tr><?php endif; ?>
    <?php foreach ($rows as $a): $lewat = $a['status_bayar'] !== 'LUNAS' && $a['tgl_jatuh_tempo'] < date('Y-m-d'); ?>
      <tr>
        <td><a href="?pendaftaran_id=<?= $a['pendaftaran_id'] ?>"><strong><?= e($a['nama']) ?></strong></a></td>
        <td><?= e($a['nama_kelas']) ?> <span class="hint"><?= e($a['tahun_ajaran']) ?></span></td>
        <td><?= $a['angsuran_ke'] ?></td>
        <td class="num"><?= rupiah($a['nominal']) ?></td>
        <td style="<?= $lewat ? 'color:var(--bad);font-weight:600' : '' ?>"><?= tgl($a['tgl_jatuh_tempo']) ?></td>
        <td><?= tgl($a['tgl_bayar']) ?></td>
        <td><?= badge($a['status_bayar']) ?></td>
        <td><a class="btn sm <?= $a['status_bayar'] !== 'LUNAS' ? 'primary' : '' ?>"
               href="edit.php?pendaftaran_id=<?= $a['pendaftaran_id'] ?>&amp;ke=<?= $a['angsuran_ke'] ?>"><?= $a['status_bayar'] !== 'LUNAS' ? 'Catat bayar' : 'Edit' ?></a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
