<?php
include '../layout_header.php';
// Kita panggil class Transaksi untuk menampilkan statistik kecil
include '../../classes/Transaksi.php';
$transaksi = new Transaksi();
$riwayat = $transaksi->lihatRiwayat($_SESSION['id_user']);
$jmlRiwayat = count($riwayat);
?>

<div class="card" style="background: linear-gradient(to right, #2563eb, #1e40af); color: white; padding: 40px; border: none; text-align: center;">
    <h1 style="margin: 0; font-size: 2.5rem;">Selamat Datang, <?= $_SESSION['nama']; ?>! 👋</h1>
    <p style="margin-top: 10px; font-size: 1.1rem; opacity: 0.9;">Selamat datang di Aplikasi Travel Agent. Rencanakan perjalanan Anda dengan mudah dan aman.</p>
</div>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    
    <div class="card" style="flex: 1; min-width: 250px; text-align: center; border-left: 5px solid #2563eb;">
        <h3 style="color: #666;">Total Perjalanan Anda</h3>
        <h1 style="font-size: 3rem; margin: 10px 0; color: #2563eb;"><?= $jmlRiwayat; ?></h1>
        <p>Tiket yang pernah dipesan</p>
        <a href="riwayat.php" style="color: #2563eb; text-decoration: none; font-weight: bold;">Lihat Riwayat &rarr;</a>
    </div>

    <div class="card" style="flex: 1; min-width: 250px; display: flex; flex-direction: column; justify-content: center; align-items: center; border-left: 5px solid #16a34a;">
        <h3>Ingin Bepergian?</h3>
        <p style="text-align: center; margin-bottom: 20px;">Cek jadwal terbaru dan pesan tiket sekarang juga.</p>
        <a href="cari_tiket.php" class="btn-login" style="background: #16a34a; padding: 15px 30px; font-size: 1rem;">🔍 Cari Tiket Sekarang</a>
    </div>

</div>

<div class="card">
    <h3>📢 Informasi Travel</h3>
    <ul style="line-height: 1.8; color: #555;">
        <li>Pastikan Anda hadir 30 menit sebelum keberangkatan.</li>
        <li>Tunjukkan bukti tiket (Invoice PDF) kepada petugas saat check-in.</li>
        <li>Pembayaran tiket dilakukan di Kasir (Outlet) dengan menunjukkan Kode Booking.</li>
        <li>Barang bawaan maksimal 20kg per penumpang.</li>
    </ul>
</div>

<?php include '../layout_footer.php'; ?>