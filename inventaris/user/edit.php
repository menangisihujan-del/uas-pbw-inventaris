<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    mysqli_query($conn,"UPDATE users SET
        nama='$nama',
        username='$username',
        role='$role'
        WHERE id='$id'
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h2>Edit User</h2>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control"
value="<?= $user['nama']; ?>" required>
</div>

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control"
value="<?= $user['username']; ?>" required>
</div>

<div class="mb-3">
<label>Role</label>

<select name="role" class="form-control">

<option value="admin" <?= $user['role']=="admin"?"selected":""; ?>>admin</option>

<option value="user" <?= $user['role']=="user"?"selected":""; ?>>user</option>

</select>

</div>

<button class="btn btn-warning" name="update">
Update
</button>

<a href="index.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>