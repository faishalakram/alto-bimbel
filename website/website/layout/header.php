<?php
/** @var string $judul  judul halaman */
/** @var string $menu   menu aktif: beranda | siswa | pendaftaran | angsuran */
$judul = $judul ?? 'ALTO';
$menu = $menu ?? 'beranda';
$items = [
    'beranda'     => ['Beranda', ''],
    'siswa'       => ['Siswa', 'siswa/'],
    'pendaftaran' => ['Pendaftaran', 'pendaftaran/'],
    'angsuran'    => ['Angsuran', 'angsuran/'],
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> · ALTO Gunung Batu</title>
  <link rel="stylesheet" href="<?= url('layout/style.css') ?>">
</head>
<body>
<header class="topbar">
  <div class="wrap topbar-in">
    <a class="brand" href="<?= url() ?>">
      <span class="logo">A</span>
      <span><strong>ALTO</strong> Gunung Batu<small>Pendaftaran &amp; Angsuran</small></span>
    </a>
    <nav>
      <?php foreach ($items as $k => [$label, $href]): ?>
        <a href="<?= url($href) ?>" class="<?= $menu === $k ? 'aktif' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main class="wrap">
<?php foreach ($_SESSION['flash'] ?? [] as [$tipe, $pesan]): ?>
  <div class="alert <?= e($tipe) ?>"><?= e($pesan) ?></div>
<?php endforeach; unset($_SESSION['flash']); ?>
<?php if (!empty($errors)): ?>
  <div class="alert error">
    <?php if (count($errors) === 1): ?>
      <?= e($errors[0]) ?>
    <?php else: ?>
      <strong>Data belum dapat disimpan:</strong>
      <ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </div>
<?php endif; ?>
