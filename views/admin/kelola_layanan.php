<?php
include '../layout_header.php';
include '../../classes/Layanan.php';

$layanan = new Layanan();
$dataLayanan = $layanan->tampilData();
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="margin-bottom: 5px;">Jadwal Layanan Perjalanan</h2>
            <p style="margin-top: 0; color: #666; font-size: 0.9rem;">Atur rute, harga, dan jadwal keberangkatan.</p>
        </div>
        <a href="form_layanan.php" class="btn-login" style="background: #28a745; width: auto; text-decoration: none;">+ Tambah Rute</a>
    </div>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; margin-top: 20px; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8fafc; color: #334155;">
                <th style="width: 50px;">No</th>
                <th>Layanan & Armada</th>
                <th>Rute Perjalanan</th>
                <th>Harga Tiket</th>
                <th>Waktu Berangkat</th>
                <th>Sisa Kursi</th>
                <th style="width: 100px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach($dataLayanan as $row): 
            ?>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td align="center"><?= $no++; ?></td>
                <td>
                    <strong style="color: #2563eb; font-size: 1rem;"><?= $row['nama_layanan']; ?></strong><br>
                    <small style="color: #64748b;">🚗 <?= $row['jenis_kendaraan']; ?></small>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-weight: 500;"><?= $row['rute_asal']; ?></span>
                        <span style="color: #94a3b8;">➝</span>
                        <span style="font-weight: 500;"><?= $row['rute_tujuan']; ?></span>
                    </div>
                </td>
                <td>
                    <span style="color: #16a34a; font-weight: bold; font-size: 1.05rem;">
                        Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                    </span>
                </td>
                <td>
                    <div style="font-size: 0.9rem;">
                        📅 <?= date('d M Y', strtotime($row['waktu_berangkat'])); ?><br>
                        🕒 <?= date('H:i', strtotime($row['waktu_berangkat'])); ?> WIB
                    </div>
                </td>
                <td align="center">
                    <?php if($row['stok_kursi_tersedia'] > 5): ?>
                        <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 0.9rem;">
                            <?= $row['stok_kursi_tersedia']; ?>
                        </span>
                    <?php else: ?>
                        <span style="background: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 0.9rem;">
                            <?= $row['stok_kursi_tersedia']; ?>
                        </span>
                    <?php endif; ?>
                </td>
                <td align="center">
                    <a href="form_layanan.php?id=<?= $row['id_layanan']; ?>" style="text-decoration: none; font-size: 1.2rem;" title="Edit">✏️</a> 
                    &nbsp;
                    <a href="proses_layanan.php?aksi=hapus&id=<?= $row['id_layanan']; ?>" 
                       onclick="return confirm('Hapus layanan ini?');" 
                       style="text-decoration: none; font-size: 1.2rem;" title="Hapus">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if(empty($dataLayanan)): ?>
        <div style="text-align: center; padding: 30px; background: #f9f9f9; margin-top: 10px; border-radius: 8px;">
            <p style="color: #888;">Belum ada jadwal layanan. Silakan tambah rute baru.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../layout_footer.php'; ?>