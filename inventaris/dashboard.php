<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

include "config/koneksi.php";

$jmlBarang = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM barang"));
$jmlUser = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f7fa;
}

.card-menu{
    transition:.3s;
    border:none;
    border-radius:15px;
}

.card-menu:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 20px rgba(0,0,0,.2);
}

footer{
    margin-top:60px;
    color:gray;
}
</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold" href="#">
📦 Sistem Inventaris
</a>

<div>

<span class="text-white me-3">
Halo,
<b><?= $_SESSION['nama']; ?></b>
</span>

<a href="auth/logout.php" class="btn btn-danger">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-5">

<div class="row">

<div class="col-md-6">

<div class="card card-menu shadow">

<div class="card-body text-center">

<h1>📦</h1>

<h3><?= $jmlBarang ?></h3>

<p>Total Barang</p>

<a href="barang/index.php" class="btn btn-primary">
Kelola Barang
</a>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card card-menu shadow">

<div class="card-body text-center">

<h1>👤</h1>

<h3><?= $jmlUser ?></h3>

<p>Total User</p>

<a href="user/index.php" class="btn btn-success">
Kelola User
</a>

</div>

</div>

</div>

</div>

<footer class="text-center">

<hr>

UAS Pemrograman Berbasis Web © 2026

</footer>

</div>

</body>
</html>