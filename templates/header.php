<?php
if (!isset($_SESSION)) {
    session_start();
}
if (!isset($_SESSION['role'])) {
    header("Location: ../../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Sistem Keuangan' ?></title>

    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ✅ Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 56px;
        }

        .wrapper {
            display: flex;
            flex: 1;
            min-height: calc(100vh - 56px);
            margin-top: 56px;
        }

        #sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            top: 56px;
            left: 0;
            z-index: 1000;
            background-color: #343a40;
            transition: transform 0.3s ease;
            transform: translateX(0);
        }

        #sidebar.collapsed {
            transform: translateX(-250px);
        }

        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            transition: margin-left 0.3s ease;
        }

        body {
            padding-top: 20px;
            transition: padding-left 0.3s ease;
        }

        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
            width: 100%;
            max-width: none;
        }

        .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
            width: 100%;
        }

        .col-lg-2 {
            flex: 0 0 250px !important;
            max-width: 250px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            position: relative;
            z-index: 999; 
        }

        .col-lg-10 {
            flex: 1;
            padding-left: 20px !important;
            padding-right: 20px !important;
        }

        footer {
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            background-color: #f8f9fa;
            padding: 15px 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
        }

        #overlay {
            position: fixed;
            top: 56px;
            left: 0;
            width: 100%;
            height: calc(100vh - 56px);
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 998;
            display: none;
        }

        #overlay.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-250px);
            }
            #sidebar:not(.collapsed) {
                transform: translateX(0);
            }
            .main-content, footer {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
<div class="wrapper">