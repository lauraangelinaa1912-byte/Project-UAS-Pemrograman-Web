<?php
include "koneksi.php";
if (!isset($_SESSION['id_user'])) { header("Location: login.php"); exit; }
$id_user = $_SESSION['id_user'];
$data = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_user=$id_user ORDER BY tanggal DESC");
?>
<!DOCTYPE html><html><head><title>Riwayat Transaksi</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Riwayat Transaksi</h1></header>
<nav><a href="index.php">Beranda</a><a href="produk.php">Produk</a><a href="keranjang.php">Keranjang</a><a href="logout.php">Logout</a></nav>
<div class="container">
<?php if (mysqli_num_rows($data) == 0) { echo "<p>Belum ada transaksi.</p>"; } ?>
<table><tr><th>ID Transaksi</th><th>Tanggal</th><th>Total</th><th>Metode Pembayaran</th></tr>
<?php while ($t = mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?php echo $t['id_transaksi']; ?></td>
<td><?php echo $t['tanggal']; ?></td>
<td>Rp<?php echo number_format($t['total'],0,',','.'); ?></td>
<td><?php echo htmlspecialchars($t['metode_pembayaran']); ?></td>
</tr>
<?php } ?>
</table>
</div></body></html>
