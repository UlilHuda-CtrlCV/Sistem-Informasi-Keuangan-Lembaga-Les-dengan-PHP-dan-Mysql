<?php
session_start();
include '../../templates/header.php';
include '../../config/koneksi.php';

// Ambil data guru berdasarkan user login
$user_id = $_SESSION['id'];
$query = mysqli_query($koneksi, "
    SELECT u.id as uid, u.nama, u.email, g.no_hp, g.program_les_id, p.nama_program
    FROM users u
    JOIN guru g ON u.id = g.user_id
    LEFT JOIN program_les p ON g.program_les_id = p.id
    WHERE u.id = '$user_id'
");
$data = mysqli_fetch_assoc($query);

// Update data profil
if (isset($_POST['update'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

    // Update email
    mysqli_query($koneksi, "UPDATE users SET email='$email' WHERE id='$user_id'");

    // Update no_hp (program_les_id tidak diubah)
    mysqli_query($koneksi, "UPDATE guru SET no_hp='$no_hp' WHERE user_id='$user_id'");

    // Update password jika diisi
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE users SET password='$password' WHERE id='$user_id'");
    }

    echo "<script>alert('Profil berhasil diperbarui'); window.location='profil.php';</script>";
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
                <h4>Profil Guru</h4>
                <div class="card">
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label>Nama Lengkap</label>
                                <input type="text" class="form-control" value="<?= $data['nama'] ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>No HP</label>
                                <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Program Les yang Diampu</label>
                                <input type="text" class="form-control" value="<?= $data['nama_program'] ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label>Password Baru (opsional)</label>
                                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin ubah password">
                            </div>
                            <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>
