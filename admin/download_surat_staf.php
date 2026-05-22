<?php

include "../config/koneksi.php";
require __DIR__ . '/../library/fpdf.php';

$nama      = $_GET['nama'] ?? '';
$tgl_awal  = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

if($nama=='' || $tgl_awal=='' || $tgl_akhir==''){
    die("Data tidak lengkap");
}


/* ================= HITUNG TOTAL ARSIP ================= */

/* ================= HITUNG TOTAL ARSIP ================= */

$queryTotal = mysqli_query($conn,"
SELECT SUM(jumlah) as total
FROM (

SELECT jumlah, tanggal_laporan, nama_petugas
FROM laporan_teknik

UNION ALL

SELECT jumlah, tanggal_laporan, nama_petugas
FROM laporan_keuangan

UNION ALL

SELECT jumlah, tanggal_laporan, nama_petugas
FROM laporan_hsse
) as data

WHERE nama_petugas='$nama'
AND tanggal_laporan BETWEEN '$tgl_awal' AND '$tgl_akhir'
");

$dataTotal = mysqli_fetch_assoc($queryTotal);
$total = $dataTotal['total'] ?? 0;


/* ================= AMBIL JENIS NASKAH ================= */

$queryJenis = mysqli_query($conn,"
SELECT jenis_naskah, SUM(jumlah) as jumlah
FROM (

SELECT jenis_naskah, jumlah, jenis_arsip, tanggal_laporan, nama_petugas
FROM laporan_teknik

UNION ALL

SELECT jenis_naskah, jumlah, jenis_arsip, tanggal_laporan, nama_petugas
FROM laporan_keuangan

UNION ALL

SELECT jenis_naskah, jumlah, jenis_arsip, tanggal_laporan, nama_petugas
FROM laporan_hsse

) as data

WHERE nama_petugas='$nama'
AND tanggal_laporan BETWEEN '$tgl_awal' AND '$tgl_akhir'

GROUP BY jenis_naskah
");


/* ================= PDF ================= */

$pdf = new FPDF();
$pdf->AddPage();


/* ================= LOGO ================= */

$pdf->Image('../assets/pelindob.png',10,8,25);


/* ================= HEADER ================= */

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'LAPORAN HASIL INPUT ARSIP',0,1,'C');

$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'ANAK STAF PELINDO TELUK BAYUR REGIONAL II',0,1,'C');

$pdf->Ln(5);


/* ================= DATA PETUGAS ================= */

$pdf->SetFont('Arial','',12);

$pdf->Cell(60,8,'Nama Petugas',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,strtoupper($nama),0,1);

$pdf->Cell(60,8,'Periode Magang',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,$tgl_awal." s/d ".$tgl_akhir,0,1);

$pdf->Cell(60,8,'Total Arsip Diinput',0,0);
$pdf->Cell(5,8,':',0,0);
$pdf->Cell(100,8,$total." Arsip",0,1);

$pdf->Ln(10);


/* ================= TABEL JENIS NASKAH ================= */

$pdf->SetFont('Arial','B',12);

$pdf->Cell(120,8,'Jenis Naskah',1,0,'C');
$pdf->Cell(40,8,'Jumlah',1,1,'C');

$pdf->SetFont('Arial','',12);

while($row = mysqli_fetch_assoc($queryJenis)){

$pdf->Cell(120,8,$row['jenis_naskah'],1,0);
$pdf->Cell(40,8,$row['jumlah'],1,1,'C');

}


/* ================= TANDA TANGAN ================= */

$pdf->Ln(20);

$pdf->Cell(0,8,'Padang, '.date("d F Y"),0,1,'R');

$pdf->Ln(20);

$pdf->Cell(0,8,'________________________',0,1,'R');


/* ================= OUTPUT ================= */

$pdf->Output('D','surat_laporan_magang_'.$nama.'.pdf');

?>