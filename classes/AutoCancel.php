<?php
// File ini akan di-include di header agar berjalan otomatis
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Pastikan session aktif jika butuh koneksi database
}

// Pastikan path database benar (sesuaikan dengan posisi file ini dipanggil)
// Kita gunakan __DIR__ agar path absolut dan tidak error dimanapun dipanggil
include_once __DIR__ . '/../config/Database.php';

$db_auto = new Database();
$conn_auto = $db_auto->koneksi;

// ATUR BATAS WAKTU (Misal: 60 Menit yang lalu)
date_default_timezone_set('Asia/Jakarta');
$batas_waktu = date('Y-m-d H:i:s', strtotime('-60 minutes')); 

// 1. CARI DATA YANG KADALUARSA (Status Pending & Tanggal < Batas Waktu)
$sql_cari = "SELECT * FROM tb_pemesanan 
             WHERE status_pemesanan = 'pending' 
             AND tanggal_pemesanan < '$batas_waktu'";

$result_cari = $conn_auto->query($sql_cari);

if ($result_cari->num_rows > 0) {
    while ($row = $result_cari->fetch_assoc()) {
        $id_pesan = $row['id_pemesanan'];
        $id_layanan = $row['id_layanan'];
        $jumlah_tiket = $row['jumlah_tiket'];

        // 2. KEMBALIKAN STOK TIKET
        $conn_auto->query("UPDATE master_layanan 
                           SET stok_kursi_tersedia = stok_kursi_tersedia + $jumlah_tiket 
                           WHERE id_layanan = '$id_layanan'");

        // 3. UBAH STATUS JADI 'DIBATALKAN'
        $conn_auto->query("UPDATE tb_pemesanan 
                           SET status_pemesanan = 'dibatalkan' 
                           WHERE id_pemesanan = '$id_pesan'");
    }
}
?>