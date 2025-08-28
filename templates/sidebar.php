<?php 
$current_page = basename($_SERVER['PHP_SELF']); 
?>

<!-- Sidebar -->
<nav id="sidebar" class="bg-dark text-white">
    <div class="p-3 fw-bold border-bottom border-secondary">Menu</div>
    <div class="list-group list-group-flush">
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <a href="dashboard.php" class="list-group-item list-group-item-action <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="guru.php" class="list-group-item list-group-item-action <?= ($current_page == 'guru.php') ? 'active' : '' ?>">
                <i class="bi bi-person-badge me-2"></i> Data Guru
            </a>
            <a href="siswa.php" class="list-group-item list-group-item-action <?= ($current_page == 'siswa.php') ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i> Data Siswa
            </a>
            <a href="program_les.php" class="list-group-item list-group-item-action <?= ($current_page == 'program_les.php') ? 'active' : '' ?>">
                <i class="bi bi-journal me-2"></i> Program Les
            </a>
            <a href="pembayaran.php" class="list-group-item list-group-item-action <?= ($current_page == 'pembayaran.php') ? 'active' : '' ?>">
                <i class="bi bi-cash me-2"></i> Pembayaran
            </a>
            <a href="pengeluaran.php" class="list-group-item list-group-item-action <?= ($current_page == 'pengeluaran.php') ? 'active' : '' ?>">
                <i class="bi bi-wallet2 me-2"></i> Pengeluaran
            </a>
            <a href="laporan.php" class="list-group-item list-group-item-action <?= ($current_page == 'laporan.php') ? 'active' : '' ?>">
                <i class="bi bi-graph-up me-2"></i> Laporan
            </a>
            <a href="belum_bayar.php" class="list-group-item list-group-item-action <?= ($current_page == 'belum_bayar.php') ? 'active' : '' ?>">
                <i class="bi bi-exclamation-circle me-2"></i> Belum Bayar Bulan Ini
            </a>
            <a href="pesan.php" class="list-group-item list-group-item-action <?= ($current_page == 'pesan.php') ? 'active' : '' ?>">
                <i class="bi bi-chat-dots me-2"></i> Pesan
            </a>
            <a href="profil.php" class="list-group-item list-group-item-action <?= ($current_page == 'profil.php') ? 'active' : '' ?>">
                <i class="bi bi-person-circle me-2"></i> Profil
            </a>

        <?php elseif ($_SESSION['role'] == 'guru'): ?>
            <a href="dashboard.php" class="list-group-item list-group-item-action <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="input_pembayaran.php" class="list-group-item list-group-item-action <?= ($current_page == 'input_pembayaran.php') ? 'active' : '' ?>">
                <i class="bi bi-cash-stack me-2"></i> Input Pembayaran
            </a>
            <a href="riwayat_pembayaran.php" class="list-group-item list-group-item-action <?= ($current_page == 'riwayat_pembayaran.php') ? 'active' : '' ?>">
                <i class="bi bi-clock-history me-2"></i> Riwayat Pembayaran
            </a>
            <a href="pesan.php" class="list-group-item list-group-item-action <?= ($current_page == 'pesan.php') ? 'active' : '' ?>">
                <i class="bi bi-chat-dots me-2"></i> Pesan
            </a>
            <a href="profil.php" class="list-group-item list-group-item-action <?= ($current_page == 'profil.php') ? 'active' : '' ?>">
                <i class="bi bi-person-circle me-2"></i> Profil
            </a>

        <?php elseif ($_SESSION['role'] == 'siswa'): ?>
            <a href="dashboard.php" class="list-group-item list-group-item-action <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="riwayat_pembayaran.php" class="list-group-item list-group-item-action <?= ($current_page == 'riwayat_pembayaran.php') ? 'active' : '' ?>">
                <i class="bi bi-clock-history me-2"></i> Riwayat Pembayaran
            </a>
            <a href="pesan.php" class="list-group-item list-group-item-action <?= ($current_page == 'pesan.php') ? 'active' : '' ?>">
                <i class="bi bi-chat-dots me-2"></i> Pesan
            </a>
            <a href="profil.php" class="list-group-item list-group-item-action <?= ($current_page == 'profil.php') ? 'active' : '' ?>">
                <i class="bi bi-person-circle me-2"></i> Profil
            </a>
        <?php endif; ?>

        <a href="#" class="list-group-item list-group-item-action bg-danger text-white mt-3" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>

    <div class="p-3 text-white border-top border-secondary">
        <div id="sidebarDate" class="fw-bold"></div>
        <div id="sidebarTime" style="font-size: 0.85rem; opacity: 0.9;"></div>
    </div>
</nav>

<!-- Modal Logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel"><i class="bi bi-box-arrow-right"></i> Konfirmasi Logout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin keluar dari sistem?
                <br><br>
                <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>, Anda akan diarahkan ke halaman login.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="../../logout.php" class="btn btn-danger">Ya, Logout</a>
            </div>
        </div>
    </div>
</div>

<script>
function updateSidebarDateTime() {
    const now = new Date();
    const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('sidebarDate').textContent = now.toLocaleDateString('id-ID', dateOptions);
    const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit' };
    document.getElementById('sidebarTime').textContent = now.toLocaleTimeString('id-ID', timeOptions);
}
setInterval(updateSidebarDateTime, 1000);
updateSidebarDateTime();
</script>