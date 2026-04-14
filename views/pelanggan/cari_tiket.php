<?php
include '../layout_header.php';
include '../../classes/Layanan.php';

$layanan = new Layanan();

// --- LOGIKA BARU ---
// Ambil input dari user (GET), jika tidak ada gunakan default hari ini
$tanggal_pilih = isset($_GET['tgl']) ? $_GET['tgl'] : date('Y-m-d');
$keyword_pilih = isset($_GET['q']) ? $_GET['q'] : null;

// Panggil fungsi pencarian filter (bukan tampilData biasa)
$dataLayanan = $layanan->tampilDataCari($tanggal_pilih, $keyword_pilih);
?>

<div class="hero-section" style="margin-bottom: 30px;">
    <h1>Mulai Perjalanan Anda ✈️</h1>
    <p>Cari rute perjalanan terbaik dengan harga terjangkau.</p>
    
    <form method="GET" action="" style="background: rgba(255,255,255,0.2); padding: 15px; border-radius: 10px; display: inline-block;">
        
        <input type="date" name="tgl" value="<?= $tanggal_pilih; ?>" 
               min="<?= date('Y-m-d'); ?>" 
               required
               style="padding: 10px; border-radius: 5px; border: none; margin-right: 10px; font-family: inherit;">
        
        <input type="text" name="q" placeholder="Cari Tujuan (misal: Bandung)..." 
               value="<?= $keyword_pilih; ?>"
               style="padding: 10px; border-radius: 5px; border: none; width: 250px;">
               
        <button type="submit" class="btn-login" style="border: 1px solid white;">Cari Jadwal</button>
        
        <?php if(isset($_GET['q']) || isset($_GET['tgl'])): ?>
            <a href="cari_tiket.php" class="btn-login" style="background: #6b7280; text-decoration: none; margin-left: 5px;">Reset</a>
        <?php endif; ?>
    </form>
</div>

<div class="ticket-grid" id="ticketContainer" style="width: 100%;">
    
    <?php if(!empty($dataLayanan)): ?>
        <?php foreach($dataLayanan as $row): ?>
        <div class="ticket-card tiket-item">
            
            <div class="ticket-header">
                <h3><?= $row['nama_layanan']; ?></h3>
            </div>

            <div class="ticket-body">
                <div style="text-align: center; margin-bottom: 20px;">
                    <span style="font-size: 1.1rem; font-weight: bold;"><?= $row['rute_asal']; ?></span>
                    <span style="color: #ccc; margin: 0 10px;">➝</span>
                    <span style="font-size: 1.1rem; font-weight: bold;"><?= $row['rute_tujuan']; ?></span>
                </div>

                <div class="ticket-info">
                    <span>🗓 Jadwal</span>
                    <span style="font-weight: bold; color: #2563eb; font-size: 1.1rem;">
                        <?= date('H:i', strtotime($row['waktu_berangkat'])); ?> WIB
                    </span>
                </div>
                
                <div style="font-size: 0.85rem; color: #666; text-align: right; margin-top: -5px; margin-bottom: 10px;">
                    <?= date('d M Y', strtotime($row['waktu_berangkat'])); ?>
                </div>

                <div class="ticket-info">
                    <span>🚌 Armada</span>
                    <span><?= $row['jenis_kendaraan']; ?></span>
                </div>

                <div class="ticket-info">
                    <span>💺 Sisa Kursi</span>
                    <span class="stock-label"><?= $row['stok_kursi_tersedia']; ?> Seat</span>
                </div>

                <div class="ticket-price">
                    Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                </div>

                <?php if($row['stok_kursi_tersedia'] > 0): ?>
                    <a href="form_pesan.php?id=<?= $row['id_layanan']; ?>" class="btn-login" style="display:block; text-align:center;">Pesan Sekarang</a>
                <?php else: ?>
                    <button disabled style="background: #e5e7eb; color: #9ca3af; width:100%; border:none; padding:10px; border-radius:6px;">Tiket Habis</button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 50px; color: #aaa; width: 100%; grid-column: 1 / -1;">
            <h3>Tidak ada jadwal perjalanan tersedia.</h3>
            <p>Coba cari tanggal lain atau ubah kata kunci pencarian.</p>
        </div>
    <?php endif; ?>

</div>

<?php include '../layout_footer.php'; ?>