<?php
require_once __DIR__ . "/config.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function rupiah($angka) {
    return "Rp" . number_format((float)$angka, 0, ',', '.');
}
function wajib_login() {
    if (empty($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}
function jumlah_keranjang() {
    return array_sum($_SESSION['cart'] ?? []);
}
