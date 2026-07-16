<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h2>Data Barang</h2>

    <a href="../dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

    <a href="tambah.php" class="btn btn-primary mb-3">
➕ Tambah Barang
</a>

    <table class="table table-bordered table-striped table-hover">

        <tr class="table-dark">
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while($row = mysqli_fetch_assoc($data)){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $row['nama_barang']; ?></td>

            <td><?= $row['kategori']; ?></td>

            <td><?= $row['stok']; ?></td>

            <td>Rp <?= number_format($row['harga']); ?></td>

            <td><?= $row['tanggal_masuk']; ?></td>

            <td>

                <a href="edit.php?id=<?= $row['id_barang']; ?>" class="btn btn-warning btn-sm">
                    ✏ Edit
                </a>

                <a href="hapus.php?id=<?= $row['id_barang']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus data?')">

                    🗑 Hapus

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>