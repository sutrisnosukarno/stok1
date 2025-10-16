<?php
include 'config.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];

    $query = "INSERT INTO barang (nama_barang, jumlah, harga) VALUES ('$nama', '$jumlah', '$harga')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Barang berhasil ditambahkan!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambahkan barang!');
                window.location.href = 'tambah.php';
              </script>";
    }
} else {
    // Jika user akses langsung tanpa submit form
    header("Location: tambah.php");
    exit;
}
?>
