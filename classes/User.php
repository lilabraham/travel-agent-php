<?php
// Include file koneksi agar bisa wariskan sifatnya (Integrasi komponen - Poin 18)
include_once __DIR__ . '/../config/Database.php';

/**
 * Class User
 * Menangani pengelolaan data pengguna dan proses login.
 * Class ini mewarisi sifat dari class Database.
 */
class User extends Database {
    
    /**
     * Fungsi Cek Login
     * Memeriksa username dan password dari input pengguna.
     * * @param string $username
     * @param string $password
     * @return array|false Data user jika sukses, false jika gagal.
     */
    public function cekLogin($username, $password) {
        // Mencegah SQL Injection sederhana
        $username = $this->koneksi->real_escape_string($username);
        $password = $this->koneksi->real_escape_string($password);

        // Query Database (Poin 20: Operasi basis data)
        $sql = "SELECT * FROM master_user WHERE username = '$username' AND password = '$password'";
        $result = $this->koneksi->query($sql);

        // Poin 6: Control Program (If-Else) & Poin 9: Array
        if ($result->num_rows > 0) {
            // Mengembalikan data sebagai Array Asosiatif
            $data = $result->fetch_assoc();
            return $data;
        } else {
            return false;
        }
    }
}
?>