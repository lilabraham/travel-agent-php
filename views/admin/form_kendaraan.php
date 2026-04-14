<?php
include '../layout_header.php';
include '../../classes/Kendaraan.php';

$obj = new Kendaraan();
$detail = null;
$judul = "Tambah Kendaraan";
$aksi_form = "tambah";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $detail = $obj->detailData($id);
    $judul = "Edit Kendaraan";
    $aksi_form = "edit&id=$id";
}
?>

<div class="card" style="max-width: 500px; margin: auto;">
    <h2><?= $judul; ?></h2>
    
    <form action="proses_kendaraan.php?aksi=<?= $aksi_form; ?>" method="POST">
        
        <div class="form-group">
            <label>Jenis Kendaraan</label>
            <select name="jenis_kendaraan" required style="width: 100%; padding: 8px;">
                <option value="">-- Pilih Jenis --</option>
                <option value="Bus Besar" <?= (@$detail['jenis_kendaraan']=='Bus Besar')?'selected':''; ?>>Bus Besar</option>
                <option value="Minibus/Elf" <?= (@$detail['jenis_kendaraan']=='Minibus/Elf')?'selected':''; ?>>Minibus/Elf</option>
                <option value="Mobil Pribadi" <?= (@$detail['jenis_kendaraan']=='Mobil Pribadi')?'selected':''; ?>>Mobil Pribadi</option>
            </select>
        </div>

        <div class="form-group">
            <label>Kapasitas Kursi (Per Unit)</label>
            <input type="number" name="kapasitas_kursi" required 
                   value="<?= @$detail['kapasitas_kursi']; ?>" placeholder="Contoh: 40">
        </div>

        <div class="form-group">
            <label>Jumlah Unit Tersedia</label>
            <input type="number" name="jumlah_unit" required 
                   value="<?= @$detail['jumlah_unit']; ?>" placeholder="Contoh: 5">
        </div>

        <button type="submit" class="btn-login" style="background: #007bff;">SIMPAN DATA</button>
        <a href="kelola_kendaraan.php" style="display: block; text-align: center; margin-top: 10px; text-decoration: none;">Batal</a>
    </form>
</div>

<?php include '../layout_footer.php'; ?>