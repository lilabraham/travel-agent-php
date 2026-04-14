<?php
session_start();
include '../../config/Database.php';

$db = new Database();
$koneksi = $db->koneksi;

// Ambil Data
$id_user = $_SESSION['id_user'];
$id_layanan = $_POST['id_layanan'];
$nama_penumpang = $_POST['nama_penumpang'];
$no_telp = $_POST['no_telp'];
$jml_tiket = $_POST['jumlah_tiket'];
$harga_satuan = $_POST['harga_satuan'];
$metode = $_POST['metode_pembayaran'];

// Hitung Total
$total_harga = $jml_tiket * $harga_satuan;

// Generate Kode Booking Random (BK + Angka Acak)
$kode_booking = "BK-" . mt_rand(100000, 999999);

// --- LOGIKA UPLOAD BUKTI BAYAR ---
$nama_file_bukti = NULL; // Default kosong jika bayar tunai

if ($metode != 'kasir' && isset($_FILES['bukti_bayar']['name']) && $_FILES['bukti_bayar']['name'] != "") {
    // Siapkan folder (Pastikan folder ini dibuat dulu manual atau otomatis)
    $target_dir = "../../assets/images/bukti/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true); // Buat folder jika belum ada
    }

    $file_ext = strtolower(pathinfo($_FILES["bukti_bayar"]["name"], PATHINFO_EXTENSION));
    $nama_file_baru = $kode_booking . "." . $file_ext; // Rename jadi kode booking
    $target_file = $target_dir . $nama_file_baru;

    if (move_uploaded_file($_FILES["bukti_bayar"]["tmp_name"], $target_file)) {
        $nama_file_bukti = $nama_file_baru;
    }
}

// Simpan ke Database
$sql = "INSERT INTO tb_pemesanan (kode_booking, id_user, id_layanan, nama_penumpang, nomor_telepon, jumlah_tiket, total_harga_awal, status_pemesanan, metode_pembayaran, bukti_pembayaran) 
        VALUES ('$kode_booking', '$id_user', '$id_layanan', '$nama_penumpang', '$no_telp', '$jml_tiket', '$total_harga', 'pending', '$metode', '$nama_file_bukti')";

if ($koneksi->query($sql) === TRUE) {
    // Kurangi Stok Kursi di Tabel Layanan
    $koneksi->query("UPDATE master_layanan SET stok_kursi_tersedia = stok_kursi_tersedia - $jml_tiket WHERE id_layanan = '$id_layanan'");

    echo "<script>
            alert('Pemesanan Berhasil! Kode Booking: $kode_booking');
            window.location='riwayat.php';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}
?>