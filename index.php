<?php

session_start();

include "config/koneksi.php";

$query = mysqli_query($conn,"SELECT * FROM products LIMIT 3");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Zaaa Lifestyle</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h2>Zaaa</h2>
    </header>


    <section class="hero">
        <div class="hero-content">
            <h1>Modern Lifestyle Company</h1>

            <p>
                Produk lifestyle modern dengan desain elegan dan nyaman digunakan.
            </p>

            <?php if(isset($_SESSION['login'])){ ?>

            <a href="table.php" class="btn">

            Masuk Dashboard

            </a>

            <?php }else{ ?>

            <a href="login.php" class="btn">

            Login Sekarang

            </a>

            <?php } ?>
        </div>
    </section>

    <section class="table-section">

    <h2 style="text-align:center;margin-bottom:30px;">
    Produk Unggulan
    </h2>

    <table>

    <tr>

    <th>Nama Produk</th>

    <th>Kategori</th>

    <th>Harga</th>

    </tr>

    <?php while($row=mysqli_fetch_assoc($query)){ ?>

    <tr>

    <td><?= $row['nama_produk']; ?></td>

    <td><?= $row['kategori']; ?></td>

    <td>

    Rp<?= number_format($row['harga'],0,',','.'); ?>

    </td>

    </tr>

    <?php } ?>

    </table>

    <?php if(!isset($_SESSION['login'])){ ?>

    <div style="text-align:center;">

    <a href="login.php" class="btn">

    Login untuk Membeli Produk

    </a>

    </div>

    <?php } ?>

    </section>


    <section class="about">
        <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?q=80&w=1000&auto=format&fit=crop" alt="Lifestyle">

        <div>
            <h2>Tentang Kami</h2>

            <p>
                Zaaa adalah perusahaan produk lifestyle yang menyediakan
                fashion modern, aksesoris, dan produk premium untuk generasi muda.
            </p>
        </div>
    </section>


    <footer>
        <p>© 2026 Zaaa Lifestyle Company</p>
    </footer>

</body>
</html>