<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit();
}

include "config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama=$_POST['nama'];
    $kategori=$_POST['kategori'];
    $harga=$_POST['harga'];

    mysqli_query($conn,"INSERT INTO products
    VALUES(
    NULL,
    '$nama',
    '$kategori',
    '$harga'
    )");

    header("Location: table.php");
    exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Tambah Produk</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h2>Zaaa</h2>

</header>

<section class="form-section">

<form class="form-box" method="POST">

<h2>Tambah Produk</h2>

<label>Nama Produk</label>

<input
type="text"
name="nama"
required>

<label>Kategori</label>

<input
type="text"
name="kategori"
required>

<label>Harga</label>

<input
type="number"
name="harga"
required>

<br><br>

<button
type="submit"
name="simpan"
class="btn">

Simpan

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