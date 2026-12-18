<?php
include "koneksi.php";
$pesan = "";
if (isset($_POST['daftar'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Email sudah digunakan.";
    } else {
        mysqli_query($koneksi, "INSERT INTO users (nama,email,password) VALUES ('$nama','$email','$password')");
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html><html><head><title>Register</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Register Sweet Treats</h1></header>
<div class="container">
<form method="post" class="form">
<?php if ($pesan) echo "<p class='pesan'>$pesan</p>"; ?>
Nama:<input type="text" name="nama" required>
Email:<input type="email" name="email" required>
Password:<input type="password" name="password" required minlength="6">
<button type="submit" name="daftar">Daftar</button>
<p>Sudah punya akun? <a href="login.php">Login</a></p>
</form></div></body></html>
