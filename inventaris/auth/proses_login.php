<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if (mysqli_num_rows($query) == 1) {

    $user = mysqli_fetch_assoc($query);

    if (password_verify($password, $user['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../dashboard.php");

    } else {

        echo "Password salah.";

    }

} else {

    echo "Username tidak ditemukan.";

}
?>