<?php

session_start();

if(!isset($_SESSION['login'])){

    header("Location: login.php");
    exit();

}

include "config/koneksi.php";

$query = mysqli_query($conn,"SELECT * FROM products");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Products - Zaaa</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h2>Zaaa</h2>

        <nav>

        <a href="index.php">Home</a>

        <a href="table.php">Products</a>

        <?php if($_SESSION['role']=="admin"){ ?>

        <a href="admin_orders.php">

        Data Pesanan

        </a>

        <?php } ?>

        <?php if($_SESSION['role']=="pelanggan"){ ?>

        <a href="pesanan.php">

        Pesanan Saya

        </a>

        <?php } ?>
        <a
        href="logout.php"
        style="color:gold;text-decoration:none;">

        Logout

        </a>

        </nav>

    </header>


    <section class="table-section">

        <?php if($_SESSION['role']=="admin"){ ?>

        <h2>Dashboard Admin</h2>
        <p>Kelola seluruh data produk.</p>

        <?php }else{ ?>

        <h2>Dashboard Pelanggan</h2>
        <p>Silakan pilih produk yang ingin dibeli.</p>

        <?php } ?>

        <table>

            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;

            while ($row = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama_produk']; ?></td>
                <td><?= $row['kategori']; ?></td>
                <td>Rp<?= number_format($row['harga'],0,',','.'); ?></td>

                <td>

                <?php if($_SESSION['role']=="admin"){ ?>

                <a href="edit.php?id=<?= $row['id']; ?>" class="btn">

                Edit

                </a>

                <a
                href="hapus.php?id=<?= $row['id']; ?>"
                class="btn"
                onclick="return confirm('Yakin ingin menghapus data?')">

                Hapus

                </a>

                <?php }else{ ?>

                <a
                href="beli.php?id=<?= $row['id']; ?>"
                class="btn">

                Beli

                </a>

                <?php } ?>

                </td>
            </tr>

            <?php } ?>

        </table>
        <br>

        <?php if($_SESSION['role']=="admin"){ ?>

        <br>

        <a href="tambah.php" class="btn">

        Tambah Produk

        </a>

        <?php } ?>

    </section>


    <footer>
        <p>© 2026 Zaaa Lifestyle Company</p>
    </footer>

</body>
</html>