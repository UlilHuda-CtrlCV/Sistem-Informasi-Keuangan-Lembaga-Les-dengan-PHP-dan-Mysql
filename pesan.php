<?php
include "../../config/koneksi.php";
session_start();

$role = $_SESSION['role'];
$user_id = $_SESSION['id'];

// -------------------- Kirim Pesan --------------------
if (isset($_POST['kirim'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi   = mysqli_real_escape_string($koneksi, $_POST['isi']);

    // Jika admin broadcast
    if ($role == 'admin' && isset($_POST['broadcast'])) {
        $tipe = 'broadcast';
        $penerima_id = null; // null = broadcast
        mysqli_query($koneksi, "INSERT INTO pesan (pengirim_id, penerima_id, judul, isi, tipe) VALUES ('$user_id', NULL, '$judul', '$isi', '$tipe')");
    }
    // Jika admin ke siswa belum bayar
    elseif ($role == 'admin' && isset($_POST['belum_bayar'])) {
        $siswaQuery = mysqli_query($koneksi, "
            SELECT s.id, u.id as user_id
            FROM siswa s 
            JOIN users u ON u.id = s.user_id
            WHERE s.id NOT IN (
                SELECT siswa_id FROM pembayaran WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())
            )
        ");
        while ($s = mysqli_fetch_assoc($siswaQuery)) {
            mysqli_query($koneksi, "INSERT INTO pesan (pengirim_id, penerima_id, judul, isi) VALUES ('$user_id', '".$s['user_id']."', '$judul', '$isi')");
        }
    }
    // Jika guru ke siswa
    elseif ($role == 'guru' && isset($_POST['siswa_id'])) {
        $penerima_id = $_POST['siswa_id'];
        mysqli_query($koneksi, "INSERT INTO pesan (pengirim_id, penerima_id, judul, isi) VALUES ('$user_id', '$penerima_id', '$judul', '$isi')");
    }

    echo "<div class='alert alert-success'>Pesan berhasil dikirim!</div>";
}

// -------------------- Ambil Pesan --------------------
if ($role == 'siswa') {
    // pesan untuk siswa (personal / broadcast)
    $pesan = mysqli_query($koneksi, "
        SELECT p.*, u.nama as pengirim 
        FROM pesan p
        JOIN users u ON p.pengirim_id = u.id
        WHERE (p.penerima_id = '$user_id' OR p.tipe = 'broadcast')
        ORDER BY p.created_at DESC
    ");
} else {
    // pesan yang dikirim sendiri
    $pesan = mysqli_query($koneksi, "
        SELECT p.*, u.nama as penerima 
        FROM pesan p
        LEFT JOIN users u ON p.penerima_id = u.id
        WHERE p.pengirim_id = '$user_id'
        ORDER BY p.created_at DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pesan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3><i class="bi bi-chat-dots"></i> Pesan</h3>

    <?php if ($role == 'admin' || $role == 'guru') { ?>
    <!-- Form Kirim Pesan -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Kirim Pesan</div>
        <div class="card-body">
            <form method="post">
                <div class="mb-2">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Isi Pesan</label>
                    <textarea name="isi" class="form-control" required></textarea>
                </div>

                <?php if ($role == 'admin') { ?>
                    <button type="submit" name="broadcast" class="btn btn-success">Kirim ke Semua User</button>
                    <button type="submit" name="belum_bayar" class="btn btn-warning">Kirim ke Siswa Belum Bayar</button>
                <?php } elseif ($role == 'guru') { ?>
                    <div class="mb-2">
                        <label>Pilih Siswa</label>
                        <select name="siswa_id" class="form-control" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php
                            $siswaQ = mysqli_query($koneksi, "
                                SELECT u.id, u.nama 
                                FROM siswa s
                                JOIN users u ON u.id=s.user_id
                                JOIN guru g ON g.program_les_id=s.program_les_id
                                WHERE g.user_id='$user_id'
                            ");
                            while ($s = mysqli_fetch_assoc($siswaQ)) {
                                echo "<option value='".$s['id']."'>".$s['nama']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" name="kirim" class="btn btn-primary">Kirim Pesan</button>
                <?php } ?>
            </form>
        </div>
    </div>
    <?php } ?>

    <!-- List Pesan -->
    <div class="card">
        <div class="card-header bg-dark text-white">Daftar Pesan</div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Judul</th>
                    <th>Isi</th>
                    <th><?= ($role=='siswa') ? 'Dari' : 'Kepada' ?></th>
                    <th>Tanggal</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($pesan)) { ?>
                <tr>
                    <td><?= $row['judul'] ?></td>
                    <td><?= $row['isi'] ?></td>
                    <td><?= ($role=='siswa') ? $row['pengirim'] : ($row['penerima'] ?? 'Semua User') ?></td>
                    <td><?= $row['created_at'] ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>
