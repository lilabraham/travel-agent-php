<?php
include '../layout_header.php';
include '../../config/Database.php';

$db = new Database();
$koneksi = $db->koneksi;

// Logika Konfirmasi Pembayaran
if(isset($_GET['aksi']) && $_GET['aksi'] == 'konfirmasi') {
    $id = $_GET['id'];
    $koneksi->query("UPDATE tb_pemesanan SET status_pemesanan='dibayar' WHERE id_pemesanan='$id'");
    echo "<script>alert('Pembayaran Dikonfirmasi!'); window.location='transaksi.php';</script>";
}

// Ambil Data
$sql = "SELECT tb_pemesanan.*, master_layanan.nama_layanan 
        FROM tb_pemesanan 
        JOIN master_layanan ON tb_pemesanan.id_layanan = master_layanan.id_layanan 
        ORDER BY id_pemesanan DESC";
$result = $koneksi->query($sql);
?>

<div class="card" style="width: 100%;">
    <h2>Daftar Transaksi Masuk</h2>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
        <thead>
            <tr style="background: #f1f5f9;">
                <th>Kode Booking</th>
                <th>Penumpang</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Bukti</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><b><?= $row['kode_booking']; ?></b></td>
                <td>
                    <?= $row['nama_penumpang']; ?><br>
                    <small><?= $row['nama_layanan']; ?></small>
                </td>
                <td><?= strtoupper($row['metode_pembayaran']); ?></td>
                <td>Rp <?= number_format($row['total_harga_awal']); ?></td>
                
                <td align="center">
                    <?php if($row['bukti_pembayaran']): ?>
                        <a href="../../assets/images/bukti/<?= $row['bukti_pembayaran']; ?>" target="_blank" style="color: blue; text-decoration: underline;">Lihat Foto</a>
                    <?php else: ?>
                        <span style="color: #ccc;">-</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if($row['status_pemesanan'] == 'dibayar'): ?>
                        <span style="background: #dcfce7; color: green; padding: 2px 8px; border-radius: 4px; font-weight: bold;">LUNAS</span>
                    <?php else: ?>
                        <span style="background: #fef9c3; color: #b45309; padding: 2px 8px; border-radius: 4px;">Pending</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if($row['status_pemesanan'] == 'pending'): ?>
                        <a href="transaksi.php?aksi=konfirmasi&id=<?= $row['id_pemesanan']; ?>" class="btn-login" style="padding: 5px 10px; font-size: 0.8rem; background: #16a34a;" onclick="return confirm('Konfirmasi pembayaran ini?')">Verifikasi</a>
                    <?php else: ?>
                        <a href="cetak_invoice.php?id=<?= $row['id_pemesanan']; ?>" target="_blank" class="btn-login" style="padding: 5px 10px; font-size: 0.8rem; background: #0ea5e9;">Cetak</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../layout_footer.php'; ?>