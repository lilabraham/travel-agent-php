<?php
// Memulai sesi untuk menyimpan data login (Syarat keamanan)
session_start();

// Panggil Class User
require_once 'classes/User.php';

// Inisialisasi Object User
$user = new User();

// --- LOGIKA UTAMA (ROUTING) ---

// 1. Jika ada request 'aksi' (misal: tombol login ditekan)
if (isset($_GET['aksi'])) {
    
    // Aksi Login
    if ($_GET['aksi'] == 'login') {
        // Ambil data dari form
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Panggil fungsi cekLogin dari Class User
        $dataUser = $user->cekLogin($username, $password);

        if ($dataUser) {
            // Jika Sukses: Simpan data ke session
            $_SESSION['status'] = 'login';
            $_SESSION['id_user'] = $dataUser['id_user'];
            $_SESSION['role'] = $dataUser['role'];
            $_SESSION['nama'] = $dataUser['nama_lengkap'];

            // Arahkan ke halaman sesuai role (Poin: Hak akses fitur)
            if ($dataUser['role'] == 'admin') {
                header("Location: views/admin/dashboard.php");
            } elseif ($dataUser['role'] == 'kasir') {
                header("Location: views/kasir/dashboard.php");
            } else {
                header("Location: views/pelanggan/dashboard.php");
            }
        } else {
            // Jika Gagal: Kembalikan ke login dengan pesan error
            header("Location: views/login.php?pesan=gagal");
        }
    }

    // Aksi Logout
    elseif ($_GET['aksi'] == 'logout') {
        session_destroy();
        header("Location: views/login.php?pesan=logout");
    }

} else {
    // 2. Jika tidak ada aksi (buka web pertama kali), cek sesi
    if (isset($_SESSION['status']) && $_SESSION['status'] == 'login') {
        // Kalau sudah login, jangan suruh login lagi
        echo "<h1>Anda sudah login sebagai " . $_SESSION['role'] . "</h1>";
        echo "<a href='index.php?aksi=logout'>Logout</a>";
    } else {
        // Kalau belum login, lempar ke halaman login
        header("Location: views/login.php");
    }
}
?>