<!-- File: ubah_password.php -->
<?php
$title = "Ubah Password";
include '../../templates/header.php';
include '../../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../index.php");
    exit;
}

$admin_id = $_SESSION['id'];
$error = '';
$success = '';

if (isset($_POST['ubah'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    $query = "SELECT password FROM users WHERE id = '$admin_id'";
    $result = mysqli_query($koneksi, $query);
    $user = mysqli_fetch_assoc($result);

    if (!password_verify($password_lama, $user['password'])) {
        $error = "Password lama salah.";
    } elseif ($password_baru !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";
    } elseif (strlen($password_baru) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE users SET password='$password_hash', updated_at=CURRENT_TIMESTAMP WHERE id='$admin_id'");
        $success = "Password berhasil diubah.";
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 p-0">
            <?php include '../../templates/sidebar.php'; ?>
        </div>

        <div class="col-lg-10 p-0">
            <?php include '../../templates/topbar.php'; ?>

            <div class="p-4">
                <h4><i class="bi bi-key"></i> Ubah Password Admin</h4>
                <hr>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label>Password Lama</label>
                                <input type="password" name="password_lama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password Baru</label>
                                <input type="password" name="password_baru" class="form-control" required minlength="6">
                            </div>
                            <div class="mb-3">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="konfirmasi" class="form-control" required>
                            </div>
                            <button type="submit" name="ubah" class="btn btn-success">Simpan Perubahan</button>
                            <a href="profil.php" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>