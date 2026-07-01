<?php

session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location:index.php");
    exit();
}

include "config/koneksi.php";

$query = mysqli_query($conn,"
SELECT

orders.*,

users.username,

products.nama_produk

FROM orders

JOIN users

ON users.id=orders.user_id

JOIN products

ON products.id=orders.product_id

ORDER BY orders.id DESC

");

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data Pesanan</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h2>Zaaa Lifestyle</h2>

<nav>

<a href="table.php">Dashboard</a>

<a href="logout.php">Logout</a>

</nav>

</header>

<section class="table-section">

<h2>Data Pesanan Pelanggan</h2>

<table>

<tr>

<th>No</th>

<th>Pelanggan</th>

<th>Produk</th>

<th>Jumlah</th>

<th>Alamat</th>

<th>Status</th>

<th>Aksi</th>

</tr>

<?php

$no=1;

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['username']; ?></td>

<td><?= $row['nama_produk']; ?></td>

<td><?= $row['jumlah']; ?></td>

<td><?= $row['alamat']; ?></td>

<td><?= $row['status']; ?></td>

<td>

<?php

if($row['status']=="Diproses"){

?>

<a

href="selesai.php?id=<?= $row['id']; ?>"

class="btn"

onclick="return confirm('Ubah status menjadi selesai?')">

Selesaikan

</a>

<?php

}else{

echo "✔ Selesai";

}

?>

</td>

</tr>

<?php } ?>

</table>

</section>

<footer>

<p>© 2026 Zaaa Lifestyle Company</p>

</footer>

</body>

</html>