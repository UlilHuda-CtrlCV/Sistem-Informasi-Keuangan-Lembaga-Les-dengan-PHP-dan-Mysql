<?php
$title = "Pembayaran Siswa";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Konfirmasi Pembayaran
if (isset($_GET['konfirmasi'])) {
    $id = intval($_GET['konfirmasi']);
    $admin_id = $_SESSION['id'];
    mysqli_query($koneksi, "UPDATE pembayaran SET status='lunas', admin_confirmed=1, confirmed_by='$admin_id' WHERE id=$id");
    header("Location: pembayaran.php");
}

// Hapus Pembayaran
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM pembayaran WHERE id=$id");
    header("Location: pembayaran.php");
}

// Ambil data pembayaran
$where = "";
if (!empty($_GET['cari'])) {
    $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $where = "WHERE u.nama LIKE '%$cari%'";
}

$data = mysqli_query($koneksi, "
    SELECT p.*, s.no_hp, u.nama as nama_siswa, pl.nama_program, g.id as gid, gu.nama as nama_guru 
    FROM pembayaran p
    JOIN siswa s ON p.siswa_id = s.id
    JOIN users u ON s.user_id = u.id
    JOIN program_les pl ON s.program_les_id = pl.id
    JOIN guru g ON p.guru_id = g.id
    JOIN users gu ON g.user_id = gu.id
    $where
    ORDER BY p.bulan DESC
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
            <h4>Daftar Pembayaran Siswa</h4>

            <!-- Form Pencarian -->
            <form method="get" class="mb-3 d-flex" style="max-width: 450px;">
                <input type="text" name="cari" class="form-control me-2" placeholder="Cari nama siswa..."
                    value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">

                <button type="submit" class="btn btn-outline-primary me-2">Cari</button>

                <!-- Tombol Reset -->
                <a href="pembayaran.php" class="btn btn-outline-secondary">Reset</a>
            </form>



                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Bulan</th>
                            <th>Nama Siswa</th>
                            <th>Program Les</th>
                            <th>Guru</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Konfirmasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('F Y', strtotime($row['bulan'])) ?></td>
                            <td><?= $row['nama_siswa'] ?></td>
                            <td><?= $row['nama_program'] ?></td>
                            <td><?= $row['nama_guru'] ?></td>
                            <td>Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                            <td><?= ucfirst($row['metode_bayar']) ?></td>
                            <td>
                                <?php if ($row['status'] == 'lunas') { ?>
                                    <span class="badge bg-success">Lunas</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ($row['status'] != 'lunas') { ?>
                                    <a href="?konfirmasi=<?= $row['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Konfirmasi pembayaran ini?')">Konfirmasi</a>
                                <?php } else { echo '-'; } ?>
                            </td>
                            <td>
                                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pembayaran ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../../templates/footer.php'; ?>
