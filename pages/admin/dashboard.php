<?php
$title = "Dashboard Admin";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Hitung ringkasan keuangan
$bulan_ini = date('m');
$tahun_ini = date('Y');

$pemasukan = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT SUM(nominal) as total 
    FROM pembayaran 
    WHERE status='lunas' AND MONTH(bulan)='$bulan_ini' AND YEAR(bulan)='$tahun_ini'
"))['total'] ?: 0;

$pengeluaran = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT SUM(jumlah) as total 
    FROM pengeluaran 
    WHERE MONTH(tanggal)='$bulan_ini' AND YEAR(tanggal)='$tahun_ini'
"))['total'] ?: 0;

$saldo = $pemasukan - $pengeluaran;

$siswa_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa WHERE status='aktif'"))['total'] ?: 0;

// Siswa belum bayar bulan ini
$siswa_belum_bayar = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COUNT(*) as total FROM siswa s 
    LEFT JOIN pembayaran p ON s.id = p.siswa_id AND MONTH(p.bulan)='$bulan_ini' AND YEAR(p.bulan)='$tahun_ini' AND p.status='lunas'
    WHERE p.id IS NULL
"))['total'] ?: 0;

// ---------------- Grafik 6 bulan terakhir ----------------
$bulanLabels = [];
$pemasukanData = [];
$pengeluaranData = [];

for ($i = 5; $i >= 0; $i--) {
    $bulan = date("m", strtotime("-$i month"));
    $tahun = date("Y", strtotime("-$i month"));
    $nama_bulan = date("M Y", strtotime("-$i month"));

    // Pemasukan
    $pem = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT SUM(nominal) as total FROM pembayaran 
        WHERE status='lunas' AND MONTH(bulan)='$bulan' AND YEAR(bulan)='$tahun'
    "))['total'] ?: 0;

    // Pengeluaran
    $peng = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT SUM(jumlah) as total FROM pengeluaran 
        WHERE MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'
    "))['total'] ?: 0;

    $bulanLabels[] = $nama_bulan;
    $pemasukanData[] = $pem;
    $pengeluaranData[] = $peng;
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
                <h4>Selamat Datang, <?= $_SESSION['nama'] ?></h4>
                <hr>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white shadow">
                            <div class="card-body">
                                <h6>Pemasukan Bulan Ini</h6>
                                <h4>Rp <?= number_format($pemasukan, 0, ',', '.') ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white shadow">
                            <div class="card-body">
                                <h6>Pengeluaran Bulan Ini</h6>
                                <h4>Rp <?= number_format($pengeluaran, 0, ',', '.') ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white shadow">
                            <div class="card-body">
                                <h6>Saldo Bersih</h6>
                                <h4>Rp <?= number_format($saldo, 0, ',', '.') ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark shadow">
                            <div class="card-body">
                                <h6>Siswa Aktif</h6>
                                <h4><?= $siswa_aktif ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

               <!-- Notifikasi -->
                <div class="mt-4">
                    <div class="card shadow">
                        <div class="card-header bg-info text-white fw-bold">
                            <i class="bi bi-bell-fill"></i> Notifikasi Cepat
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-exclamation-circle text-danger"></i> Siswa belum bayar bulan ini</span>
                                <span class="badge bg-danger rounded-pill"><?= $siswa_belum_bayar ?></span>
                            </li>
                            <li class="list-group-item">
                                <a href="pembayaran.php" class="text-decoration-none">
                                    <i class="bi bi-cash-coin text-success"></i> Lihat & konfirmasi pembayaran pending
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="card shadow">
                        <div class="card-header bg-success text-white fw-bold">
                            <i class="bi bi-bar-chart-line"></i> Grafik Keuangan 6 Bulan Terakhir
                        </div>
                        <div class="card-body">
                            <canvas id="grafikKeuangan" height="100"></canvas>
                        </div>
                    </div>
                </div>



            </div>

        </div>
    </div>
</div>
<?php include '../../templates/footer.php'; ?>
