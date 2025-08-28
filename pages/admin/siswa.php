<?php
$title = "Data Siswa";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Ambil daftar guru & program les
$guruList = mysqli_query($koneksi, "SELECT g.id, u.nama FROM guru g JOIN users u ON g.user_id=u.id");
$programList = mysqli_query($koneksi, "SELECT * FROM program_les");

// Create Siswa
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $program = intval($_POST['program_les_id']);
    $guru = intval($_POST['guru_id']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert ke tabel users
    mysqli_query($koneksi, "INSERT INTO users (nama, email, password, role) VALUES ('$nama','$email','$password','siswa')");
    $user_id = mysqli_insert_id($koneksi);

    // Insert ke tabel siswa
    mysqli_query($koneksi, "INSERT INTO siswa (user_id, no_hp, program_les_id, guru_id) VALUES ('$user_id','$no_hp','$program','$guru')");
    header("Location: siswa.php");
}

// Delete Siswa
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM users WHERE id=$id");
    header("Location: siswa.php");
}

// Edit Siswa
if (isset($_POST['edit'])) {
    $sid = intval($_POST['sid']);
    $uid = intval($_POST['uid']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $program = intval($_POST['program_les_id']);
    $guru = intval($_POST['guru_id']);

    // Update users
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($koneksi, "UPDATE users SET nama='$nama', email='$email', password='$password' WHERE id=$uid");
    } else {
        mysqli_query($koneksi, "UPDATE users SET nama='$nama', email='$email' WHERE id=$uid");
    }

    // Update siswa
    mysqli_query($koneksi, "UPDATE siswa SET no_hp='$no_hp', program_les_id='$program', guru_id='$guru' WHERE id=$sid");

    header("Location: siswa.php");
}


// Ambil data Siswa
$where = [];
if (!empty($_GET['cari'])) {
    $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $where[] = "(u.nama LIKE '%$cari%' OR u.email LIKE '%$cari%' OR s.no_hp LIKE '%$cari%')";
}
if (!empty($_GET['program'])) {
    $program = intval($_GET['program']);
    $where[] = "s.program_les_id = $program";
}
if (!empty($_GET['guru'])) {
    $guru = intval($_GET['guru']);
    $where[] = "s.guru_id = $guru";
}

$whereSQL = "";
if (count($where) > 0) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}


$siswa = mysqli_query($koneksi, "SELECT s.id as sid, u.id as uid, u.nama, u.email, s.no_hp, p.nama_program, gu.nama as nama_guru 
    FROM siswa s 
    JOIN users u ON s.user_id = u.id
    JOIN program_les p ON s.program_les_id = p.id
    JOIN guru g ON s.guru_id = g.id
    JOIN users gu ON g.user_id = gu.id
    $whereSQL
    ORDER BY u.nama ASC");


?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 p-0">
            <?php include '../../templates/sidebar.php'; ?>
        </div>
        <div class="col-lg-10 p-0">
            <?php include '../../templates/topbar.php'; ?>
            <div class="p-4">
            <h4>Data Siswa</h4>

            <!-- Form Pencarian -->
            <form method="get" class="mb-3 row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Cari Nama / Email / No HP</label>
                    <input type="text" name="cari" class="form-control" placeholder="Kata kunci..."
                        value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Program Les</label>
                    <select name="program" class="form-select">
                        <option value="">Semua</option>
                        <?php
                        $programList2 = mysqli_query($koneksi, "SELECT * FROM program_les");
                        while ($p = mysqli_fetch_assoc($programList2)) {
                            $selected = (isset($_GET['program']) && $_GET['program'] == $p['id']) ? 'selected' : '';
                            echo "<option value='{$p['id']}' $selected>{$p['nama_program']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Guru Pengajar</label>
                    <select name="guru" class="form-select">
                        <option value="">Semua</option>
                        <?php
                        $guruList2 = mysqli_query($koneksi, "SELECT g.id, u.nama FROM guru g JOIN users u ON g.user_id=u.id");
                        while ($g = mysqli_fetch_assoc($guruList2)) {
                            $selected = (isset($_GET['guru']) && $_GET['guru'] == $g['id']) ? 'selected' : '';
                            echo "<option value='{$g['id']}' $selected>{$g['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Cari</button>
                </div>
            </form>


            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Siswa</button>

                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Program Les</th>
                            <th>Guru Pengajar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row = mysqli_fetch_assoc($siswa)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['no_hp'] ?></td>
                            <td><?= $row['nama_program'] ?></td>
                            <td><?= $row['nama_guru'] ?></td>
                            <td>
                                <a href="#" class="btn btn-warning btn-sm" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalEdit<?= $row['sid'] ?>">Edit</a>
                                <a href="?hapus=<?= $row['uid'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus siswa ini?')">Hapus</a>
                            </td>

                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
        <form method="post">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Siswa</h5>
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
                <div class="mb-3">
                <label>Program Les</label>
                <select name="program_les_id" id="programSelect" class="form-control" required>
                    <option value="">Pilih Program</option>
                    <?php 
                    $programList = mysqli_query($koneksi, "SELECT * FROM program_les");
                    while($p = mysqli_fetch_assoc($programList)) { ?>
                        <option value="<?= $p['id'] ?>"><?= $p['nama_program'] ?></option>
                    <?php } ?>
                </select>
                </div>
                <div class="mb-3">
                    <label>Guru Pengajar</label>
                    <select name="guru_id" id="guruSelect" class="form-control" required>
                        <option value="">Pilih Guru</option>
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

<!-- modal edit siswa -->
<?php
mysqli_data_seek($siswa, 0); // reset pointer query siswa agar bisa loop lagi
while($row = mysqli_fetch_assoc($siswa)) { ?>
<div class="modal fade" id="modalEdit<?= $row['sid'] ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
        <form method="post">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="sid" value="<?= $row['sid'] ?>">
                <input type="hidden" name="uid" value="<?= $row['uid'] ?>">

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
                    <select name="program_les_id" id="programSelect<?= $row['sid'] ?>" class="form-control" required>
                        <option value="">Pilih Program</option>
                        <?php
                        $programs = mysqli_query($koneksi, "SELECT * FROM program_les");
                        while($p = mysqli_fetch_assoc($programs)) {
                            $selected = ($p['nama_program'] == $row['nama_program']) ? 'selected' : '';
                            echo "<option value='{$p['id']}' $selected>{$p['nama_program']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Guru Pengajar</label>
                    <select name="guru_id" id="guruSelect<?= $row['sid'] ?>" class="form-control" required>
                        <option value="">Pilih Guru</option>
                        <?php
                        $gurus = mysqli_query($koneksi, "
                            SELECT g.id, u.nama FROM guru g 
                            JOIN users u ON g.user_id=u.id
                            WHERE g.program_les_id = (SELECT id FROM program_les WHERE nama_program='{$row['nama_program']}')
                        ");
                        while($g = mysqli_fetch_assoc($gurus)) {
                            $selected = ($g['nama'] == $row['nama_guru']) ? 'selected' : '';
                            echo "<option value='{$g['id']}' $selected>{$g['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Password (kosongkan jika tidak diubah)</label>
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

<script>
<?php
mysqli_data_seek($siswa, 0);
while($row = mysqli_fetch_assoc($siswa)) { ?>
document.getElementById('programSelect<?= $row['sid'] ?>').addEventListener('change', function() {
    var programId = this.value;
    var guruSelect = document.getElementById('guruSelect<?= $row['sid'] ?>');
    guruSelect.innerHTML = '<option value="">Loading...</option>';

    if (programId) {
        fetch('get_guru.php?program_id=' + programId)
            .then(response => response.json())
            .then(data => {
                guruSelect.innerHTML = '<option value="">Pilih Guru</option>';
                data.forEach(function(guru) {
                    var option = document.createElement('option');
                    option.value = guru.id;
                    option.textContent = guru.nama;
                    guruSelect.appendChild(option);
                });
            });
    } else {
        guruSelect.innerHTML = '<option value="">Pilih Guru</option>';
    }
});
<?php } ?>
</script>


<script>
document.getElementById('programSelect').addEventListener('change', function() {
    var programId = this.value;
    var guruSelect = document.getElementById('guruSelect');
    guruSelect.innerHTML = '<option value="">Loading...</option>';

    if (programId) {
        fetch('get_guru.php?program_id=' + programId)
            .then(response => response.json())
            .then(data => {
                guruSelect.innerHTML = '<option value="">Pilih Guru</option>';
                data.forEach(function(guru) {
                    var option = document.createElement('option');
                    option.value = guru.id;
                    option.textContent = guru.nama;
                    guruSelect.appendChild(option);
                });
            });
    } else {
        guruSelect.innerHTML = '<option value="">Pilih Guru</option>';
    }
});
</script>


<?php include '../../templates/footer.php'; ?>
