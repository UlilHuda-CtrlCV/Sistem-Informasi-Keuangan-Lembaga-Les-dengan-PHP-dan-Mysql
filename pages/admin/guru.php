<?php
$title = "Data Guru";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Create Guru
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $program = intval($_POST['program_les_id']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert ke tabel users
    mysqli_query($koneksi, "INSERT INTO users (nama, email, password, role) VALUES ('$nama','$email','$password','guru')");
    $user_id = mysqli_insert_id($koneksi);

    // Insert ke tabel guru + program les
    mysqli_query($koneksi, "INSERT INTO guru (user_id, no_hp, program_les_id) VALUES ('$user_id','$no_hp','$program')");
    header("Location: guru.php");
}


// Delete Guru
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM users WHERE id=$id");
    header("Location: guru.php");
}

// Update Guru
if (isset($_POST['edit'])) {
    $gid = intval($_POST['edit_id']);
    $uid = intval($_POST['user_id']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $program = intval($_POST['program_les_id']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    // Update users
    mysqli_query($koneksi, "UPDATE users SET nama='$nama', email='$email' WHERE id=$uid");

    // Update guru
    mysqli_query($koneksi, "UPDATE guru SET no_hp='$no_hp', program_les_id='$program', status='$status' WHERE id=$gid");

    // Jika password diisi, update password
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE users SET password='$password' WHERE id=$uid");
    }

    header("Location: guru.php");
}


// Ambil data Guru
$guru = mysqli_query($koneksi, "
    SELECT 
        g.id AS gid,
        u.id AS uid,
        u.nama,
        u.email,
        g.no_hp,
        g.status,
        g.program_les_id,
        pl.nama_program
    FROM guru g
    JOIN users u ON g.user_id = u.id
    LEFT JOIN program_les pl ON g.program_les_id = pl.id
");


?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 p-0">
            <?php include '../../templates/sidebar.php'; ?>
        </div>
        <div class="col-lg-10 p-0">
            <?php include '../../templates/topbar.php'; ?>
            <div class="p-4">
                <h4>Data Guru</h4>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Guru</button>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Program Les</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($guru)) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['no_hp'] ?></td>
                        <td><?= $row['nama_program'] ?: '<span class="text-danger">Belum diampu</span>' ?></td>
                        <td><?= $row['status'] ?></td>
                        <td>
                            <a href="#" 
                            class="btn btn-warning btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEdit<?= $row['gid'] ?>">Edit</a>
                            <a href="?hapus=<?= $row['uid'] ?>" 
                            class="btn btn-danger btn-sm" 
                            onclick="return confirm('Hapus guru ini?')">Hapus</a>
                        </td>

                    </tr>
                    <?php } ?>
                </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<?php 
mysqli_data_seek($guru, 0); // reset pointer hasil query
while($row = mysqli_fetch_assoc($guru)) { 
    $programList = mysqli_query($koneksi, "SELECT * FROM program_les");
?>
<div class="modal fade" id="modalEdit<?= $row['gid'] ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
        <form method="post">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="edit_id" value="<?= $row['gid'] ?>">
                <input type="hidden" name="user_id" value="<?= $row['uid'] ?>">
                
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $row['email'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= $row['no_hp'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Program Les</label>
                    <select name="program_les_id" class="form-control" required>
                        <option value="">Pilih Program</option>
                        <?php while($p = mysqli_fetch_assoc($programList)) { ?>
                            <?php $selected = (isset($row['program_les_id']) && (int)$p['id'] === (int)$row['program_les_id']) ? 'selected' : ''; ?>
                            <option value="<?= $p['id'] ?>" <?= $selected ?>>
                                <?= $p['nama_program'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="aktif" <?= $row['status']=='aktif'?'selected':'' ?>>Aktif</option>
                        <option value="nonaktif" <?= $row['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="edit" class="btn btn-warning">Update</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
  </div>
</div>
<?php } ?>


<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
        <form method="post">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="no_hp" class="form-control" required>
                </div>
                <?php 
                $programList = mysqli_query($koneksi, "SELECT * FROM program_les");
                ?>
                <div class="mb-3">
                    <label>Program Les</label>
                    <select name="program_les_id" class="form-control" required>
                        <option value="">Pilih Program</option>
                        <?php while($p = mysqli_fetch_assoc($programList)) { ?>
                            <option value="<?= $p['id'] ?>"><?= $p['nama_program'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
  </div>
</div>

<?php include '../../templates/footer.php'; ?>
