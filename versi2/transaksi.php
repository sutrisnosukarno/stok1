<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Barang</title>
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
            <h4 class="mb-0">Transaksi Barang</h4>
            <a href="index.php" class="btn btn-light btn-sm">⬅ Kembali</a>
        </div>

        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label for="id_barang" class="form-label">Pilih Barang</label>
                    <select name="id_barang" id="id_barang" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php
                        $barang = mysqli_query($conn, "SELECT * FROM barang");
                        while ($b = mysqli_fetch_assoc($barang)) {
                            echo "<option value='{$b['id']}'>{$b['nama_barang']} (stok: {$b['jumlah']})</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="jenis" class="form-label">Jenis Transaksi</label>
                    <select name="jenis" id="jenis" class="form-select" required>
                        <option value="beli">Beli (+)</option>
                        <option value="jual">Jual (-)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" name="proses" class="btn btn-primary">Proses Transaksi</button>
                </div>
            </form>

            <?php
            if (isset($_POST['proses'])) {
                $id_barang = $_POST['id_barang'];
                $jenis = $_POST['jenis'];
                $jumlah = $_POST['jumlah'];

                // Ambil stok saat ini
                $q = mysqli_query($conn, "SELECT jumlah FROM barang WHERE id=$id_barang");
                $data = mysqli_fetch_assoc($q);
                $stok = $data['jumlah'];

                if ($jenis == 'jual' && $jumlah > $stok) {
                    echo "<div class='alert alert-danger mt-3'>❌ Stok tidak cukup!</div>";
                } else {
                    // Simpan ke tabel transaksi
                    mysqli_query($conn, "INSERT INTO transaksi (id_barang, jenis, jumlah) VALUES ($id_barang, '$jenis', $jumlah)");

                    // Update stok
                    if ($jenis == 'beli') {
                        mysqli_query($conn, "UPDATE barang SET jumlah = jumlah + $jumlah WHERE id = $id_barang");
                    } else {
                        mysqli_query($conn, "UPDATE barang SET jumlah = jumlah - $jumlah WHERE id = $id_barang");
                    }

                    echo "<div class='alert alert-success mt-3'>✅ Transaksi berhasil!</div>";
                }
            }
            ?>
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
