<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../classes/AutoCancel.php'; 
// --------------------------------------

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("Location: ../login.php");
    exit();
}
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header("Location: ../../index.php?pesan=belum_login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Agent System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>

    <nav class="navbar">
        <a href="dashboard.php" class="navbar-brand">
            ✈️ Travel App
        </a>

        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>

            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="kelola_layanan.php">Layanan</a>
                <a href="kelola_kendaraan.php">Armada</a>
                <a href="laporan.php">Laporan</a>
            <?php endif; ?>

            <?php if ($_SESSION['role'] == 'kasir'): ?>
                <a href="kelola_transaksi.php">Transaksi</a>
            <?php endif; ?>

            <?php if ($_SESSION['role'] == 'pelanggan'): ?>
                <a href="cari_tiket.php">Cari Tiket</a> <a href="riwayat.php">Riwayat
                    Saya</a>
            <?php endif; ?>

            <a href="../../index.php?aksi=logout" class="logout"
                onclick="return confirm('Yakin ingin keluar?')">Logout</a>
        </div>
    </nav>

    <div class="container">