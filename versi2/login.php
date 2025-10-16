<?php
session_start();
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Stok Barang</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px; border-radius: 1rem;">
        <h3 class="text-center mb-4">Login Admin</h3>
        <form action="" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
        </form>

        <?php
        if (isset($_POST['login'])) {
            $username = $_POST['username'];
            $password = md5($_POST['password']); // pastikan password di database juga md5
            $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

            if (mysqli_num_rows($result) == 1) {
                $_SESSION['login'] = true;
                $_SESSION['username'] = $username;
                header("Location: index.php");
                exit;
            } else {
                echo "<div class='alert alert-danger mt-3 text-center'>Username atau password salah!</div>";
            }
        }
        ?>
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
