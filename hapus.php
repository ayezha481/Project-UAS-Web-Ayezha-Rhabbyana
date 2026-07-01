<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "config/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM products WHERE id='$id'");

header("Location: table.php");
exit();

?>