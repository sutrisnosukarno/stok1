<?php 
include 'config.php';
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Stok Barang</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Stok Barang</a>
    <div class="d-flex">
      <a href="tambah.php" class="btn btn-light btn-sm me-2">Tambah Barang</a>
      <a href="transaksi.php" class="btn btn-light btn-sm me-2">Cek Transaksi</a>
      <a href="riwayat.php" class="btn btn-light btn-sm me-2">Riwayat Transaksi</a>
      <a href="logout.php" class="btn btn-light btn-sm">Keluar</a>

    </div>
  </div>
</nav>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Daftar Stok Barang</h4>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM barang");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr class='text-center'>
                                <td>{$row['id']}</td>
                                <td>{$row['nama_barang']}</td>
                                <td>{$row['jumlah']}</td>
                                <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                <td>
                                    <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm me-1'>Edit</a>
                                    <a href='hapus.php?id={$row['id']}' onclick='return confirm(\"Hapus data ini?\")' class='btn btn-danger btn-sm'>Hapus</a>
                                </td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>Dibuat oleh <strong>Sutrisno Sukarno</strong></small>
</footer>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
