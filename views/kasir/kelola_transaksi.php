<?php
include '../layout_header.php';
include_once '../../config/Database.php';

$db = new Database();
$koneksi = $db->koneksi;

// --- LOGIKA PROSES (VERIFIKASI, BAYAR, & BATAL) ---
if (isset($_GET['aksi'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];

    if ($aksi == 'verifikasi_transfer') {
        $koneksi->query("UPDATE tb_pemesanan SET status_pemesanan='dibayar' WHERE id_pemesanan='$id'");
        echo "<script>alert('Bukti Transfer Valid! Status LUNAS.'); window.location.href=window.location.pathname;</script>";
    
    } elseif ($aksi == 'bayar_tunai') {
        $koneksi->query("UPDATE tb_pemesanan SET status_pemesanan='dibayar' WHERE id_pemesanan='$id'");
        echo "<script>alert('Pembayaran Tunai Diterima. Status LUNAS.'); window.location.href=window.location.pathname;</script>";
    
    } elseif ($aksi == 'batalkan') {
        // Logika Batal
        $data_tiket = $koneksi->query("SELECT * FROM tb_pemesanan WHERE id_pemesanan='$id'")->fetch_assoc();
        if ($data_tiket) {
            $jml = $data_tiket['jumlah_tiket'];
            $id_layanan = $data_tiket['id_layanan'];
        
            // Kembalikan Stok
            $koneksi->query("UPDATE master_layanan SET stok_kursi_tersedia = stok_kursi_tersedia + $jml WHERE id_layanan='$id_layanan'");
            
            // Ubah Status
            $koneksi->query("UPDATE tb_pemesanan SET status_pemesanan='dibatalkan' WHERE id_pemesanan='$id'");
            
            echo "<script>alert('Pesanan BERHASIL DIBATALKAN. Stok telah dikembalikan.'); window.location.href=window.location.pathname;</script>";
        }
    }
}

// Ambil Data Transaksi
$sql = "SELECT tb_pemesanan.*, master_layanan.nama_layanan 
        FROM tb_pemesanan 
        JOIN master_layanan ON tb_pemesanan.id_layanan = master_layanan.id_layanan 
        ORDER BY id_pemesanan DESC";
$result = $koneksi->query($sql);
?>

<div class="card" style="width: 100%;">
    <h2 style="color: #1e40af;">Kasir: Kelola Pembayaran</h2>
    <p>Verifikasi pembayaran tunai maupun transfer bank.</p>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
        <thead>
            <tr style="background: #f1f5f9; color: #334155;">
                <th>No</th>
                <th>Kode Booking</th>
                <th>Penumpang</th>
                <th>Metode</th>
                <th>Total Tagihan</th>
                <th>Bukti Bayar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($row = $result->fetch_assoc()): 
            ?>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td align="center"><?= $no++; ?></td>
                <td>
                    <b><?= $row['kode_booking']; ?></b><br>
                    <small style="color:#666;"><?= date('d/m/Y', strtotime($row['tanggal_pemesanan'])); ?></small>
                </td>
                <td>
                    <?= $row['nama_penumpang']; ?><br>
                    <small><?= $row['nomor_telepon']; ?></small>
                </td>
                
                <td>
                    <?php if($row['metode_pembayaran'] == 'kasir'): ?>
                        <span style="background: #e0f2fe; color: #0369a1; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem;">TUNAI</span>
                    <?php else: ?>
                        <span style="background: #f3e8ff; color: #7e22ce; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem;">TRANSFER</span>
                    <?php endif; ?>
                </td>

                <td style="font-weight: bold; color: #1e40af;">
                    Rp <?= number_format($row['total_harga_awal']); ?>
                </td>

                <td align="center">
                    <?php if($row['metode_pembayaran'] != 'kasir'): ?>
                        <?php if(!empty($row['bukti_pembayaran'])): ?>
                            <a href="../../assets/images/bukti/<?= $row['bukti_pembayaran']; ?>" target="_blank" 
                               style="display: inline-block; padding: 4px 8px; background: #fb923c; color: white; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                               📷 Lihat Foto
                            </a>
                        <?php else: ?>
                            <span style="color: red; font-size: 0.8rem;">Belum Upload</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span style="color: #ccc;">-</span>
                    <?php endif; ?>
                </td>

                <td align="center">
                    <?php if($row['status_pemesanan'] == 'dibayar'): ?>
                        <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 4px; font-weight: bold;">LUNAS</span>
                    <?php elseif($row['status_pemesanan'] == 'dibatalkan'): ?>
                        <span style="background: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 4px; font-weight: bold;">DIBATALKAN</span>
                    <?php else: ?>
                        <span style="background: #fef9c3; color: #854d0e; padding: 4px 8px; border-radius: 4px;">Pending</span>
                    <?php endif; ?>
                </td>

                <td align="center">
                    <?php if($row['status_pemesanan'] == 'pending'): ?>
                        
                        <?php if($row['metode_pembayaran'] != 'kasir'): ?>
                            <a href="?aksi=verifikasi_transfer&id=<?= $row['id_pemesanan']; ?>" 
                               class="btn-login" style="padding: 5px 10px; background: #16a34a; font-size: 0.8rem;"
                               onclick="return confirm('Apakah bukti transfer sudah valid?')">✅ Verifikasi</a>
                        <?php else: ?>
                            <a href="?aksi=bayar_tunai&id=<?= $row['id_pemesanan']; ?>" 
                               class="btn-login" style="padding: 5px 10px; background: #2563eb; font-size: 0.8rem;"
                               onclick="return confirm('Terima uang tunai?')">💵 Terima Uang</a>
                        <?php endif; ?>

                        <a href="?aksi=batalkan&id=<?= $row['id_pemesanan']; ?>" 
                           class="btn-login" style="padding: 5px 10px; background: #dc2626; font-size: 0.8rem; margin-left: 5px;"
                           onclick="return confirm('Yakin batalkan? Stok kembali.')">❌ Batal</a>

                    <?php elseif($row['status_pemesanan'] == 'dibayar'): ?>
                        <a href="../admin/cetak_invoice.php?id=<?= $row['id_pemesanan']; ?>" 
                           target="_blank" class="btn-login" style="padding: 5px 10px; background: #0ea5e9; font-size: 0.8rem;">🖨️ Cetak</a>
                    <?php else: ?>
                        <span style="color: #ccc; font-size: 0.8rem;">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../layout_footer.php'; ?>