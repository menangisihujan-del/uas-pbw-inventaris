<?php

include "config/koneksi.php";

$nama = "Administrator";
$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

mysqli_query($conn, "DELETE FROM users WHERE username='admin'");

mysqli_query($conn, "INSERT INTO users(nama, username, password, role)
VALUES('$nama','$username','$password','$role')");

echo "Admin berhasil dibuat!";
?>