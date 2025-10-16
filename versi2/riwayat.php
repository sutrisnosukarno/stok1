<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Stok Barang</a>
  </div>
</nav>

<!-- Konten Utama -->
<div class="container mt-5 mb-4 flex-grow-1">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Riwayat Transaksi</h4>
            <a href="index.php" class="btn btn-light btn-sm">⬅ Kembali</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, "
                            SELECT t.*, b.nama_barang 
                            FROM transaksi t
                            JOIN barang b ON t.id_barang = b.id
                            ORDER BY t.tanggal DESC
                        ");
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $badge = $row['jenis'] == 'jual' 
                                    ? "<span class='badge bg-danger'>Jual</span>" 
                                    : "<span class='badge bg-success'>Beli</span>";

                                echo "<tr>
                                        <td>{$row['id']}</td>
                                        <td>{$row['nama_barang']}</td>
                                        <td>$badge</td>
                                        <td>{$row['jumlah']}</td>
                                        <td>{$row['tanggal']}</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-muted'>Belum ada transaksi.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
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
