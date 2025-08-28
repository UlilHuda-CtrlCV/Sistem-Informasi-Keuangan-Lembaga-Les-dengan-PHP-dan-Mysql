<?php
$title = "Riwayat Pembayaran";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Ambil ID guru
$guru_id = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id FROM guru WHERE user_id='{$_SESSION['id']}'"))['id'];

// Ambil riwayat pembayaran siswa yang diajar
$data = mysqli_query($koneksi, "
    SELECT p.*, u.nama as nama_siswa, pl.nama_program 
    FROM pembayaran p
    JOIN siswa s ON p.siswa_id = s.id
    JOIN users u ON s.user_id = u.id
    JOIN program_les pl ON s.program_les_id = pl.id
    WHERE p.guru_id='$guru_id'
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
                <h4>Riwayat Pembayaran Siswa</h4>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Bulan</th>
                            <th>Nama Siswa</th>
                            <th>Program Les</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('F Y', strtotime($row['bulan'])) ?></td>
                            <td><?= $row['nama_siswa'] ?></td>
                            <td><?= $row['nama_program'] ?></td>
                            <td>Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                            <td><?= ucfirst($row['metode_bayar']) ?></td>
                            <td>
                                <?php if ($row['status'] == 'lunas') { ?>
                                    <span class="badge bg-success">Lunas</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php } ?>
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
