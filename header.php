<?php require_once __DIR__ . "/functions.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sweet Treats</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
  <a class="brand" href="index.php">🍰 Sweet Treats</a>
  <div class="navlinks">
    <a href="index.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <?php if (!empty($_SESSION['user'])): ?>
      <a href="keranjang.php">Keranjang (<?= jumlah_keranjang() ?>)</a>
      <a href="riwayat.php">Riwayat</a>
      <span>Halo, <?= e($_SESSION['user']['nama']) ?></span>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Daftar</a>
    <?php endif; ?>
  </div>
</nav>
