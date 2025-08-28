<?php
$title = "Dashboard Siswa";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Ambil ID siswa
$siswa_id = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id FROM siswa WHERE user_id='{$_SESSION['id']}'"))['id'];

// Ambil program les dan guru
$info = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT s.*, pl.nama_program, pl.tarif_bulanan, u2.nama as nama_guru
    FROM siswa s
    JOIN program_les pl ON s.program_les_id = pl.id
    JOIN guru g ON s.guru_id = g.id
    JOIN users u2 ON g.user_id = u2.id
    WHERE s.id='$siswa_id'
"));

// Cek status pembayaran bulan ini
$bulan_ini = date('Y-m-01'); // format YYYY-MM-01
$bayar = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT * FROM pembayaran 
    WHERE siswa_id='$siswa_id' AND bulan='$bulan_ini'
    LIMIT 1
"));

// Ambil riwayat pembayaran siswa
$riwayat = mysqli_query($koneksi, "
    SELECT * FROM pembayaran 
    WHERE siswa_id='$siswa_id'
    ORDER BY bulan DESC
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
                <h4>Halo, <?= $_SESSION['nama'] ?> (Siswa)</h4>
                <hr>
                
                <!-- Status Pembayaran Bulan Ini -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5>Status Pembayaran Bulan Ini: 
                            <?php if ($bayar && $bayar['status'] == 'lunas') { ?>
                                <span class="badge bg-success">LUNAS</span>
                            <?php } else { ?>
                                <span class="badge bg-danger">BELUM LUNAS</span>
                            <?php } ?>
                        </h5>
                        <p>Nominal Tagihan: <strong>Rp <?= number_format($info['tarif_bulanan'], 0, ',', '.') ?></strong></p>
                        <p>Program Les: <strong><?= $info['nama_program'] ?></strong></p>
                        <p>Guru Pengajar: <strong><?= $info['nama_guru'] ?></strong></p>
                    </div>
                </div>

                <!-- Riwayat Pembayaran -->
                <h5>Riwayat Pembayaran</h5>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Bulan</th>
                            <th>Tanggal Bayar</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no=1; 
                        while($row = mysqli_fetch_assoc($riwayat)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('F Y', strtotime($row['bulan'])) ?></td>
                            <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                            <td>Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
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
