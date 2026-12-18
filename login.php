<?php
include "koneksi.php";
$pesan = "";
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $hasil = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Email atau password salah.";
    }
}
?>
<!DOCTYPE html><html><head><title>Login</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Login Sweet Treats</h1></header>
<div class="container">
<form method="post" class="form">
<?php if ($pesan) echo "<p class='pesan'>$pesan</p>"; ?>
Email:<input type="email" name="email" required>
Password:<input type="password" name="password" required>
<button type="submit" name="login">Login</button>
<p>Belum punya akun? <a href="register.php">Register</a></p>
</form></div></body></html>
