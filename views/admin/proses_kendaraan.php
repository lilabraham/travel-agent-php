<?php
include '../../classes/Kendaraan.php';

$kendaraan = new Kendaraan();
$aksi = $_GET['aksi'];

// 1. Proses Tambah Data
if ($aksi == "tambah") {
    $data = [
        // HAPUS no_polisi dari sini
        'jenis_kendaraan' => $_POST['jenis_kendaraan'],
        'kapasitas_kursi' => $_POST['kapasitas_kursi'],
        'jumlah_unit'     => $_POST['jumlah_unit']
    ];

    $simpan = $kendaraan->tambahData($data);
    
    if ($simpan === true) {
        header("Location: kelola_kendaraan.php?msg=sukses");
    } else {
        echo "Gagal menyimpan: " . $simpan;
    }
}

// 2. Proses Edit Data
elseif ($aksi == "edit") {
    $id = $_GET['id'];
    $data = [
        // HAPUS no_polisi dari sini juga
        'jenis_kendaraan' => $_POST['jenis_kendaraan'],
        'kapasitas_kursi' => $_POST['kapasitas_kursi'],
        'jumlah_unit'     => $_POST['jumlah_unit']
    ];

    $update = $kendaraan->ubahData($id, $data);
    
    if ($update) {
        header("Location: kelola_kendaraan.php?msg=update");
    } else {
        echo "Gagal update data";
    }
}

// 3. Proses Hapus Data
elseif ($aksi == "hapus") {
    $id = $_GET['id'];
    $hapus = $kendaraan->hapusData($id);
    
    if ($hapus) {
        header("Location: kelola_kendaraan.php?msg=hapus");
    } else {
        echo "Gagal menghapus data. Mungkin kendaraan sedang digunakan di Layanan.";
    }
}
?>