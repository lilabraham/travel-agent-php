<?php
// Panggil library FPDF
require('../library/fpdf/fpdf.php');
include '../config/Database.php';

// Ambil ID dari URL
$id_pemesanan = $_GET['id'];

// Koneksi Database Manual untuk ambil data
$db = new Database();
$conn = $db->koneksi;

// Query Data Lengkap (Join 3 Tabel)
$sql = "SELECT tb_pemesanan.*, master_user.nama_lengkap, master_layanan.nama_layanan, 
        master_layanan.rute_asal, master_layanan.rute_tujuan, master_layanan.waktu_berangkat, 
        tb_transaksi.tanggal_bayar, tb_transaksi.total_bayar
        FROM tb_pemesanan 
        JOIN master_user ON tb_pemesanan.id_user = master_user.id_user
        JOIN master_layanan ON tb_pemesanan.id_layanan = master_layanan.id_layanan
        LEFT JOIN tb_transaksi ON tb_pemesanan.id_pemesanan = tb_transaksi.id_pemesanan
        WHERE tb_pemesanan.id_pemesanan = '$id_pemesanan'";

$result = $conn->query($sql);
$data = $result->fetch_assoc();

// Jika data tidak ditemukan
if (!$data) { die("Data pemesanan tidak ditemukan."); }

// --- MULAI MEMBUAT PDF ---
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// Header Invoice
$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'INVOICE TRAVEL AGENT',0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->Cell(190,7,'Jalan Teknologi No. 1, Jakarta Indonesia',0,1,'C');
$pdf->Line(10, 25, 200, 25); // Garis lurus
$pdf->Ln(10);

// Info Pemesan / Penumpang
$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,10,'Detail Penumpang',0,1);

$pdf->SetFont('Arial','',10);
// Baris 1: Kode Booking
$pdf->Cell(40,8,'Kode Booking',0,0);      $pdf->Cell(10,8,':',0,0); $pdf->Cell(100,8,$data['kode_booking'],0,1);

// [UPDATE: MENAMPILKAN NAMA PENUMPANG & NO TELP]
// Baris 2: Nama Penumpang (Bukan nama akun login, tapi nama yg diinput)
$pdf->Cell(40,8,'Nama Penumpang',0,0);    $pdf->Cell(10,8,':',0,0); $pdf->Cell(100,8,$data['nama_penumpang'],0,1);
// Baris 3: Nomor Telepon
$pdf->Cell(40,8,'No. Telepon',0,0);       $pdf->Cell(10,8,':',0,0); $pdf->Cell(100,8,$data['nomor_telp'],0,1);
// [END UPDATE]

// Baris 4: Tanggal Pesan
$pdf->Cell(40,8,'Tanggal Pesan',0,0);     $pdf->Cell(10,8,':',0,0); $pdf->Cell(100,8,$data['tanggal_pemesanan'],0,1);

// Baris 5: Status Bayar
$pdf->Cell(40,8,'Status Bayar',0,0);      $pdf->Cell(10,8,':',0,0); 
if($data['status_pemesanan']=='dibayar') {
    $pdf->SetTextColor(0,128,0); // Warna Hijau
    $pdf->Cell(100,8,'LUNAS',0,1);
} else {
    $pdf->SetTextColor(255,0,0); // Warna Merah
    $pdf->Cell(100,8,'BELUM LUNAS',0,1);
}
$pdf->SetTextColor(0,0,0); // Hitamkan lagi

$pdf->Ln(5);

// Tabel Detail Tiket
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(200,220,255); // Warna latar kolom header
$pdf->Cell(80,10,'Layanan / Rute',1,0,'C',true);
$pdf->Cell(30,10,'Waktu',1,0,'C',true);
$pdf->Cell(30,10,'Jumlah',1,0,'C',true);
$pdf->Cell(50,10,'Total Harga',1,1,'C',true);

$pdf->SetFont('Arial','',10);
$pdf->Cell(80,10,$data['nama_layanan'] . " (" . $data['rute_asal'] . "-" . $data['rute_tujuan'] . ")",1,0);
$pdf->Cell(30,10,date('H:i', strtotime($data['waktu_berangkat'])),1,0,'C');
$pdf->Cell(30,10,$data['jumlah_tiket'] . " Tiket",1,0,'C');
$pdf->Cell(50,10,'Rp ' . number_format($data['total_harga_awal']),1,1,'R');

// Total Bayar
$pdf->SetFont('Arial','B',12);
$pdf->Cell(140,10,'TOTAL TAGIHAN',1,0,'R');
$pdf->Cell(50,10,'Rp ' . number_format($data['total_harga_awal']),1,1,'R');

$pdf->Ln(20);
$pdf->SetFont('Arial','I',10);
$pdf->Cell(190,10,'* Harap simpan bukti ini sebagai tiket perjalanan Anda.',0,1,'C');

// Output PDF (D = Download, I = Preview di browser)
$pdf->Output('I', 'Invoice-'.$data['kode_booking'].'.pdf');
?>