<?php
require_once "functions.php";
wajib_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id_transaksi=? AND id_user=?");
$stmt->execute([$id,$_SESSION['user']['id_user']]); $t = $stmt->fetch();
if (!$t) { header("Location: riwayat.php"); exit; }
require "header.php";
?>
<main class="container"><div class="panel">
<div class="alert success"><h2>Pesanan berhasil dibuat! 🎉</h2><p>Terima kasih sudah berbelanja di Sweet Treats.</p></div>
<p>Nomor transaksi: <b>#<?= (int)$t['id_transaksi'] ?></b></p>
<p>Total: <b><?= rupiah($t['total_harga']) ?></b></p>
<p>Metode pembayaran: <?= e($t['metode_pembayaran']) ?></p>
<p>Status: <?= e($t['status_pembayaran']) ?></p>
<a class="btn" href="riwayat.php">Lihat Riwayat Transaksi</a>
</div></main>
<?php require "footer.php"; ?>
