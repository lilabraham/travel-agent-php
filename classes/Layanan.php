<?php
include_once __DIR__ . '/../config/Database.php';
include_once __DIR__ . '/CrudInterface.php';

/**
 * Class Layanan
 * Menangani manajemen rute perjalanan dan harga.
 */
class Layanan extends Database implements CrudInterface {

    // Menampilkan data Layanan (Untuk Admin / List Umum)
    public function tampilData() {
        $sql = "SELECT master_layanan.*, tb_kendaraan.jenis_kendaraan 
                FROM master_layanan 
                JOIN tb_kendaraan ON master_layanan.id_kendaraan = tb_kendaraan.id_kendaraan";
        
        $result = $this->koneksi->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    // --- [UPDATED] Method Khusus Pencarian Tiket Realistis & Real-Time ---
    public function tampilDataCari($tanggal, $keyword = null) {
        // 1. SET ZONA WAKTU KE WIB (PENTING AGAR REAL-TIME)
        date_default_timezone_set('Asia/Jakarta');

        $hari_ini = date('Y-m-d');
        $jam_sekarang = date('H:i:s'); // Jam sekarang (WIB)

        // Dasar Query
        $sql = "SELECT master_layanan.*, tb_kendaraan.jenis_kendaraan 
                FROM master_layanan 
                JOIN tb_kendaraan ON master_layanan.id_kendaraan = tb_kendaraan.id_kendaraan
                WHERE 1=1";

        // 2. Filter Tanggal (Wajib)
        $sql .= " AND DATE(waktu_berangkat) = '$tanggal'";

        // 3. Filter Jam (LOGIKA REAL-TIME)
        // Jika user mencari tiket untuk HARI INI, maka sembunyikan jadwal yang jamnya sudah lewat.
        if ($tanggal == $hari_ini) {
            $sql .= " AND TIME(waktu_berangkat) > '$jam_sekarang'";
        }

        // 4. Filter Keyword (Opsional - Kota Asal/Tujuan)
        if (!empty($keyword)) {
            $sql .= " AND (rute_asal LIKE '%$keyword%' OR rute_tujuan LIKE '%$keyword%')";
        }

        // Urutkan dari jam keberangkatan paling awal
        $sql .= " ORDER BY waktu_berangkat ASC";

        $result = $this->koneksi->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function tambahData($data) {
        $id_kendaraan = $data['id_kendaraan'];
        $nama = $data['nama_layanan'];
        $asal = $data['rute_asal'];
        $tujuan = $data['rute_tujuan'];
        $harga = $data['harga'];
        $waktu = $data['waktu_berangkat'];
        $stok = $data['stok_kursi_tersedia'];

        $sql = "INSERT INTO master_layanan (id_kendaraan, nama_layanan, rute_asal, rute_tujuan, harga, waktu_berangkat, stok_kursi_tersedia) 
                VALUES ('$id_kendaraan', '$nama', '$asal', '$tujuan', '$harga', '$waktu', '$stok')";
        
        return $this->koneksi->query($sql);
    }

    public function ubahData($id, $data) {
        $id_kendaraan = $data['id_kendaraan'];
        $nama = $data['nama_layanan'];
        $asal = $data['rute_asal'];
        $tujuan = $data['rute_tujuan'];
        $harga = $data['harga'];
        $waktu = $data['waktu_berangkat'];
        $stok = $data['stok_kursi_tersedia'];

        $sql = "UPDATE master_layanan SET 
                id_kendaraan='$id_kendaraan', 
                nama_layanan='$nama', 
                rute_asal='$asal', 
                rute_tujuan='$tujuan', 
                harga='$harga', 
                waktu_berangkat='$waktu', 
                stok_kursi_tersedia='$stok' 
                WHERE id_layanan='$id'";

        return $this->koneksi->query($sql);
    }

    public function hapusData($id) {
        $sql = "DELETE FROM master_layanan WHERE id_layanan='$id'";
        return $this->koneksi->query($sql);
    }

    public function detailData($id) {
        $sql = "SELECT * FROM master_layanan WHERE id_layanan='$id'";
        $result = $this->koneksi->query($sql);
        return $result->fetch_assoc();
    }
    
    public function cekStok($id_layanan) {
        $data = $this->detailData($id_layanan);
        return $data['stok_kursi_tersedia'];
    }
}
?>