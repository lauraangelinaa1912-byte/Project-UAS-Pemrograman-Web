<?php
require_once "functions.php";
wajib_login();
if (empty($_SESSION['cart'])) { header("Location: keranjang.php"); exit; }
$ids = array_map('intval', array_keys($_SESSION['cart']));
$marks = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM produk WHERE id_produk IN ($marks)");
$stmt->execute($ids); $products = $stmt->fetchAll();
$total = 0;
foreach ($products as $p) $total += (int)$_SESSION['cart'][$p['id_produk']] * (float)$p['harga'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metode = $_POST['metode'] ?? '';
    $allowed = ['Transfer Bank','E-Wallet','COD'];
    if (!in_array($metode, $allowed, true)) $error = "Pilih metode pembayaran yang tersedia.";
    else {
        try {
            $pdo->beginTransaction();
            // Periksa stok kembali agar tidak terjadi pembelian melebihi stok.
            $stmtLock = $pdo->prepare("SELECT * FROM produk WHERE id_produk=? FOR UPDATE");
            $valid = [];
            $total = 0;
            foreach ($_SESSION['cart'] as $id => $qty) {
                $stmtLock->execute([(int)$id]); $p = $stmtLock->fetch();
                if (!$p || (int)$p['stok'] < (int)$qty || (int)$qty < 1) {
                    throw new Exception("Stok salah satu produk tidak mencukupi. Periksa keranjang.");
                }
                $valid[] = ['p'=>$p,'qty'=>(int)$qty];
                $total += (int)$qty * (float)$p['harga'];
            }
            $ins = $pdo->prepare("INSERT INTO transaksi (id_user,total_harga,metode_pembayaran,status_pembayaran) VALUES (?,?,?,'Menunggu Konfirmasi')");
            $ins->execute([$_SESSION['user']['id_user'],$total,$metode]);
            $idTransaksi = (int)$pdo->lastInsertId();
            $insDetail = $pdo->prepare("INSERT INTO detail_transaksi (id_transaksi,id_produk,nama_produk,harga,jumlah,subtotal) VALUES (?,?,?,?,?,?)");
            $upd = $pdo->prepare("UPDATE produk SET stok=stok-? WHERE id_produk=?");
            foreach ($valid as $v) {
                $p=$v['p']; $qty=$v['qty']; $sub=$qty*(float)$p['harga'];
                $insDetail->execute([$idTransaksi,$p['id_produk'],$p['nama_produk'],$p['harga'],$qty,$sub]);
                $upd->execute([$qty,$p['id_produk']]);
            }
            $pdo->commit();
            unset($_SESSION['cart']);
            header("Location: sukses.php?id=".$idTransaksi); exit;
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = $ex->getMessage();
        }
    }
}
require "header.php";
?>
<main class="container">
<div class="panel">
<h1>Checkout</h1>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<h3>Ringkasan Pesanan</h3>
<?php foreach ($products as $p): ?>
<p><?= e($p['nama_produk']) ?> × <?= (int)$_SESSION['cart'][$p['id_produk']] ?> — <?= rupiah($p['harga'] * $_SESSION['cart'][$p['id_produk']]) ?></p>
<?php endforeach; ?>
<h2>Total Pembayaran: <?= rupiah($total) ?></h2>
<form method="post">
<label>Metode Pembayaran</label>
<select name="metode" required>
<option value="">-- Pilih metode --</option>
<option>Transfer Bank</option><option>E-Wallet</option><option>COD</option>
</select>
<p class="muted">Catatan: pembayaran pada proyek ini merupakan simulasi. Tidak ada uang yang benar-benar ditarik.</p>
<button class="btn" type="submit">Konfirmasi Pesanan</button>
<a class="btn secondary" href="keranjang.php">Kembali</a>
</form>
</div></main>
<?php require "footer.php"; ?>
