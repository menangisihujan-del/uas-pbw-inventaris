<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Data User</h2>

<a href="../dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

<a href="tambah.php" class="btn btn-primary mb-3">
➕ Tambah Barang
</a>

<table class="table table-bordered table-striped table-hover">

<tr class="table-dark">
<th>No</th>
<th>Nama</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['username']; ?></td>

<td><?= $row['role']; ?></td>

<td>

<a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
✏ Edit
</a>

<a href="hapus.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin?')">
🗑 Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>