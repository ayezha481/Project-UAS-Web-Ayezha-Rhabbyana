<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location:index.php");
    exit();
}

include "config/koneksi.php";

$idUser = $_SESSION['id'];

$query = mysqli_query($conn, "
SELECT
orders.*,
products.nama_produk,
products.harga

FROM orders

JOIN products

ON orders.product_id = products.id

WHERE orders.user_id='$idUser'

ORDER BY orders.id DESC
");

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Pesanan Saya</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h2>Zaaa Lifestyle</h2>

<nav>

<a href="index.php">Home</a>

<a href="table.php">Products</a>

<a href="logout.php">Logout</a>

</nav>

</header>

<section class="table-section">

<h2>Pesanan Saya</h2>

<table>

<tr>

<th>No</th>

<th>Produk</th>

<th>Harga</th>

<th>Jumlah</th>

<th>Alamat</th>

<th>Status</th>

<th>Tanggal</th>

</tr>

<?php

$no=1;

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama_produk']; ?></td>

<td>

Rp<?= number_format($row['harga'],0,',','.'); ?>

</td>

<td><?= $row['jumlah']; ?></td>

<td><?= $row['alamat']; ?></td>

<td><?= $row['status']; ?></td>

<td><?= $row['tanggal_pesan']; ?></td>

</tr>

<?php } ?>

</table>

</section>

<footer>

<p>© 2026 Zaaa Lifestyle Company</p>

</footer>

</body>

</html>