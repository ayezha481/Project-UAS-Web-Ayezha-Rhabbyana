<?php

session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: login.php");
    exit();
}

include "config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($query);

if(isset($_POST['pesan'])){

    $user = $_SESSION['id'];
    $produk = $id;
    $jumlah = $_POST['jumlah'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn,"INSERT INTO orders
    (user_id,product_id,jumlah,alamat)
    VALUES
    ('$user','$produk','$jumlah','$alamat')");

    echo "<script>

    alert('Pesanan berhasil dibuat!');

    window.location='pesanan.php';

    </script>";

    exit();
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Beli Produk</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h2>Zaaa Lifestyle</h2>

</header>

<section class="form-section">

<form class="form-box" method="POST">

<h2>Form Pembelian</h2>

<label>Produk</label>

<input
type="text"
value="<?= $product['nama_produk']; ?>"
readonly>

<label>Harga</label>

<input
type="text"
value="Rp<?= number_format($product['harga'],0,',','.'); ?>"
readonly>

<label>Jumlah</label>

<input
type="number"
name="jumlah"
min="1"
required>

<label>Alamat Pengiriman</label>

<textarea
name="alamat"
rows="4"
required></textarea>

<br><br>

<button
type="submit"
name="pesan"
class="btn">

Pesan Sekarang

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