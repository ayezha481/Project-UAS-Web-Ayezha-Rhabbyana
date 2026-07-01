<?php

session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location:index.php");
    exit();
}

include "config/koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"
UPDATE orders
SET status='Selesai'
WHERE id='$id'
");

header("Location:admin_orders.php");

exit();

?>