<?php
$title = "Profil Admin";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Cek role: hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../index.php");
    exit;
}

$admin_id = $_SESSION['id'];

// Ambil data admin dari database
$query = "SELECT * FROM users WHERE id = '$admin_id' LIMIT 1";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    die("Data admin tidak ditemukan.");
}

$admin = mysqli_fetch_assoc($result);
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 p-0">
            <?php include '../../templates/sidebar.php'; ?>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 p-0">
            <?php include '../../templates/topbar.php'; ?>

            <div class="p-4">
                <h4><i class="bi bi-person-circle"></i> Profil Admin</h4>
                <hr>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white fw-bold">
                        Informasi Admin
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-person"></i> Nama Lengkap</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($admin['nama']) ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($admin['email']) ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-shield-lock"></i> Role</label>
                                <input type="text" class="form-control" value="<?= ucfirst($admin['role']) ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-calendar-plus"></i> Dibuat Pada</label>
                                <input type="text" class="form-control" 
                                       value="<?= date('d/m/Y H:i', strtotime($admin['created_at'])) ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-calendar-sync"></i> Terakhir Diupdate</label>
                                <input type="text" class="form-control" 
                                       value="<?= date('d/m/Y H:i', strtotime($admin['updated_at'])) ?>" readonly>
                            </div>
                        </div>

                        <div class="mt-4 text-center">
                            <a href="ubah_password.php" class="btn btn-warning text-white">
                                <i class="bi bi-key"></i> Ubah Password
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Catatan tambahan -->
                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle"></i>
                    Halaman ini hanya menampilkan informasi profil. Untuk mengubah data, hubungi developer atau tambahkan fitur edit jika diperlukan.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>