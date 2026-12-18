<?php
include "koneksi.php";
$produk = mysqli_query($koneksi, "SELECT * FROM produk");
?>
<!DOCTYPE html><html><head><title>Produk</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Daftar Dessert</h1></header>
<nav><a href="index.php">Beranda</a><a href="keranjang.php">Keranjang</a><a href="riwayat.php">Riwayat</a><a href="logout.php">Logout</a></nav>
<div class="container">
<?php while ($p = mysqli_fetch_assoc($produk)) { ?>
<div class="produk">
<h3><?php echo htmlspecialchars($p['nama_produk']); ?></h3>
<p>Harga: Rp<?php echo number_format($p['harga'],0,',','.'); ?></p>
<p>Stok: <?php echo $p['stok']; ?></p>
<?php if (isset($_SESSION['id_user'])) { ?>
<form method="post" action="keranjang.php">
<input type="hidden" name="id_produk" value="<?php echo $p['id_produk']; ?>">
Jumlah:<input type="number" name="jumlah" value="1" min="1" max="<?php echo $p['stok']; ?>">
<button type="submit" name="tambah">Tambah</button>
</form>
<?php } else { ?><a href="login.php">Login untuk membeli</a><?php } ?>
</div>
<?php } ?>
</div></body></html>
