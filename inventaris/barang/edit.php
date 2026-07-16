<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal_masuk'];

    mysqli_query($conn,"UPDATE barang SET
        nama_barang='$nama',
        kategori='$kategori',
        stok='$stok',
        harga='$harga',
        tanggal_masuk='$tanggal'
        WHERE id_barang='$id'
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Edit Barang</h2>

<form method="POST">

<div class="mb-3">
<label>Nama Barang</label>
<input type="text" name="nama_barang" class="form-control"
value="<?= $row['nama_barang']; ?>" required>
</div>

<div class="mb-3">
<label>Kategori</label>
<input type="text" name="kategori" class="form-control"
value="<?= $row['kategori']; ?>" required>
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control"
value="<?= $row['stok']; ?>" required>
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" name="harga" class="form-control"
value="<?= $row['harga']; ?>" required>
</div>

<div class="mb-3">
<label>Tanggal Masuk</label>
<input type="date" name="tanggal_masuk"
class="form-control"
value="<?= $row['tanggal_masuk']; ?>" required>
</div>

<button type="submit" name="update" class="btn btn-warning">
Update
</button>

<a href="index.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>