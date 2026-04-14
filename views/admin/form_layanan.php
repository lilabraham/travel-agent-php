<?php
include '../layout_header.php';
include '../../classes/Layanan.php';
include '../../classes/Kendaraan.php'; 

$obj = new Layanan();
$objKendaraan = new Kendaraan();

$listKendaraan = $objKendaraan->tampilData(); 
$detail = null;
$judul = "Tambah Layanan";
$aksi_form = "tambah";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $detail = $obj->detailData($id);
    $judul = "Edit Layanan";
    $aksi_form = "edit&id=$id";
}
?>

<div class="card" style="max-width: 600px; margin: auto;">
    <h2><?= $judul; ?></h2>
    
    <form action="proses_layanan.php?aksi=<?= $aksi_form; ?>" method="POST">
        
        <div class="form-group">
            <label>Nama Layanan</label>
            <input type="text" name="nama_layanan" required 
                   value="<?= @$detail['nama_layanan']; ?>" placeholder="Contoh: Eksekutif Pagi">
        </div>

        <div class="form-group">
            <label>Pilih Armada Kendaraan</label>
            <select name="id_kendaraan" required style="width: 100%; padding: 8px;">
                <option value="">-- Pilih Kendaraan --</option>
                <?php foreach($listKendaraan as $k): ?>
                    <option value="<?= $k['id_kendaraan']; ?>" 
                        <?= (@$detail['id_kendaraan'] == $k['id_kendaraan']) ? 'selected' : ''; ?>>
                        <?= $k['jenis_kendaraan']; ?> (Kapasitas: <?= $k['kapasitas_kursi']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <div class="form-group" style="flex: 1;">
                <label>Kota Asal</label>
                <input type="text" name="rute_asal" required value="<?= @$detail['rute_asal']; ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Kota Tujuan</label>
                <input type="text" name="rute_tujuan" required value="<?= @$detail['rute_tujuan']; ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Harga Tiket (Rp)</label>
            <input type="number" name="harga" required value="<?= @$detail['harga']; ?>">
        </div>

        <div class="form-group">
            <label>Waktu Keberangkatan</label>
            <input type="datetime-local" name="waktu_berangkat" required 
                   value="<?= @$detail['waktu_berangkat']; ?>">
        </div>

        <div class="form-group">
            <label>Stok Kursi Tersedia</label>
            <input type="number" name="stok_kursi_tersedia" required 
                   value="<?= @$detail['stok_kursi_tersedia']; ?>" placeholder="Sesuaikan dengan kapasitas mobil">
        </div>

        <button type="submit" class="btn-login" style="background: #007bff;">SIMPAN LAYANAN</button>
        <a href="kelola_layanan.php" style="display: block; text-align: center; margin-top: 10px; text-decoration: none;">Batal</a>
    </form>
</div>

<?php include '../layout_footer.php'; ?>