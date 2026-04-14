<?php
include_once __DIR__ . '/../config/Database.php';

class Transaksi extends Database {

    // --- FITUR PELANGGAN ---

    // Fungsi bagi Pelanggan untuk memesan tiket
    public function buatPemesanan($data) {
        $kode_booking = "BK-" . time(); // Generate kode booking (BK-Timestamp)
        $id_user = $data['id_user'];
        
        // [UPDATE: MENANGKAP DATA PENUMPANG]
        $nama_penumpang = $data['nama_penumpang'];
        $nomor_telp = $data['nomor_telp'];
        // [END UPDATE]

        $id_layanan = $data['id_layanan'];
        $jumlah = $data['jumlah_tiket'];
        $total = $data['total_harga'];
        
        // [UPDATE: INSERT KE KOLOM BARU]
        $sql = "INSERT INTO tb_pemesanan (kode_booking, id_user, nama_penumpang, nomor_telp, id_layanan, jumlah_tiket, total_harga_awal, status_pemesanan) 
                VALUES ('$kode_booking', '$id_user', '$nama_penumpang', '$nomor_telp', '$id_layanan', '$jumlah', '$total', 'pending')";

        if ($this->koneksi->query($sql)) {
            return $kode_booking; // Kembalikan kode booking
        } else {
            return false;
        }
    }

    // Menampilkan riwayat pesanan per user (Pelanggan)
    public function lihatRiwayat($id_user) {
        $sql = "SELECT tb_pemesanan.*, master_layanan.nama_layanan, master_layanan.rute_asal, master_layanan.rute_tujuan 
                FROM tb_pemesanan 
                JOIN master_layanan ON tb_pemesanan.id_layanan = master_layanan.id_layanan 
                WHERE id_user = '$id_user' ORDER BY tanggal_pemesanan DESC";
        
        $result = $this->koneksi->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    // --- FITUR KASIR & ADMIN (BARU) ---

    // Menampilkan SEMUA data pemesanan (Untuk Admin & Kasir)
    public function tampilSemuaPemesanan() {
        // Kita join 3 tabel: Pemesanan, User (Pelanggan), dan Layanan
        $sql = "SELECT tb_pemesanan.*, master_user.nama_lengkap, master_layanan.nama_layanan 
                FROM tb_pemesanan 
                JOIN master_user ON tb_pemesanan.id_user = master_user.id_user
                JOIN master_layanan ON tb_pemesanan.id_layanan = master_layanan.id_layanan
                ORDER BY tanggal_pemesanan DESC";
        
        $result = $this->koneksi->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    // Proses Pembayaran (Update Status & Kurangi Stok)
    public function prosesPembayaran($id_pemesanan, $id_kasir, $uang_bayar) {
        // 1. Ambil detail pemesanan dulu untuk tahu jumlah tiket yang dipesan
        $sql_cek = "SELECT * FROM tb_pemesanan WHERE id_pemesanan = '$id_pemesanan'";
        $result_cek = $this->koneksi->query($sql_cek);
        $data_pesanan = $result_cek->fetch_assoc();
        
        $id_layanan = $data_pesanan['id_layanan'];
        $jumlah_tiket = $data_pesanan['jumlah_tiket'];

        // 2. Insert ke Tabel Transaksi (Mencatat bukti bayar)
        $sql_transaksi = "INSERT INTO tb_transaksi (id_pemesanan, id_kasir, total_bayar, metode_pembayaran) 
                          VALUES ('$id_pemesanan', '$id_kasir', '$uang_bayar', 'cash')";
        
        // 3. Update Status di Tabel Pemesanan jadi 'dibayar'
        $sql_update_status = "UPDATE tb_pemesanan SET status_pemesanan = 'dibayar' WHERE id_pemesanan = '$id_pemesanan'";

        // 4. Kurangi Stok Kursi di Tabel Layanan (PENTING!)
        $sql_kurangi_stok = "UPDATE master_layanan SET stok_kursi_tersedia = stok_kursi_tersedia - $jumlah_tiket 
                             WHERE id_layanan = '$id_layanan'";

        // Eksekusi ketiga query tersebut
        $cek1 = $this->koneksi->query($sql_transaksi);
        $cek2 = $this->koneksi->query($sql_update_status);
        $cek3 = $this->koneksi->query($sql_kurangi_stok);

        if ($cek1 && $cek2 && $cek3) {
            return true;
        } else {
            return false;
        }
    }
}
?>