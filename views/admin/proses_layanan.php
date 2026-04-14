<?php
include '../../classes/Layanan.php';

$layanan = new Layanan();
$aksi = $_GET['aksi'];

// Tampung data POST ke array biar rapi
$data = [
    'nama_layanan' => $_POST['nama_layanan'] ?? '',
    'id_kendaraan' => $_POST['id_kendaraan'] ?? '',
    'rute_asal'    => $_POST['rute_asal'] ?? '',
    'rute_tujuan'  => $_POST['rute_tujuan'] ?? '',
    'harga'        => $_POST['harga'] ?? 0,
    'waktu_berangkat'     => $_POST['waktu_berangkat'] ?? '',
    'stok_kursi_tersedia' => $_POST['stok_kursi_tersedia'] ?? 0
];

if ($aksi == "tambah") {
    $simpan = $layanan->tambahData($data);
    if ($simpan) header("Location: kelola_layanan.php?msg=sukses");
}
elseif ($aksi == "edit") {
    $id = $_GET['id'];
    $update = $layanan->ubahData($id, $data);
    if ($update) header("Location: kelola_layanan.php?msg=update");
}
elseif ($aksi == "hapus") {
    $id = $_GET['id'];
    $layanan->hapusData($id);
    header("Location: kelola_layanan.php?msg=hapus");
}
?>