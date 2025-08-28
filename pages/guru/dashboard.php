<?php
$title = "Dashboard Guru";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Ambil ID guru
$guru_id = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id FROM guru WHERE user_id='{$_SESSION['id']}'"))['id'];

// Hitung jumlah siswa yang diajar
$jumlah_siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COUNT(*) as total FROM siswa WHERE guru_id='$guru_id' AND status='aktif'
"))['total'] ?: 0;

// Hitung siswa belum bayar bulan ini
$bulan_ini = date('m');
$tahun_ini = date('Y');
$siswa_belum_bayar = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COUNT(*) as total FROM siswa s
    LEFT JOIN pembayaran p ON s.id = p.siswa_id 
        AND MONTH(p.bulan)='$bulan_ini' 
        AND YEAR(p.bulan)='$tahun_ini' 
        AND p.status='lunas'
    WHERE s.guru_id='$guru_id' AND p.id IS NULL
"))['total'] ?: 0;

// Ambil daftar siswa untuk tabel
$daftar_siswa = mysqli_query($koneksi, "
    SELECT s.id, u.nama, pl.nama_program,
        (SELECT status FROM pembayaran 
         WHERE siswa_id=s.id AND MONTH(bulan)='$bulan_ini' AND YEAR(bulan)='$tahun_ini' LIMIT 1) as status_bayar
    FROM siswa s
    JOIN users u ON s.user_id = u.id
    JOIN program_les pl ON s.program_les_id = pl.id
    WHERE s.guru_id='$guru_id'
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
                <h4>Halo, <?= $_SESSION['nama'] ?> (Guru)</h4>
                <hr>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card bg-info text-white shadow">
                            <div class="card-body">
                                <h6>Jumlah Siswa yang Diajar</h6>
                                <h4><?= $jumlah_siswa ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-warning text-dark shadow">
                            <div class="card-body">
                                <h6>Siswa Belum Bayar Bulan Ini</h6>
                                <h4><?= $siswa_belum_bayar ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Daftar Siswa -->
                <div class="mt-4">
                    <h5>Daftar Siswa & Status Bayar</h5>
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Program Les</th>
                                <th>Status Bayar Bulan Ini</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; while($row=mysqli_fetch_assoc($daftar_siswa)) { ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['nama_program'] ?></td>
                                <td>
                                    <?php if ($row['status_bayar'] == 'lunas') { ?>
                                        <span class="badge bg-success">Lunas</span>
                                    <?php } elseif ($row['status_bayar'] == 'pending') { ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger">Belum Lunas</span>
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
</div>
<?php include '../../templates/footer.php'; ?>
