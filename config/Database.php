<?php
/**
 * Class Database
 * * Class ini bertugas untuk menangani koneksi ke database MySQL
 * menggunakan extension MySQLi Object Oriented.
 * * @package Config
 * @author  Nama Kamu
 */
class Database {
    // Properti enkapsulasi (Poin 13: Tipe data & control pada class)
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $db_name = "db_travel_agent";
    public $koneksi;

    /**
     * Constructor
     * Otomatis berjalan saat class dipanggil untuk membuka koneksi.
     * Initial State: Koneksi belum terbentuk.
     * Final State: Koneksi terbentuk atau error ditampilkan.
     */
    public function __construct() {
        // Error Handling (Poin 5: Menggunakan ukuran performansi & Error handling)
        $this->koneksi = new mysqli($this->host, $this->username, $this->password, $this->db_name);

        // Cek apakah koneksi gagal
        if ($this->koneksi->connect_error) {
            die("Koneksi Database Gagal: " . $this->koneksi->connect_error);
        }
    }
}
?>