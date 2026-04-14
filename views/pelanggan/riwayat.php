<?php
include '../layout_header.php';
include '../../classes/Transaksi.php';

$transaksi = new Transaksi();
// Ambil data riwayat berdasarkan ID user yang sedang login
$dataRiwayat = $transaksi->lihatRiwayat($_SESSION['id_user']);
?>

<div class="card">
    <h2>Riwayat Pesanan Saya</h2>
    <p>Berikut adalah daftar tiket yang pernah Anda pesan:</p>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Booking</th>
                <th>Layanan / Rute</th>
                <th>Jadwal</th>
                <th>Total Harga</th>
                <th>Status</th>
                </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach($dataRiwayat as $row): 
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= $row['kode_booking']; ?></strong></td>
                <td>
                    <?= $row['nama_layanan']; ?><br>
                    <small>(<?= $row['rute_asal']; ?> ➝ <?= $row['rute_tujuan']; ?>)</small>
                </td>
                <td><?= $row['tanggal_pemesanan']; ?></td>
                <td>Rp <?= number_format($row['total_harga_awal'], 0, ',', '.'); ?></td>
                <td>
                    <?php if($row['status_pemesanan'] == 'pending'): ?>
                        <span style="background: orange; padding: 5px 10px; border-radius: 5px; color: white; font-size: 0.8rem;">Menunggu Pembayaran</span>
                    <?php elseif($row['status_pemesanan'] == 'dibayar'): ?>
                        <span style="background: green; padding: 5px 10px; border-radius: 5px; color: white; font-size: 0.8rem;">LUNAS</span>
                    <?php else: ?>
                        <span style="background: red; padding: 5px 10px; border-radius: 5px; color: white; font-size: 0.8rem;">Batal</span>
                    <?php endif; ?>
                </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if(empty($dataRiwayat)): ?>
        <p style="text-align: center; margin-top: 20px;">Anda belum memiliki riwayat pemesanan.</p>
        <div style="text-align: center;">
            <a href="dashboard.php" class="btn-login">Cari Tiket Sekarang</a>
        </div>
    <?php endif; ?>
</div>

<?php include '../layout_footer.php'; ?>