<?php
include '../layout_header.php';
// Panggil class yang baru kita buat
include '../../classes/Kendaraan.php';
include '../../classes/Layanan.php';

// Inisialisasi Object
$kendaraan = new Kendaraan();
$layanan = new Layanan();

// Ambil data untuk dihitung jumlahnya (Poin: Menggunakan array hasil query)
$dataKendaraan = $kendaraan->tampilData();
$dataLayanan = $layanan->tampilData();

// Hitung jumlah data
$jmlKendaraan = count($dataKendaraan);
$jmlLayanan = count($dataLayanan);
?>

<div class="card">
    <h2>Selamat Datang, Admin!</h2>
    <p>Di sini Anda bisa mengelola seluruh operasional travel.</p>
</div>

<div class="card" style="display: flex; gap: 20px;">
    <div style="background: #e3f2fd; padding: 15px; border-radius: 5px; flex: 1;">
        <h3>Total Armada</h3>
        <h1><?php echo $jmlKendaraan; ?> Unit</h1>
        <a href="kelola_kendaraan.php">Lihat Detail</a>
    </div>

    <div style="background: #e8f5e9; padding: 15px; border-radius: 5px; flex: 1;">
        <h3>Rute Tersedia</h3>
        <h1><?php echo $jmlLayanan; ?> Rute</h1>
        <a href="kelola_layanan.php">Lihat Detail</a>
    </div>
</div>

<?php include '../layout_footer.php'; ?>