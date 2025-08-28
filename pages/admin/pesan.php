<?php
$title = "Pesan Admin";
include '../../templates/header.php';
include '../../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../index.php");
    exit;
}

$admin_id = $_SESSION['id'];

// Ambil semua siswa (untuk pilih penerima)
$semuaSiswa = mysqli_query($koneksi, "
    SELECT u.id, u.nama 
    FROM users u 
    WHERE u.role = 'siswa' 
    ORDER BY u.nama
");

// ------------------- Kirim Pesan -------------------
$alert = '';

if (isset($_POST['kirim'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi   = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $tipe  = $_POST['tipe']; // 'biasa', 'broadcast'

    if ($tipe === 'biasa') {
        $penerima_id = intval($_POST['penerima_id']);
        $query = "INSERT INTO pesan (pengirim_id, penerima_id, judul, isi, tipe) 
                  VALUES ('$admin_id', '$penerima_id', '$judul', '$isi', 'biasa')";
        
        if (mysqli_query($koneksi, $query)) {
            $alert = "Pesan pribadi berhasil dikirim.";
        } else {
            $alert = "Gagal mengirim pesan.";
        }

    } elseif ($tipe === 'broadcast') {
        // Hanya simpan 1 kali pesan broadcast
        $query = "INSERT INTO pesan (pengirim_id, penerima_id, judul, isi, tipe) 
                  VALUES ('$admin_id', NULL, '$judul', '$isi', 'broadcast')";
        
        if (mysqli_query($koneksi, $query)) {
            $alert = "Pesan broadcast berhasil dikirim ke semua siswa (hanya 1 entri).";
        } else {
            $alert = "Gagal mengirim broadcast.";
        }
    }
}

// ------------------- Ambil Pesan yang Dikirim Admin -------------------
$pesan = mysqli_query($koneksi, "
    SELECT p.*, 
           COALESCE(u.nama, 'Semua Siswa') as penerima_nama
    FROM pesan p
    LEFT JOIN users u ON p.penerima_id = u.id
    WHERE p.pengirim_id = '$admin_id'
    ORDER BY p.created_at DESC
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
                <h4><i class="bi bi-envelope"></i> Pesan (Admin)</h4>
                <hr>

                <!-- Alert -->
                <?php if ($alert): ?>
                    <div id="alert-message" class="position-fixed top-50 start-50 translate-middle" style="z-index: 1050;">
                        <div class="alert alert-info alert-dismissible fade show text-center mx-auto" 
                             style="min-width: 300px; max-width: 500px;" role="alert">
                            <?= $alert ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                    <script>
                        setTimeout(() => {
                            const el = document.getElementById('alert-message');
                            if (el) new bootstrap.Alert(el.querySelector('.alert')).close();
                        }, 3000);
                    </script>
                <?php endif; ?>

                <!-- Form Kirim -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white fw-bold">Kirim Pesan</div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Jenis Pesan</label>
                                <select name="tipe" class="form-control" id="jenisPesan" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="biasa">Pesan Pribadi</option>
                                    <option value="broadcast">Broadcast (1 pesan untuk semua)</option>
                                </select>
                            </div>

                            <div class="mb-3" id="penerimaField" style="display: none;">
                                <label class="form-label">Kepada</label>
                                <select name="penerima_id" class="form-control">
                                    <option value="">-- Pilih Siswa --</option>
                                    <?php while($s = mysqli_fetch_assoc($semuaSiswa)): ?>
                                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nama']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Judul</label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Isi</label>
                                <textarea name="isi" class="form-control" rows="4" required></textarea>
                            </div>

                            <button type="submit" name="kirim" class="btn btn-success">
                                <i class="bi bi-send me-1"></i> Kirim
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Riwayat -->
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">Riwayat Pesan</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Judul</th>
                                <th>Isi</th>
                                <th>Kepada</th>
                                <th>Jenis</th>
                                <th>Tanggal</th>
                            </tr>
                            <?php while($row = mysqli_fetch_assoc($pesan)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['judul']) ?></td>
                                <td><?= nl2br(htmlspecialchars($row['isi'])) ?></td>
                                <td><?= htmlspecialchars($row['penerima_nama']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['tipe'] == 'broadcast' ? 'warning' : 'info' ?>">
                                        <?= ucfirst($row['tipe']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('jenisPesan').addEventListener('change', function () {
        document.getElementById('penerimaField').style.display = this.value === 'biasa' ? 'block' : 'none';
    });
</script>

<?php include '../../templates/footer.php'; ?>