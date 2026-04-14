<?php
include '../layout_header.php';
include '../../classes/Transaksi.php';

$id = $_GET['id'];
$obj = new Transaksi();

// Kita ambil data manual pakai query (cara cepat)
// Idealnya buat fungsi detailTransaksi di Class, tapi ini biar simpel
$sql = "SELECT * FROM tb_pemesanan WHERE id_pemesanan = '$id'";
$data = $obj->koneksi->query($sql)->fetch_assoc();
?>

<div class="card" style="max-width: 400px; margin: auto;">
    <h2>Kasir: Konfirmasi Pembayaran</h2>
    <p>Kode Booking: <strong><?= $data['kode_booking']; ?></strong></p>
    <p>Total Tagihan: <h1 style="color: red;">Rp <?= number_format($data['total_harga_awal']); ?></h1></p>

    <form action="proses_bayar.php" method="POST">
        <input type="hidden" name="id_pemesanan" value="<?= $id; ?>">
        <input type="hidden" name="total_tagihan" value="<?= $data['total_harga_awal']; ?>">
        
        <div class="form-group">
            <label>Uang Diterima (Rp)</label>
            <input type="number" name="uang_bayar" required min="<?= $data['total_harga_awal']; ?>" placeholder="Masukkan nominal uang">
        </div>

        <button type="submit" class="btn-login" style="background: #28a745;">PROSES LUNAS</button>
    </form>
</div>
</body>
</html>