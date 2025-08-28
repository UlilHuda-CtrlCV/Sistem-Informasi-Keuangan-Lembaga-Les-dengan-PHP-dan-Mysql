<?php
$title = "Input Pembayaran";
include '../../templates/header.php';
include '../../config/koneksi.php';

// Ambil daftar siswa yang diajar guru ini
$guru_id = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id FROM guru WHERE user_id='{$_SESSION['id']}'"))['id'];
$siswaList = mysqli_query($koneksi, "
    SELECT s.id, u.nama, p.tarif_bulanan 
    FROM siswa s 
    JOIN users u ON s.user_id = u.id
    JOIN program_les p ON s.program_les_id = p.id
    WHERE s.guru_id='$guru_id'
");


// Simpan pembayaran
if (isset($_POST['tambah'])) {
    $siswa_id = intval($_POST['siswa_id']);
    $bulan = $_POST['bulan'] . "-01";
    $metode = mysqli_real_escape_string($koneksi, $_POST['metode_bayar']);
    $catatan = mysqli_real_escape_string($koneksi, $_POST['catatan']);

    // Ambil tarif program sesuai siswa
    $getTarif = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT p.tarif_bulanan 
        FROM siswa s 
        JOIN program_les p ON s.program_les_id = p.id
        WHERE s.id=$siswa_id
    "));
    $nominal = $getTarif['tarif_bulanan'];

    mysqli_query($koneksi, "INSERT INTO pembayaran 
        (siswa_id, guru_id, bulan, nominal, metode_bayar, catatan, status, admin_confirmed) 
        VALUES ('$siswa_id','$guru_id','$bulan','$nominal','$metode','$catatan','pending',0)");
    header("Location: input_pembayaran.php");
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
                <h4>Input Pembayaran Siswa</h4>
                <form method="post">
                    <div class="mb-3">
                        <label>Siswa</label>
                        <select name="siswa_id" id="siswaSelect" class="form-control" required>
                            <option value="">Pilih Siswa</option>
                            <?php while($s = mysqli_fetch_assoc($siswaList)) { ?>
                                <option value="<?= $s['id'] ?>" data-tarif="<?= $s['tarif_bulanan'] ?>">
                                    <?= $s['nama'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Bulan Pembayaran</label>
                        <input type="month" name="bulan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nominal</label>
                        <input type="number" name="nominal" id="nominalInput" class="form-control" readonly required>
                    </div>

                    <div class="mb-3">
                        <label>Metode Bayar</label>
                        <select name="metode_bayar" class="form-control" required>
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer</option>
                            <option value="e-wallet">E-Wallet</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Catatan</label>
                        <textarea name="catatan" class="form-control"></textarea>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('siswaSelect').addEventListener('change', function() {
    var tarif = this.options[this.selectedIndex].getAttribute('data-tarif');
    document.getElementById('nominalInput').value = tarif ? tarif : '';
});
</script>

<?php include '../../templates/footer.php'; ?>
