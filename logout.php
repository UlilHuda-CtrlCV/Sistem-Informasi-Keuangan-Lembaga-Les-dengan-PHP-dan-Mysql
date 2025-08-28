<?php
session_start();

// Cek apakah user benar-benar login
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: index.php?status=logout");
exit;
?>