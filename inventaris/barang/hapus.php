<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM barang WHERE id_barang='$id'");

header("Location: index.php");
exit;
?>