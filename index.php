<?php
session_start();
include 'config/koneksi.php';

// Jika sudah login, arahkan langsung ke dashboard sesuai role
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: pages/admin/dashboard.php");
    } elseif ($_SESSION['role'] == 'guru') {
        header("Location: pages/guru/dashboard.php");
    } elseif ($_SESSION['role'] == 'siswa') {
        header("Location: pages/siswa/dashboard.php");
    }
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            // Arahkan sesuai role
            if ($user['role'] == 'admin') {
                header("Location: pages/admin/dashboard.php");
            } elseif ($user['role'] == 'guru') {
                header("Location: pages/guru/dashboard.php");
            } elseif ($user['role'] == 'siswa') {
                header("Location: pages/siswa/dashboard.php");
            }
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Keuangan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            background-color: #f8f9fa;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .card-header {
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container login-container">
    <div class="row justify-content-center w-100">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0"><i class="bi bi-lock"></i> Login</h5>
                </div>
                <div class="card-body">
                    <!-- Alert Error (muncul sementara) -->
                    <?php if ($error): ?>
                        <div id="error-alert" class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            <?= htmlspecialchars($error) ?>
                        </div>
                        <script>
                            // Hilangkan alert setelah 3 detik
                            setTimeout(() => {
                                const alert = document.getElementById('error-alert');
                                if (alert) {
                                    const bsAlert = new bootstrap.Alert(alert);
                                    bsAlert.close();
                                }
                            }, 3000);
                        </script>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </button>
                    </form>
                </div>
                <div class="card-footer text-center py-3">
                    <small class="text-muted">&copy; <?= date('Y') ?> Sistem Keuangan</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<!-- Bootstrap JS (untuk Alert) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>