<?php
include "koneksi.php";
if (!isset($_SESSION['id_user'])) { header("Location: login.php"); exit; }
$id_user = $_SESSION['id_user'];

// Menambahkan produk ke keranjang
if (isset($_POST['tambah'])) {
    $id_produk = (int)$_POST['id_produk'];
    $jumlah = max(1, (int)$_POST['jumlah']);
    $cek_stok = mysqli_query($koneksi, "SELECT stok FROM produk WHERE id_produk=$id_produk");
    $data_stok = mysqli_fetch_assoc($cek_stok);

    if ($data_stok && $jumlah <= $data_stok['stok']) {
        $cek = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE id_user=$id_user AND id_produk=$id_produk");
        if (mysqli_num_rows($cek) > 0) {
            mysqli_query($koneksi, "UPDATE keranjang SET jumlah=jumlah+$jumlah WHERE id_user=$id_user AND id_produk=$id_produk");
        } else {
            mysqli_query($koneksi, "INSERT INTO keranjang (id_user,id_produk,jumlah) VALUES ($id_user,$id_produk,$jumlah)");
        }
    }
    header("Location: keranjang.php"); exit;
}

// Menghapus produk dari keranjang
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_keranjang=$id AND id_user=$id_user");
    header("Location: keranjang.php"); exit;
}

$data = mysqli_query($koneksi, "SELECT keranjang.*, produk.nama_produk, produk.harga
FROM keranjang JOIN produk ON keranjang.id_produk=produk.id_produk
WHERE keranjang.id_user=$id_user");
$total = 0;
?>
<!DOCTYPE html><html><head><title>Keranjang</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Keranjang Belanja</h1></header>
<nav><a href="index.php">Beranda</a><a href="produk.php">Produk</a><a href="riwayat.php">Riwayat</a><a href="logout.php">Logout</a></nav>
<div class="container">
<table><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr>
<?php while ($d = mysqli_fetch_assoc($data)) {
    $subtotal = $d['harga'] * $d['jumlah']; $total += $subtotal; ?>
<tr>
<td><?php echo htmlspecialchars($d['nama_produk']); ?></td>
<td>Rp<?php echo number_format($d['harga'],0,',','.'); ?></td>
<td><?php echo $d['jumlah']; ?></td>
<td>Rp<?php echo number_format($subtotal,0,',','.'); ?></td>
<td><a href="keranjang.php?hapus=<?php echo $d['id_keranjang']; ?>">Hapus</a></td>
</tr>
<?php } ?>
</table>
<h3>Total: Rp<?php echo number_format($total,0,',','.'); ?></h3>
<a class="tombol" href="checkout.php">Checkout</a>
</div></body></html>
