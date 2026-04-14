<?php
require('../../library/fpdf/fpdf.php');
include '../../config/Database.php';

$db = new Database();
$koneksi = $db->koneksi;

$tgl_awal = $_GET['awal'];
$tgl_akhir = $_GET['akhir'];
$metode = isset($_GET['metode']) ? $_GET['metode'] : 'semua';

// Query yang sama persis
$sql = "SELECT tb_pemesanan.*, master_user.nama_lengkap, master_layanan.nama_layanan 
        FROM tb_pemesanan 
        JOIN master_user ON tb_pemesanan.id_user = master_user.id_user
        JOIN master_layanan ON tb_pemesanan.id_layanan = master_layanan.id_layanan
        WHERE status_pemesanan = 'dibayar' 
        AND (DATE(tanggal_pemesanan) BETWEEN '$tgl_awal' AND '$tgl_akhir')";

if ($metode == 'kasir') {
    $sql .= " AND metode_pembayaran = 'kasir'";
} elseif ($metode == 'transfer') {
    $sql .= " AND metode_pembayaran != 'kasir'";
}

$sql .= " ORDER BY tanggal_pemesanan DESC";
$result = $koneksi->query($sql);

// --- SETUP PDF ---
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'LAPORAN KEUANGAN TRAVEL',0,1,'C');

// Sub Judul Dinamis
$jenis_laporan = "SEMUA TRANSAKSI";
if($metode == 'kasir') $jenis_laporan = "TRANSAKSI TUNAI (KASIR)";
if($metode == 'transfer') $jenis_laporan = "TRANSAKSI TRANSFER BANK";

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,10, $jenis_laporan, 0,1,'C');

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,5,'Periode: ' . date('d/m/Y', strtotime($tgl_awal)) . ' s/d ' . date('d/m/Y', strtotime($tgl_akhir)),0,1,'C');
$pdf->Line(10, 38, 200, 38);
$pdf->Ln(10);

// Header Tabel
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(230,230,230);
$pdf->Cell(10,10,'No',1,0,'C',true);
$pdf->Cell(30,10,'Tanggal',1,0,'C',true);
$pdf->Cell(60,10,'Pelanggan / Layanan',1,0,'C',true);
$pdf->Cell(40,10,'Metode Bayar',1,0,'C',true);
$pdf->Cell(50,10,'Total (Rp)',1,1,'C',true);

// Isi Tabel
$pdf->SetFont('Arial','',10);
$no = 1;
$total_omset = 0;

while($row = $result->fetch_assoc()){
    $total_omset += $row['total_harga_awal'];
    $metode_text = ($row['metode_pembayaran'] == 'kasir') ? 'TUNAI' : 'TRANSFER';
    
    $pdf->Cell(10,10,$no++,1,0,'C');
    $pdf->Cell(30,10,date('d/m/Y', strtotime($row['tanggal_pemesanan'])),1,0,'C');
    $pdf->Cell(60,10, substr($row['nama_lengkap'],0,15) . '...',1,0); // Nama dipotong biar muat
    $pdf->Cell(40,10,$metode_text,1,0,'C');
    $pdf->Cell(50,10,number_format($row['total_harga_awal']),1,1,'R');
}

// Total
$pdf->SetFont('Arial','B',10);
$pdf->Cell(140,10,'TOTAL PENDAPATAN',1,0,'R');
$pdf->Cell(50,10,'Rp '.number_format($total_omset),1,1,'R');

// Tanda Tangan
$pdf->Ln(15);
$pdf->Cell(120);
$pdf->Cell(60,5,'Jakarta, ' . date('d M Y'),0,1,'C');
$pdf->Cell(120);
$pdf->Cell(60,5,'Bagian Keuangan',0,1,'C');
$pdf->Ln(20);
$pdf->Cell(120);
$pdf->Cell(60,5,'( ......................... )',0,1,'C');

$pdf->Output();
?>