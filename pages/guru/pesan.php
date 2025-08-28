<?php
$title = "Pesan Guru";
include '../../templates/header.php';
include '../../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'guru') {
    header("Location: ../../index.php");
    exit;
}

$guru_id = $_SESSION['id'];

// Ambil siswa yang diajar guru ini
$siswaResult = mysqli_query($koneksi, "
    SELECT s.id, u.nama, u.id as user_id
    FROM siswa s
    JOIN users u ON u.id = s.user_id
    WHERE s.program_les_id = (SELECT program_les_id FROM guru WHERE user_id='$guru_id')
");

// -------------------- Kirim Pesan --------------------
$alert = '';
if (isset($_POST['kirim'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi   = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $penerima = $_POST['penerima_id'];

    $result = mysqli_query($koneksi, "INSERT INTO pesan (pengirim_id, penerima_id, judul, isi) 
                            VALUES ('$guru_id', '$penerima', '$judul', '$isi')");

    if ($result) {
        $alert = "Pesan berhasil dikirim!";
    } else {
        $alert = "Gagal mengirim pesan.";
    }
}

// -------------------- Ambil Pesan --------------------
$pesan = mysqli_query($koneksi, "
    SELECT p.*, u.nama as penerima
    FROM pesan p
    LEFT JOIN users u ON p.penerima_id = u.id
    WHERE p.pengirim_id = '$guru_id'
    ORDER BY p.created_at DESC
");
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 p-0">
            <?php include '../../templates/sidebar.php'; ?>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 p-0">
            <?php include '../../templates/topbar.php'; ?>

            <div class="p-4">
                <h4><i class="bi bi-chat-dots"></i> Pesan (Guru)</h4>
                <hr>

                <!-- Floating Alert (muncul di tengah layar, sementara) -->
                <?php if ($alert): ?>
                    <div id="alert-message" class="position-fixed top-50 start-50 translate-middle" style="z-index: 1050;">
                        <div class="alert <?= strpos($alert, 'berhasil') !== false ? 'alert-success' : 'alert-danger' ?> 
                                     alert-dismissible fade show text-center mx-auto" 
                             style="min-width: 300px; max-width: 400px;" role="alert">
                            <?= htmlspecialchars($alert) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>

                    <script>
                        // Hilangkan alert otomatis setelah 2.5 detik
                        setTimeout(() => {
                            const alertEl = document.getElementById('alert-message');
                            if (alertEl) {
                                const alert = new bootstrap.Alert(alertEl.querySelector('.alert'));
                                alert.close();
                            }
                        }, 2500);
                    </script>
                <?php endif; ?>

                <!-- Form Kirim Pesan -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white fw-bold">Kirim Pesan ke Siswa</div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Judul</label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Isi Pesan</label>
                                <textarea name="isi" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kepada</label>
                                <select name="penerima_id" class="form-control" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    <?php 
                                    // Reset pointer untuk loop ulang
                                    mysqli_data_seek($siswaResult, 0);
                                    while($s = mysqli_fetch_assoc($siswaResult)) { ?>
                                        <option value="<?= $s['user_id'] ?>"><?= htmlspecialchars($s['nama']) ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <button type="submit" name="kirim" class="btn btn-success">
                                <i class="bi bi-send me-1"></i> Kirim
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Daftar Pesan -->
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">Daftar Pesan yang Dikirim</div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($pesan) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Judul</th>
                                            <th>Isi</th>
                                            <th>Kepada</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_assoc($pesan)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['judul']) ?></td>
                                                <td><?= nl2br(htmlspecialchars($row['isi'])) ?></td>
                                                <td><?= htmlspecialchars($row['penerima']) ?></td>
                                                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Belum ada pesan yang dikirim.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>