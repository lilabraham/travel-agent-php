<?php
include_once __DIR__ . '/../config/Database.php';
include_once __DIR__ . '/CrudInterface.php';

/**
 * Class Kendaraan
 * Menangani manajemen data armada travel (Bus/Minibus).
 */
class Kendaraan extends Database implements CrudInterface {

    // Menampilkan semua data kendaraan
    public function tampilData() {
        $sql = "SELECT * FROM tb_kendaraan";
        $result = $this->koneksi->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    // Menambah data kendaraan baru (TANPA NO POLISI)
    public function tambahData($data) {
        $jenis = $data['jenis_kendaraan'];
        $kapasitas = $data['kapasitas_kursi'];
        $jumlah = $data['jumlah_unit'];

        $sql = "INSERT INTO tb_kendaraan (jenis_kendaraan, kapasitas_kursi, jumlah_unit) 
                VALUES ('$jenis', '$kapasitas', '$jumlah')";
        
        if ($this->koneksi->query($sql)) {
            return true;
        } else {
            return "Error: " . $this->koneksi->error;
        }
    }

    // Mengubah data kendaraan (TANPA NO POLISI)
    public function ubahData($id, $data) {
        $jenis = $data['jenis_kendaraan'];
        $kapasitas = $data['kapasitas_kursi'];
        $jumlah = $data['jumlah_unit'];

        $sql = "UPDATE tb_kendaraan SET 
                jenis_kendaraan='$jenis', 
                kapasitas_kursi='$kapasitas', 
                jumlah_unit='$jumlah' 
                WHERE id_kendaraan='$id'";

        return $this->koneksi->query($sql);
    }

    // Menghapus data kendaraan
    public function hapusData($id) {
        $sql = "DELETE FROM tb_kendaraan WHERE id_kendaraan='$id'";
        return $this->koneksi->query($sql);
    }

    // Mengambil satu data spesifik
    public function detailData($id) {
        $sql = "SELECT * FROM tb_kendaraan WHERE id_kendaraan='$id'";
        $result = $this->koneksi->query($sql);
        return $result->fetch_assoc();
    }
}
?>