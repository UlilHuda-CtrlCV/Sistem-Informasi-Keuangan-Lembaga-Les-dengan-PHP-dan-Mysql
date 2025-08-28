<?php
$title = "Program Les";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Create Program Les
if (isset($_POST['tambah'])) {
    $nama_program = mysqli_real_escape_string($koneksi, $_POST['nama_program']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $tarif_bulanan = floatval($_POST['tarif_bulanan']);

    mysqli_query($koneksi, "INSERT INTO program_les (nama_program, deskripsi, tarif_bulanan, status) 
        VALUES ('$nama_program','$deskripsi','$tarif_bulanan','aktif')");
    header("Location: program_les.php");
}

// Update Program Les
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $nama_program = mysqli_real_escape_string($koneksi, $_POST['nama_program']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $tarif_bulanan = floatval($_POST['tarif_bulanan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    mysqli_query($koneksi, "UPDATE program_les SET 
        nama_program='$nama_program', 
        deskripsi='$deskripsi', 
        tarif_bulanan='$tarif_bulanan', 
        status='$status'
        WHERE id=$id");
    header("Location: program_les.php");
}

// Delete Program Les
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM program_les WHERE id=$id");
    header("Location: program_les.php");
}

// Ambil data Program Les
$programList = mysqli_query($koneksi, "SELECT * FROM program_les");
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 p-0">
            <?php include '../../templates/sidebar.php'; ?>
        </div>
        <div class="col-lg-10 p-0">
            <?php include '../../templates/topbar.php'; ?>
            <div class="p-4">
                <h4>Program Les</h4>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Program</button>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Program</th>
                            <th>Deskripsi</th>
                            <th>Tarif Bulanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row = mysqli_fetch_assoc($programList)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nama_program'] ?></td>
                            <td><?= $row['deskripsi'] ?></td>
                            <td>Rp <?= number_format($row['tarif_bulanan'],0,',','.') ?></td>
                            <td><?= $row['status'] ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>">Edit</button>
                                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus program ini?')">Hapus</a>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
                          <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <div class="modal-header bg-warning">
                                        <h5 class="modal-title">Edit Program Les</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Nama Program</label>
                                            <input type="text" name="nama_program" value="<?= $row['nama_program'] ?>" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Deskripsi</label>
                                            <textarea name="deskripsi" class="form-control"><?= $row['deskripsi'] ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label>Tarif Bulanan</label>
                                            <input type="number" name="tarif_bulanan" value="<?= $row['tarif_bulanan'] ?>" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Status</label>
                                            <select name="status" class="form-control" required>
                                                <option value="aktif" <?= $row['status']=='aktif'?'selected':'' ?>>Aktif</option>
                                                <option value="nonaktif" <?= $row['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
                                            </select>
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
                <h5 class="modal-title">Tambah Program Les</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Nama Program</label>
                    <input type="text" name="nama_program" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>Tarif Bulanan</label>
                    <input type="number" name="tarif_bulanan" class="form-control" required>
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
