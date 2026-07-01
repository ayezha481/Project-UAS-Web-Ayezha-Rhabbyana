<?php
include "config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login - Zaaa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>

    <h2>Zaaa</h2>

    <nav>
        <a href="index.php">Home</a>
    </nav>
    
</header>

<section class="form-section">

<form class="form-box" action="cek_login.php" method="POST">

<h2>Login Member</h2>

<label>Username</label>

<input
type="text"
name="username"
placeholder="Masukkan username"
required>

<label>Password</label>

<input
type="password"
name="password"
placeholder="Masukkan password"
required>

<button type="submit" class="btn">
Login
</button>

</form>

</section>

<footer>

<p>© 2026 Zaaa Lifestyle Company</p>

</footer>

</body>
</html>