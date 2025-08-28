<?php
$title = "Belum Bayar Bulan Ini";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Tentukan bulan & tahun saat ini
$bulan_ini = date('m');
$tahun_ini = date('Y');

// Ambil data filter dari form
$filter_program = isset($_GET['program']) ? intval($_GET['program']) : 0;
$filter_guru = isset($_GET['guru']) ? intval($_GET['guru']) : 0;
$filter_nama = isset($_GET['nama']) ? mysqli_real_escape_string($koneksi, $_GET['nama']) : "";

// Ambil daftar program les untuk filter
$programList = mysqli_query($koneksi, "SELECT id, nama_program FROM program_les WHERE status='aktif'");

// Ambil daftar guru untuk filter
$guruList = mysqli_query($koneksi, "
    SELECT g.id, u.nama 
    FROM guru g
    JOIN users u ON g.user_id = u.id
    WHERE g.status='aktif'
");

// Query dasar siswa belum bayar
$query = "
    SELECT s.id, u.nama as nama_siswa, pl.nama_program, g.id as guru_id, ug.nama as nama_guru
    FROM siswa s
    JOIN users u ON s.user_id = u.id
    JOIN program_les pl ON s.program_les_id = pl.id
    LEFT JOIN guru g ON s.guru_id = g.id
    LEFT JOIN users ug ON g.user_id = ug.id
    WHERE s.status='aktif'
      AND NOT EXISTS (
        SELECT 1 FROM pembayaran p
        WHERE p.siswa_id = s.id
          AND MONTH(p.bulan) = '$bulan_ini'
          AND YEAR(p.bulan) = '$tahun_ini'
          AND p.status = 'lunas'
      )
";

// Tambahkan filter jika ada
if ($filter_program > 0) {
    $query .= " AND s.program_les_id = $filter_program";
}
if ($filter_guru > 0) {
    $query .= " AND s.guru_id = $filter_guru";
}
if (!empty($filter_nama)) {
    $query .= " AND u.nama LIKE '%$filter_nama%'";
}

$belum_bayar = mysqli_query($koneksi, $query);

?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 p-0">
            <?php include '../../templates/sidebar.php'; ?>
        </div>
        <div class="col-lg-10 p-0">
            <?php include '../../templates/topbar.php'; ?>
            <div class="p-4">
                <h4>Daftar Siswa Belum Bayar Bulan <?= date('F Y') ?></h4>
                <hr>

                <!-- Form Filter -->
                <form method="get" class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Program Les</label>
                        <select name="program" class="form-control">
                            <option value="0">Semua Program</option>
                            <?php while($p = mysqli_fetch_assoc($programList)) { ?>
                                <option value="<?= $p['id'] ?>" <?= $filter_program==$p['id']?'selected':'' ?>>
                                    <?= $p['nama_program'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Guru Pengampu</label>
                        <select name="guru" class="form-control">
                            <option value="0">Semua Guru</option>
                            <?php while($g = mysqli_fetch_assoc($guruList)) { ?>
                                <option value="<?= $g['id'] ?>" <?= $filter_guru==$g['id']?'selected':'' ?>>
                                    <?= $g['nama'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($filter_nama) ?>" class="form-control" placeholder="Cari nama siswa...">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">Terapkan Filter</button>
                        <a href="belum_bayar.php" class="btn btn-secondary">Reset</a>
                    </div>
                </form>

                <!-- Tabel Daftar Siswa -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Program Les</th>
                                <th>Guru Pengampu</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no=1; 
                            if (mysqli_num_rows($belum_bayar) > 0) {
                                while($row = mysqli_fetch_assoc($belum_bayar)) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['nama_siswa'] ?></td>
                                    <td><?= $row['nama_program'] ?></td>
                                    <td><?= $row['nama_guru'] ?: '-' ?></td>
                                    <td><span class="badge bg-danger">Belum Bayar</span></td>
                                </tr>
                            <?php } 
                            } else { ?>
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada siswa yang belum bayar sesuai filter 🔍</td>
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
