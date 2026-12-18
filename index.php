<?php
require_once "functions.php";
$stmt = $pdo->query("SELECT * FROM produk ORDER BY id_produk DESC LIMIT 3");
$produk = $stmt->fetchAll();
require "header.php";
?>
<main class="container">
  <section class="hero">
    <h1>Maniskan Harimu dengan Sweet Treats! 🍓</h1>
    <p>Temukan dessert favoritmu. Pilih produk, masukkan ke keranjang, lalu pesan dengan mudah.</p>
    <a class="btn" href="produk.php">Lihat Semua Dessert</a>
  </section>
  <h2>Produk Pilihan</h2>
  <div class="grid">
    <?php foreach ($produk as $p): ?>
      <article class="product">
        <img src="images/<?= e($p['gambar']) ?>" alt="<?= e($p['nama_produk']) ?>" onerror="this.src='images/default.svg'">
        <h3><?= e($p['nama_produk']) ?></h3>
        <p class="muted"><?= e($p['deskripsi']) ?></p>
        <p class="price"><?= rupiah($p['harga']) ?></p>
        <a class="btn" href="produk.php">Lihat Produk</a>
      </article>
    <?php endforeach; ?>
  </div>
</main>
<?php require "footer.php"; ?>
