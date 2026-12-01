<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/config/aturan.php';

$periode = periode_berjalan($db);

$stat = query_one($db, "
    SELECT (SELECT COUNT(*) FROM siswa WHERE status = 'AKTIF') AS siswa_aktif,
           (SELECT COUNT(*) FROM pendaftaran p JOIN kelas k ON k.kelas_id = p.kelas_id
             WHERE k.periode_id = ? AND p.status IN ('TERDAFTAR','AKTIF')) AS pendaftaran_aktif,
           (SELECT COALESCE(SUM(t.total_tagihan), 0) FROM v_tagihan t JOIN kelas k ON k.kelas_id = t.kelas_id
             WHERE k.periode_id = ?) AS tagihan,
           (SELECT COALESCE(SUM(t.total_dibayar), 0) FROM v_tagihan t JOIN kelas k ON k.kelas_id = t.kelas_id
             WHERE k.periode_id = ?) AS dibayar,
           (SELECT COALESCE(SUM(nominal), 0) FROM angsuran
             WHERE status_bayar <> 'LUNAS' AND tgl_jatuh_tempo < CURDATE()) AS tunggakan,
           (SELECT COUNT(*) FROM angsuran
             WHERE status_bayar <> 'LUNAS' AND tgl_jatuh_tempo < CURDATE()) AS n_tunggakan",
    [$periode['periode_id'], $periode['periode_id'], $periode['periode_id']]);

$kelas = array_filter(daftar_kelas($db), fn($k) => $k['periode_id'] == $periode['periode_id']);

$jatuh_tempo = query_all($db, "
    SELECT a.pendaftaran_id, a.angsuran_ke, a.nominal, a.tgl_jatuh_tempo, a.status_bayar,
           s.nama, k.nama_kelas
      FROM angsuran a
      JOIN pendaftaran p ON p.pendaftaran_id = a.pendaftaran_id
      JOIN siswa s ON s.siswa_id = p.siswa_id
      JOIN kelas k ON k.kelas_id = p.kelas_id
     WHERE a.status_bayar <> 'LUNAS'
     ORDER BY a.tgl_jatuh_tempo
     LIMIT 6");

$judul = 'Beranda';
$menu = 'beranda';
require __DIR__ . '/layout/header.php';
?>
<div class="head">
  <div>
    <h1>Menu utama</h1>
    <p>Proses bisnis: pendaftaran siswa ke kelas dan pembayaran angsuran · Periode berjalan
      <strong><?= e($periode['tahun_ajaran']) ?></strong></p>
  </div>
</div>

<div class="grid menu">
  <a href="<?= url('pendaftaran/create.php') ?>"><strong>+ Daftarkan siswa ke kelas</strong>
    <span>Pilih siswa, kelas, paket, dan diskon; jadwal angsuran dapat dibuat sekaligus.</span></a>
  <a href="<?= url('pendaftaran/') ?>"><strong>Pendaftaran</strong>
    <span>Daftar pendaftaran beserta total tagihan dan jumlah terbayar.</span></a>
  <a href="<?= url('angsuran/') ?>"><strong>Angsuran</strong>
    <span>Jadwal cicilan, catat pembayaran, dan pantau tunggakan.</span></a>
  <a href="<?= url('siswa/') ?>"><strong>Siswa &amp; wali</strong>
    <span>Data siswa beserta orang tua/wali yang mendampingi.</span></a>
</div>

<div class="grid stats">
  <div class="stat"><div class="n"><?= $stat['siswa_aktif'] ?></div><div class="l">Siswa berstatus aktif</div></div>
  <div class="stat"><div class="n"><?= $stat['pendaftaran_aktif'] ?></div><div class="l">Pendaftaran aktif <?= e($periode['tahun_ajaran']) ?></div></div>
  <div class="stat"><div class="n"><?= rupiah($stat['dibayar']) ?></div><div class="l">Terbayar dari <?= rupiah($stat['tagihan']) ?> tagihan</div></div>
  <div class="stat"><div class="n" style="color:var(--bad)"><?= rupiah($stat['tunggakan']) ?></div><div class="l"><?= $stat['n_tunggakan'] ?> angsuran lewat jatuh tempo</div></div>
</div>

<div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));">
  <div>
    <h2 style="font-size:17px;margin:0 0 10px">Keterisian kelas <?= e($periode['tahun_ajaran']) ?></h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Kelas</th><th>Program</th><th>Ruang</th><th class="num">Terisi</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($kelas as $k): $pct = min(100, round($k['terisi'] / $k['kapasitas'] * 100)); ?>
          <tr>
            <td><?= e($k['nama_kelas']) ?></td>
            <td><?= e($k['nama_program']) ?></td>
            <td><?= e($k['ruang']) ?></td>
            <td class="num"><?= $k['terisi'] ?>/<?= $k['kapasitas'] ?></td>
            <td><div class="bar"><i class="<?= $pct >= 100 ? 'full' : '' ?>" style="width:<?= $pct ?>%"></i></div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div>
    <h2 style="font-size:17px;margin:0 0 10px">Angsuran belum lunas terdekat</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Siswa</th><th>Ke</th><th>Jatuh tempo</th><th class="num">Nominal</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($jatuh_tempo as $a): ?>
          <tr>
            <td><a href="<?= url('angsuran/?pendaftaran_id=' . $a['pendaftaran_id']) ?>"><?= e($a['nama']) ?></a>
              <span class="hint"><?= e($a['nama_kelas']) ?></span></td>
            <td><?= $a['angsuran_ke'] ?></td>
            <td><?= tgl($a['tgl_jatuh_tempo']) ?></td>
            <td class="num"><?= rupiah($a['nominal']) ?></td>
            <td><?= badge($a['status_bayar']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
