<?php
include '../layout_header.php';
include '../../classes/Layanan.php';

$id_layanan = $_GET['id'];
$layanan = new Layanan();
$data = $layanan->detailData($id_layanan);
?>

<div class="container" style="max-width: 600px;">
    <div class="card">
        <h2 style="text-align: center; border-bottom: 1px solid #eee; padding-bottom: 15px;">Form Pemesanan Tiket</h2>
        
        <div style="background: #eff6ff; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="margin: 0; color: #1e40af;"><?= $data['nama_layanan']; ?></h3>
            <p style="margin: 5px 0;">Rute: <b><?= $data['rute_asal']; ?> ➝ <?= $data['rute_tujuan']; ?></b></p>
            <p style="margin: 0;">Jadwal: <?= date('d M Y, H:i', strtotime($data['waktu_berangkat'])); ?></p>
            <p style="margin-top: 5px; font-size: 1.2rem; font-weight: bold; color: #16a34a;">
                Rp <?= number_format($data['harga'], 0, ',', '.'); ?> / tiket
            </p>
        </div>

        <form action="proses_pesan.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_layanan" value="<?= $id_layanan; ?>">
            <input type="hidden" name="harga_satuan" value="<?= $data['harga']; ?>">

            <div class="form-group">
                <label>Nama Penumpang</label>
                <input type="text" name="nama_penumpang" required placeholder="Masukkan nama lengkap...">
            </div>

            <div class="form-group">
                <label>Nomor Telepon / WA</label>
                <input type="number" name="no_telp" required placeholder="0812...">
            </div>

            <div class="form-group">
                <label>Jumlah Tiket</label>
                <input type="number" name="jumlah_tiket" min="1" max="<?= $data['stok_kursi_tersedia']; ?>" value="1" required>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metodeSelect" class="login-input" onchange="cekMetode()" required>
                    <option value="kasir">Bayar di Loket (Tunai/Cash)</option>
                    <option value="transfer_bca">Transfer Bank BCA</option>
                    <option value="transfer_bri">Transfer Bank BRI</option>
                    <option value="ewallet_dana">E-Wallet DANA</option>
                    <option value="ewallet_gopay">E-Wallet GoPay</option>
                </select>
            </div>

            <div id="infoTransfer" style="display: none; background: #fff7ed; padding: 15px; border: 1px solid #fdba74; border-radius: 6px; margin-bottom: 20px;">
                <p style="margin-top: 0; font-weight: bold; color: #c2410c;">Silakan Transfer ke:</p>
                <ul style="margin-bottom: 10px; padding-left: 20px;">
                    <li><b>BCA:</b> 123-456-7890 (a.n Travel Agent)</li>
                    <li><b>BRI:</b> 9876-01-0000 (a.n Travel Agent)</li>
                    <li><b>DANA/GoPay:</b> 0812-3456-7890</li>
                </ul>
                
                <label style="font-weight: bold;">Upload Bukti Transfer (JPG/PNG):</label>
                <input type="file" name="bukti_bayar" accept="image/*" style="background: white; padding: 5px; width: 100%;">
                <small style="color: red;">*Wajib upload bukti jika transfer.</small>
            </div>

            <button type="submit" class="btn-login" style="width: 100%; margin-top: 10px;">Konfirmasi Pesanan</button>
            <a href="cari_tiket.php" style="display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #666;">Batal</a>
        </form>
    </div>
</div>

<script>
function cekMetode() {
    let metode = document.getElementById('metodeSelect').value;
    let infoBox = document.getElementById('infoTransfer');
    
    // Jika user pilih selain 'kasir', tampilkan kotak upload
    if (metode !== 'kasir') {
        infoBox.style.display = 'block';
    } else {
        infoBox.style.display = 'none';
    }
}
</script>

<?php include '../layout_footer.php'; ?>