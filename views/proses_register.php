<?php
include '../config/Database.php';

// Koneksi Database Manual
$db = new Database();
$koneksi = $db->koneksi;

// Ambil data dari form
$nama = $_POST['nama_lengkap'];
$user = $_POST['username'];
$pass = $_POST['password'];
$role = 'pelanggan'; // Default role pasti pelanggan

// Cek dulu apakah username sudah ada?
$cek = $koneksi->query("SELECT * FROM master_user WHERE username='$user'");

if ($cek->num_rows > 0) {
    // Jika username sudah terpakai
    echo "<script>
            alert('Username sudah digunakan, silakan pilih yang lain.');
            window.location='register.php';
          </script>";
} else {
    // Jika aman, Insert data
    $sql = "INSERT INTO master_user (nama_lengkap, username, password, role) 
            VALUES ('$nama', '$user', '$pass', '$role')";

    if ($koneksi->query($sql)) {
        echo "<script>
                alert('Pendaftaran Berhasil! Silakan Login.');
                window.location='login.php';
              </script>";
    } else {
        echo "Error: " . $koneksi->error;
    }
}
?>