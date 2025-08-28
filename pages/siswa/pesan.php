<?php
$title = "Pesan Siswa";
include '../../templates/header.php';
include '../../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../../index.php");
    exit;
}

$siswa_id = $_SESSION['id'];

// Ambil:
// 1. Pesan pribadi untuk saya
// 2. Pesan broadcast (hanya 1 instance)
$query = "
    SELECT 
        p.id,
        p.judul,
        p.isi,
        p.tipe,
        p.created_at,
        COALESCE(u.nama, 'Admin') AS pengirim
    FROM pesan p
    LEFT JOIN users u ON p.pengirim_id = u.id
    WHERE 
        p.penerima_id = '$siswa_id'           -- Pesan pribadi
        OR 
        p.tipe = 'broadcast'                  -- Broadcast (hanya 1 baris)
    ORDER BY p.created_at DESC
";

$pesan = mysqli_query($koneksi, $query);
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 p-0">
            <?php include '../../templates/sidebar.php'; ?>
        </div>

        <div class="col-lg-10 p-0">
            <?php include '../../templates/topbar.php'; ?>

            <div class="p-4">
                <h4><i class="bi bi-chat-dots"></i> Kotak Masuk</h4>
                <hr>

                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">Pesan Anda</div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($pesan) > 0): ?>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Dari</th>
                                    <th>Judul</th>
                                    <th>Isi</th>
                                    <th>Tanggal</th>
                                </tr>
                                <?php while($row = mysqli_fetch_assoc($pesan)): ?>
                                <tr>
                                    <td>
                                        <?php if ($row['tipe'] == 'broadcast'): ?>
                                            <span class="badge bg-warning">semua siswa</span>
                                        <?php else: ?>
                                            <?= htmlspecialchars($row['pengirim']) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['judul']) ?></td>
                                    <td><?= nl2br(htmlspecialchars($row['isi'])) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </table>
                        <?php else: ?>
                            <p class="text-muted">Belum ada pesan.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../templates/footer.php'; ?>