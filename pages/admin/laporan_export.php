<?php
require '../../config/koneksi.php';
require '../../vendor/autoload.php'; 

use Dompdf\Dompdf;

$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];

// Ambil data pemasukan
$pemasukan = mysqli_query($koneksi, "
    SELECT p.*, u.nama as nama_siswa, pl.nama_program
    FROM pembayaran p
    JOIN siswa s ON p.siswa_id = s.id
    JOIN users u ON s.user_id = u.id
    JOIN program_les pl ON s.program_les_id = pl.id
    WHERE p.status='lunas'
    AND MONTH(p.bulan)='$bulan' AND YEAR(p.bulan)='$tahun'
");

// Ambil data pengeluaran
$pengeluaran = mysqli_query($koneksi, "
    SELECT pe.*, k.nama_kategori, u.nama as nama_admin
    FROM pengeluaran pe
    JOIN kategori_pengeluaran k ON pe.kategori_id = k.id
    JOIN users u ON pe.created_by = u.id
    WHERE MONTH(pe.tanggal)='$bulan' AND YEAR(pe.tanggal)='$tahun'
");

// Hitung total
$total_pemasukan = 0;
$data_pemasukan = [];
while($row = mysqli_fetch_assoc($pemasukan)) {
    $total_pemasukan += $row['nominal'];
    $data_pemasukan[] = $row;
}

$total_pengeluaran = 0;
$data_pengeluaran = [];
while($row = mysqli_fetch_assoc($pengeluaran)) {
    $total_pengeluaran += $row['jumlah'];
    $data_pengeluaran[] = $row;
}

$saldo_bersih = $total_pemasukan - $total_pengeluaran;

// Format bulan
$nama_bulan = date('F', mktime(0, 0, 0, $bulan, 10));

// ---------------- HTML Laporan ----------------
ob_start();
?>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h2, h4 { text-align: center; margin: 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    th { background: #f2f2f2; }
    .summary { margin-top: 15px; }
</style>

<h2>LAPORAN KEUANGAN</h2>
<h4>Bulan <?= $nama_bulan ?> <?= $tahun ?></h4>
<hr>

<h4>Pemasukan</h4>
<table>
    <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Program</th>
        <th>Nominal</th>
    </tr>
    <?php if (!empty($data_pemasukan)) { $no=1; foreach($data_pemasukan as $row): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama_siswa'] ?></td>
        <td><?= $row['nama_program'] ?></td>
        <td>Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
    </tr>
    <?php endforeach; } else { ?>
    <tr><td colspan="4" style="text-align:center">Tidak ada pemasukan</td></tr>
    <?php } ?>
</table>

<h4>Pengeluaran</h4>
<table>
    <tr>
        <th>No</th>
        <th>Kategori</th>
        <th>Deskripsi</th>
        <th>Jumlah</th>
    </tr>
    <?php if (!empty($data_pengeluaran)) { $no=1; foreach($data_pengeluaran as $row): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama_kategori'] ?></td>
        <td><?= $row['deskripsi'] ?></td>
        <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
    </tr>
    <?php endforeach; } else { ?>
    <tr><td colspan="4" style="text-align:center">Tidak ada pengeluaran</td></tr>
    <?php } ?>
</table>

<h4>Ringkasan Keuangan</h4>
<table>
    <tr>
        <th>Total Pemasukan</th>
        <td>Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></td>
    </tr>
    <tr>
        <th>Total Pengeluaran</th>
        <td>Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></td>
    </tr>
    <tr>
        <th>Saldo Bersih</th>
        <td><strong>Rp <?= number_format($saldo_bersih, 0, ',', '.') ?></strong></td>
    </tr>
</table>

<?php
$html = ob_get_clean();

// ---------------- DOMPDF ----------------
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("laporan_keuangan_$bulan-$tahun.pdf", ["Attachment" => true]);
exit;
