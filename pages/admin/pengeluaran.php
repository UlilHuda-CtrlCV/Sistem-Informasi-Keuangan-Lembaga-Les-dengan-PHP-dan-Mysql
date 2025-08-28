<?php
$title = "Pengeluaran";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Ambil kategori pengeluaran
$kategoriList = mysqli_query($koneksi, "SELECT * FROM kategori_pengeluaran");

// Tambah pengeluaran
if (isset($_POST['tambah'])) {
    $kategori_id = intval($_POST['kategori_id']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $jumlah = floatval($_POST['jumlah']);
    $tanggal = $_POST['tanggal'];
    $metode_bayar = mysqli_real_escape_string($koneksi, $_POST['metode_bayar']);
    $created_by = $_SESSION['id'];

    mysqli_query($koneksi, "INSERT INTO pengeluaran (kategori_id, deskripsi, jumlah, tanggal, metode_bayar, created_by) 
        VALUES ('$kategori_id','$deskripsi','$jumlah','$tanggal','$metode_bayar','$created_by')");
    header("Location: pengeluaran.php");
}

// Hapus pengeluaran
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM pengeluaran WHERE id=$id");
    header("Location: pengeluaran.php");
}

// Ambil data pengeluaran
$data = mysqli_query($koneksi, "SELECT p.*, k.nama_kategori, u.nama as nama_admin 
    FROM pengeluaran p
    JOIN kategori_pengeluaran k ON p.kategori_id = k.id
    JOIN users u ON p.created_by = u.id
    ORDER BY p.tanggal DESC");
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 p-0">
            <?php include '../../templates/sidebar.php'; ?>
        </div>
        <div class="col-lg-10 p-0">
            <?php include '../../templates/topbar.php'; ?>
            <div class="p-4">
                <h4>Pengeluaran</h4>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">Tambah Pengeluaran</button>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah</th>
                            <th>Metode Bayar</th>
                            <th>Input Oleh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                            <td><?= $row['nama_kategori'] ?></td>
                            <td><?= $row['deskripsi'] ?></td>
                            <td>Rp <?= number_format($row['jumlah'],0,',','.') ?></td>
                            <td><?= ucfirst($row['metode_bayar']) ?></td>
                            <td><?= $row['nama_admin'] ?></td>
                            <td>
                                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pengeluaran ini?')">Hapus</a>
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
                <h5 class="modal-title">Tambah Pengeluaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        <?php while($k = mysqli_fetch_assoc($kategoriList)) { ?>
                            <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah (Rp)</label>
                    <input type="number" name="jumlah" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="mb-3">
                    <label>Metode Bayar</label>
                    <select name="metode_bayar" class="form-control" required>
                        <option value="">Pilih Metode</option>
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                    </select>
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
