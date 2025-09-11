<?php
$title = "Laporan Keuangan";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Ambil filter bulan & tahun dari form
$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Hitung total pemasukan (pembayaran siswa) yang sudah lunas
$pemasukan = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT SUM(nominal) as total 
    FROM pembayaran 
    WHERE status='lunas' 
    AND MONTH(bulan)='$bulan_filter' 
    AND YEAR(bulan)='$tahun_filter'
"))['total'];

// Hitung total pengeluaran
$pengeluaran = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT SUM(jumlah) as total 
    FROM pengeluaran 
    WHERE MONTH(tanggal)='$bulan_filter' 
    AND YEAR(tanggal)='$tahun_filter'
"))['total'];

// Hitung saldo bersih
$saldo_bersih = ($pemasukan ?: 0) - ($pengeluaran ?: 0);

// Ambil daftar pembayaran
$daftar_pemasukan = mysqli_query($koneksi, "
    SELECT p.*, u.nama as nama_siswa, pl.nama_program
    FROM pembayaran p
    JOIN siswa s ON p.siswa_id = s.id
    JOIN users u ON s.user_id = u.id
    JOIN program_les pl ON s.program_les_id = pl.id
    WHERE p.status='lunas'
    AND MONTH(p.bulan)='$bulan_filter' 
    AND YEAR(p.bulan)='$tahun_filter'
    ORDER BY p.bulan DESC
");

// Ambil daftar pengeluaran
$daftar_pengeluaran = mysqli_query($koneksi, "
    SELECT pe.*, k.nama_kategori, u.nama as nama_admin
    FROM pengeluaran pe
    JOIN kategori_pengeluaran k ON pe.kategori_id = k.id
    JOIN users u ON pe.created_by = u.id
    WHERE MONTH(pe.tanggal)='$bulan_filter' 
    AND YEAR(pe.tanggal)='$tahun_filter'
    ORDER BY pe.tanggal DESC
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

                <h4>Laporan Keuangan</h4>

                <!-- Filter -->
                <form method="get" class="row g-2 mb-4">
                    <div class="col-md-3">
                        <label>Bulan</label>
                        <select name="bulan" class="form-control">
                            <?php for($m=1;$m<=12;$m++): ?>
                                <option value="<?= sprintf("%02d",$m) ?>" <?= ($bulan_filter==sprintf("%02d",$m))?'selected':'' ?>>
                                    <?= date('F', mktime(0,0,0,$m,10)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Tahun</label>
                        <select name="tahun" class="form-control">
                            <?php for($y=date('Y');$y>=2020;$y--): ?>
                                <option value="<?= $y ?>" <?= ($tahun_filter==$y)?'selected':'' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">Tampilkan</button>
                    </div>
                </form>


                <!-- Ringkasan -->
                <div class="row text-white mb-4">
                    <div class="col-md-4">
                        <div class="card bg-success shadow">
                            <div class="card-body">
                                <h5>Pemasukan</h5>
                                <h4>Rp <?= number_format($pemasukan ?: 0,0,',','.') ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-danger shadow">
                            <div class="card-body">
                                <h5>Pengeluaran</h5>
                                <h4>Rp <?= number_format($pengeluaran ?: 0,0,',','.') ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-primary shadow">
                            <div class="card-body">
                                <h5>Saldo Bersih</h5>
                                <h4>Rp <?= number_format($saldo_bersih,0,',','.') ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Pemasukan -->
                <h5>Pemasukan (Pembayaran Siswa)</h5>
                <table class="table table-bordered table-striped mb-4">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Bulan</th>
                            <th>Nama Siswa</th>
                            <th>Program Les</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row=mysqli_fetch_assoc($daftar_pemasukan)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('F Y', strtotime($row['bulan'])) ?></td>
                            <td><?= $row['nama_siswa'] ?></td>
                            <td><?= $row['nama_program'] ?></td>
                            <td>Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                            <td><?= ucfirst($row['metode_bayar']) ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <!-- Tabel Pengeluaran -->
                <h5>Pengeluaran</h5>
                <table class="table table-bordered table-striped">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Input Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row=mysqli_fetch_assoc($daftar_pengeluaran)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                            <td><?= $row['nama_kategori'] ?></td>
                            <td><?= $row['deskripsi'] ?></td>
                            <td>Rp <?= number_format($row['jumlah'],0,',','.') ?></td>
                            <td><?= ucfirst($row['metode_bayar']) ?></td>
                            <td><?= $row['nama_admin'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <!-- Tombol Ekspor -->
                <div class="mb-3">
                    <a href="laporan_export.php?bulan=<?= $bulan_filter ?>&tahun=<?= $tahun_filter ?>&tipe=pdf" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> Ekspor PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../../templates/footer.php'; ?>
