<?php
include '../layout_header.php';
include_once '../../config/Database.php'; // <--- GANTI JADI INI

$db = new Database();
$koneksi = $db->koneksi;

// Ambil input filter
$tgl_awal = isset($_POST['tgl_awal']) ? $_POST['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_POST['tgl_akhir']) ? $_POST['tgl_akhir'] : date('Y-m-d');
$metode   = isset($_POST['metode']) ? $_POST['metode'] : 'semua';

// Dasar Query
$sql = "SELECT tb_pemesanan.*, master_user.nama_lengkap, master_layanan.nama_layanan 
        FROM tb_pemesanan 
        JOIN master_user ON tb_pemesanan.id_user = master_user.id_user
        JOIN master_layanan ON tb_pemesanan.id_layanan = master_layanan.id_layanan
        WHERE status_pemesanan = 'dibayar' 
        AND (DATE(tanggal_pemesanan) BETWEEN '$tgl_awal' AND '$tgl_akhir')";

// LOGIKA FILTER METODE
if ($metode == 'kasir') {
    $sql .= " AND metode_pembayaran = 'kasir'"; // Hanya Tunai
} elseif ($metode == 'transfer') {
    $sql .= " AND metode_pembayaran != 'kasir'"; // Selain Tunai (Transfer/E-Wallet)
}

$sql .= " ORDER BY tanggal_pemesanan DESC";

$result = $koneksi->query($sql);
?>

<div class="card">
    <h2>📊 Laporan Transaksi Keuangan</h2>
    
    <form action="" method="POST" style="background: #f8fafc; padding: 20px; border-radius: 8px; display: flex; gap: 15px; align-items: flex-end; margin-bottom: 20px; flex-wrap: wrap;">
        
        <div style="flex: 1; min-width: 150px;">
            <label>Dari Tanggal:</label>
            <input type="date" name="tgl_awal" value="<?= $tgl_awal; ?>" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="flex: 1; min-width: 150px;">
            <label>Sampai Tanggal:</label>
            <input type="date" name="tgl_akhir" value="<?= $tgl_akhir; ?>" required style="width: 100%; padding: 8px;">
        </div>

        <div style="flex: 1; min-width: 150px;">
            <label>Metode Pembayaran:</label>
            <select name="metode" style="width: 100%; padding: 9px;">
                <option value="semua" <?= ($metode == 'semua') ? 'selected' : ''; ?>>Semua Metode</option>
                <option value="kasir" <?= ($metode == 'kasir') ? 'selected' : ''; ?>>Tunai (Kasir)</option>
                <option value="transfer" <?= ($metode == 'transfer') ? 'selected' : ''; ?>>Transfer / E-Wallet</option>
            </select>
        </div>

        <button type="submit" class="btn-login" style="margin-bottom: 2px;">Tampilkan</button>
        
        <a href="cetak_laporan.php?awal=<?= $tgl_awal; ?>&akhir=<?= $tgl_akhir; ?>&metode=<?= $metode; ?>" target="_blank" class="btn-login" style="background: #dc2626; margin-bottom: 2px; text-decoration:none;">Cetak PDF 🖨️</a>
    </form>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #e2e8f0;">
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Metode</th> <th>Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $total_omset = 0;
            if($result->num_rows > 0):
                while($row = $result->fetch_assoc()): 
                    $total_omset += $row['total_harga_awal'];
            ?>
            <tr>
                <td align="center"><?= $no++; ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_pemesanan'])); ?></td>
                <td>
                    <?= $row['nama_lengkap']; ?><br>
                    <small><?= $row['nama_layanan']; ?></small>
                </td>
                <td align="center">
                    <?= ($row['metode_pembayaran'] == 'kasir') ? 'TUNAI' : 'TRANSFER'; ?>
                </td>
                <td align="right">Rp <?= number_format($row['total_harga_awal']); ?></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" align="center">Tidak ada data.</td></tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr style="background: #f1f5f9; font-weight: bold;">
                <td colspan="4" align="right">TOTAL PEMASUKAN:</td>
                <td align="right" style="color: green; font-size: 1.1rem;">Rp <?= number_format($total_omset); ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<?php include '../layout_footer.php'; ?>