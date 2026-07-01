<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];

    mysqli_query($conn, "UPDATE products SET
        nama_produk='$nama',
        kategori='$kategori',
        harga='$harga'
        WHERE id='$id'
    ");

    header("Location: table.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h2>Zaaa</h2>
</header>

<section class="form-section">

<form class="form-box" method="POST">

<h2>Edit Produk</h2>

<label>Nama Produk</label>
<input
type="text"
name="nama"
value="<?= $row['nama_produk']; ?>"
required>

<label>Kategori</label>
<input
type="text"
name="kategori"
value="<?= $row['kategori']; ?>"
required>

<label>Harga</label>
<input
type="number"
name="harga"
value="<?= $row['harga']; ?>"
required>

<br><br>

<button
type="submit"
name="update"
class="btn">

Update

</button>

<a
href="table.php"
class="btn">

Kembali

</a>

</form>

</section>

</body>
</html>