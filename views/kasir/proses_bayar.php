<?php
session_start();
include '../../classes/Transaksi.php';

$transaksi = new Transaksi();

$id_pemesanan = $_POST['id_pemesanan'];
$total_tagihan = $_POST['total_tagihan'];
$uang_bayar = $_POST['uang_bayar'];
$id_kasir = $_SESSION['id_user']; // ID user Siti

// Validasi uang cukup
if ($uang_bayar < $total_tagihan) {
    echo "<script>alert('Uang kurang!'); window.history.back();</script>";
    exit;
}

// Panggil fungsi prosesPembayaran di Class
$sukses = $transaksi->prosesPembayaran($id_pemesanan, $id_kasir, $uang_bayar);

if ($sukses) {
    echo "<script>alert('Pembayaran Berhasil! Stok tiket telah dikurangi.'); window.location='kelola_transaksi.php';</script>";
} else {
    echo "Gagal memproses pembayaran.";
}
?>