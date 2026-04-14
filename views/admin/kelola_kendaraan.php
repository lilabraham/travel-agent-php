<?php
include '../layout_header.php';
include '../../classes/Kendaraan.php';

$kendaraan = new Kendaraan();
$dataKendaraan = $kendaraan->tampilData();
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="margin-bottom: 5px;">Data Armada Kendaraan</h2>
            <p style="margin-top: 0; color: #666; font-size: 0.9rem;">Manajemen stok unit kendaraan travel.</p>
        </div>
        <a href="form_kendaraan.php" class="btn-login" style="background: #28a745; width: auto; text-decoration: none;">+ Tambah Kendaraan</a>
    </div>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; margin-top: 20px; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8fafc; color: #334155;">
                <th style="width: 50px;">No</th>
                <th>Jenis Kendaraan</th>
                <th>Kapasitas / Unit</th>
                <th>Stok Unit</th>
                <th style="width: 100px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach($dataKendaraan as $row): 
            ?>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td align="center"><?= $no++; ?></td>
                <td>
                    <?php if(strpos($row['jenis_kendaraan'], 'Bus') !== false): ?>
                        🚌 <strong><?= $row['jenis_kendaraan']; ?></strong>
                    <?php else: ?>
                        🚐 <strong><?= $row['jenis_kendaraan']; ?></strong>
                    <?php endif; ?>
                </td>
                <td>
                    <span style="background: #e0f2fe; color: #0284c7; padding: 5px 10px; border-radius: 4px; font-size: 0.85rem; font-weight: bold;">
                        <?= $row['kapasitas_kursi']; ?> Seat
                    </span>
                </td>
                <td>
                    <span style="font-weight: bold; font-size: 1.1rem; color: #16a34a;">
                        <?= $row['jumlah_unit']; ?>
                    </span> <small style="color: grey;">Unit Ready</small>
                </td>
                <td align="center">
                    <a href="form_kendaraan.php?id=<?= $row['id_kendaraan']; ?>" style="text-decoration: none; font-size: 1.2rem;" title="Edit">✏️</a> 
                    &nbsp;
                    <a href="proses_kendaraan.php?aksi=hapus&id=<?= $row['id_kendaraan']; ?>" 
                       onclick="return confirm('Yakin ingin menghapus kendaraan ini?');" 
                       style="text-decoration: none; font-size: 1.2rem;" title="Hapus">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if(empty($dataKendaraan)): ?>
        <div style="text-align: center; padding: 30px; background: #f9f9f9; margin-top: 10px; border-radius: 8px;">
            <p style="color: #888;">Belum ada data kendaraan. Silakan tambah baru.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../layout_footer.php'; ?>