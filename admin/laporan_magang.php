<?php
session_start();
include "../config/koneksi.php";


/* ================= DOWNLOAD EXCEL FIX JENIS ARSIP ================= */

if(isset($_GET['excel'])){

$mode    = $_GET['excel'] ?? "all";
$periode = $_GET['periode'] ?? "all";

/* NAMA DIVISI */

if($mode=="teknik"){
    $bagian = "arsip_teknik";
}elseif($mode=="keuangan"){
    $bagian = "arsip_keuangan";
}elseif($mode=="hsse"){
    $bagian = "arsip_komersial";
}else{
    $bagian = "semua_arsip";
}

/* NAMA PERIODE */

if($periode=="minggu"){
    $waktu = "mingguan";
}elseif($periode=="bulan"){
    $waktu = "bulanan";
}elseif($periode=="tahun"){
    $waktu = "tahunan";
}else{
    $waktu = "semua_periode";
}

/* NAMA FILE */

$namaFile = $bagian."_".$waktu.".xls";

/* HEADER DOWNLOAD */

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$namaFile");

echo "
<table border='0' width='100%'>
<tr>
<td align='center'>
<b style='font-size:22px;'>LAPORAN INPUT ARSIP PELINDO TELUK BAYUR REGIONAL 2</b>
</td>
</tr>
<tr>
<td align='center'>
Tanggal Cetak : ".date("d-m-Y")."
</td>
</tr>
</table>
<hr><br>
";

$mode    = $_GET['excel'] ?? "all";
$periode = $_GET['periode'] ?? "all";

/* ================= FILTER ================= */

$filter = "WHERE posisi IN ('Anak Magang','Staf')";

if($periode=="minggu"){
$filter .= " AND YEARWEEK(tanggal_laporan,1)=YEARWEEK(CURDATE(),1)";
}

if($periode=="bulan"){
$filter .= " AND MONTH(tanggal_laporan)=MONTH(CURDATE())
AND YEAR(tanggal_laporan)=YEAR(CURDATE())";
}

if($periode=="tahun"){
$filter .= " AND YEAR(tanggal_laporan)=YEAR(CURDATE())";
}

/* ================= FUNCTION ================= */

function cetakExcel($conn,$judul,$tabel,$filter){

$q = mysqli_query($conn,"
SELECT 
nama_petugas,
tanggal_laporan,
jenis_arsip,
jenis_naskah,
SUM(jumlah) as jumlah
FROM $tabel
$filter
GROUP BY nama_petugas,tanggal_laporan,jenis_arsip,jenis_naskah
ORDER BY tanggal_laporan DESC
");

$data = [];

while($r = mysqli_fetch_assoc($q)){

/* key dibedakan juga pakai jenis arsip */
$key = $r['nama_petugas']."|".$r['tanggal_laporan']."|".$r['jenis_arsip'];

if(!isset($data[$key])){
$data[$key] = [
'nama'   => $r['nama_petugas'],
'tanggal'=> $r['tanggal_laporan'],
'arsip'  => $r['jenis_arsip'],
'total'  => 0,
'detail' => []
];
}

$data[$key]['total'] += $r['jumlah'];

$data[$key]['detail'][] = [
'jenis_naskah' => $r['jenis_naskah'],
'jumlah'       => $r['jumlah']
];

}

echo "<h3>$judul</h3>";

echo "
<table border='1'>
<tr style='background:#d9e1f2;font-weight:bold;'>
<th>No</th>
<th>Nama</th>
<th>Tanggal</th>
<th>Jenis Arsip</th>
<th>Jenis Naskah</th>
<th>Jumlah</th>
<th>Total</th>
</tr>
";

$no = 1;

foreach($data as $d){

$rowspan = count($d['detail']);
$first = true;

foreach($d['detail'] as $x){

echo "<tr>";

if($first){

echo "<td rowspan='$rowspan'>".$no++."</td>";
echo "<td rowspan='$rowspan'>".$d['nama']."</td>";
echo "<td rowspan='$rowspan'>".$d['tanggal']."</td>";
echo "<td rowspan='$rowspan'>".$d['arsip']."</td>";

}

echo "<td>".$x['jenis_naskah']."</td>";
echo "<td>".$x['jumlah']."</td>";

if($first){
echo "<td rowspan='$rowspan'><b>".$d['total']."</b></td>";
}

echo "</tr>";

$first = false;

}

}

echo "</table><br><br>";

}

/* ================= CETAK ================= */

if($mode=="all" || $mode=="teknik"){
cetakExcel($conn,"ARSIP TEKNIK & OPERASI","laporan_teknik",$filter);
}

if($mode=="all" || $mode=="keuangan"){
cetakExcel($conn,"ARSIP KEUANGAN & SDM","laporan_keuangan",$filter);
}

if($mode=="all" || $mode=="hsse"){
cetakExcel($conn,"ARSIP KOMERSIAL & KEPATUHAN BISNIS","laporan_hsse",$filter);
}

exit;
}
if(!isset($_SESSION['role'])){
    header("Location: ../login.php");
    exit;
}

/* ================= FILTER ================= */

$cari  = $_GET['search'] ?? "";
$jenis = $_GET['jenis'] ?? "semua";

$where = "WHERE posisi IN ('Anak Magang','Staf')";

$where_teknik   = $where;
$where_hsse     = $where;
$where_keuangan = $where;

if($jenis == "teknik"){
    $where_hsse .= " AND 1=0";
    $where_keuangan .= " AND 1=0";
}

if($jenis == "hsse"){
    $where_teknik .= " AND 1=0";
    $where_keuangan .= " AND 1=0";
}

if($jenis == "keuangan"){
    $where_teknik .= " AND 1=0";
    $where_hsse .= " AND 1=0";
}

if($cari != ""){
$search = " AND (
nama_petugas LIKE '%$cari%' OR
jenis_naskah LIKE '%$cari%' OR
jenis_arsip LIKE '%$cari%' OR
tanggal_laporan LIKE '%$cari%'
)";

$where_teknik   .= $search;
$where_hsse     .= $search;
$where_keuangan .= $search;
}

/* ================= FUNCTION ================= */

function ambilLaporan($conn,$tabel,$where){

$q = mysqli_query($conn,"
SELECT 
nama_petugas,
tanggal_laporan,
jenis_naskah,
jenis_arsip,
SUM(jumlah) as jumlah
FROM $tabel
$where
GROUP BY nama_petugas,tanggal_laporan,jenis_naskah,jenis_arsip
ORDER BY tanggal_laporan DESC
");

$data = [];

while($row = mysqli_fetch_assoc($q)){

$key = $row['nama_petugas']."|".$row['tanggal_laporan'];

if(!isset($data[$key])){
$data[$key]=[
'nama'=>$row['nama_petugas'],
'tanggal'=>$row['tanggal_laporan'],
'total'=>0,
'jenis'=>[],
'arsip_list'=>[]
];
}

$data[$key]['total'] += $row['jumlah'];

$data[$key]['jenis'][] = [
'jenis'=>$row['jenis_naskah'],
'jumlah'=>$row['jumlah']
];

if(!in_array($row['jenis_arsip'],$data[$key]['arsip_list'])){
$data[$key]['arsip_list'][] = $row['jenis_arsip'];
}

}

foreach($data as $k=>$v){
$data[$k]['arsip'] = implode(", ", $v['arsip_list']);
}

return $data;
}

/* ================= AMBIL DATA ================= */

$data_teknik   = ambilLaporan($conn,"laporan_teknik",$where_teknik);
$data_hsse     = ambilLaporan($conn,"laporan_hsse",$where_hsse);
$data_keuangan = ambilLaporan($conn,"laporan_keuangan",$where_keuangan);

/* ================= TOTAL ================= */

$total = count($data_teknik) + count($data_hsse) + count($data_keuangan);

function tampilkanTabel($judul,$warna,$icon,$data){
?>

<h5 class="mt-4 <?= $warna ?>">
<?= $icon ?> <?= $judul ?>
</h5>

<div style="max-height:400px; overflow-y:auto;">
<table class="table table-bordered table-hover">

<tr class="table-dark text-center">
<th>No</th>
<th>Nama Petugas</th>
<th>Tanggal</th>
<th>Jenis Naskah</th>
<th>Jenis Arsip</th>
<th>Jumlah</th>
<th>Total</th>
</tr>

<?php
$no=1;

foreach($data as $d){

$rowspan = count($d['jenis']);
$first = true;

foreach($d['jenis'] as $j){
?>

<tr>

<?php if($first){ ?>
<td rowspan="<?= $rowspan ?>"><?= $no++ ?></td>
<td rowspan="<?= $rowspan ?>"><?= strtoupper($d['nama']) ?></td>
<td rowspan="<?= $rowspan ?>"><?= $d['tanggal'] ?></td>
<?php } ?>

<td><?= $j['jenis'] ?></td>

<?php if($first){ ?>
<td rowspan="<?= $rowspan ?>"><?= $d['arsip'] ?? '-' ?></td>
<?php } ?>

<td><?= $j['jumlah'] ?></td>

<?php if($first){ ?>
<td rowspan="<?= $rowspan ?>"><b><?= $d['total'] ?></b></td>
<?php } ?>

</tr>

<?php
$first=false;
}
}
?>

</table>
</div>

<?php } ?>

<!DOCTYPE html>
<html>
<head>
<title>Total Laporan Arsip</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef2f7;
font-family:Segoe UI;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

<h5 class="mb-0">📊 Total Laporan Penginputan Arsip</h5>

<a href="dashboard.php" class="btn btn-danger btn-sm">
Kembali
</a>

</div>

<div class="card-body">
    <!-- DOWNLOAD LAPORAN -->

<div class="card p-3 mb-3">

<h6><b>Download Laporan</b></h6>

<form method="GET">

<div class="row g-2">

<div class="col-md-3">

<select name="excel" class="form-control">

<option value="all">Semua Arsip</option>
<option value="teknik">Arsip Teknik</option>
<option value="keuangan">Arsip Keuangan</option>
<option value="hsse">Arsip Komersial</option>

</select>

</div>

<div class="col-md-2">
<button name="periode" value="minggu" class="btn btn-success w-100">
Mingguan
</button>
</div>

<div class="col-md-2">
<button name="periode" value="bulan" class="btn btn-primary w-100">
Bulanan
</button>
</div>

<div class="col-md-2">
<button name="periode" value="tahun" class="btn btn-warning w-100">
Tahunan
</button>
</div>

<div class="col-md-2">
<button name="periode" value="all" class="btn btn-dark w-100">
Semua
</button>
</div>

</div>

</form>

</div>



<!-- SURAT MAGANG -->

<div class="card p-3 mb-4">

<h6><b>Buat Surat Magang</b></h6>

<form action="download_surat_magang.php" method="GET">

<div class="row g-2">

<div class="col-md-4">

<select name="nama" class="form-control" required>

<option value="">Pilih Nama</option>

<?php
$nama = mysqli_query($conn,"
SELECT DISTINCT nama_petugas FROM (

SELECT nama_petugas,posisi FROM laporan_teknik
UNION ALL
SELECT nama_petugas,posisi FROM laporan_keuangan
UNION ALL
SELECT nama_petugas,posisi FROM laporan_hsse

) as data
WHERE posisi IN ('Anak Magang','Staf')
");

while($n=mysqli_fetch_assoc($nama)){
?>

<option value="<?= $n['nama_petugas'] ?>">
<?= strtoupper($n['nama_petugas']) ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-3">
<input type="date" name="tgl_awal" class="form-control" required>
</div>

<div class="col-md-3">
<input type="date" name="tgl_akhir" class="form-control" required>
</div>

<div class="col-md-2">
<button class="btn btn-danger w-100">
Download Surat
</button>
</div>

</div>

</form>

</div>

<p><b>Total Data :</b> <?= $total ?></p>

<form method="GET" class="mb-4">

<div class="row">

<div class="col-md-4">
<input type="text"
name="search"
value="<?= $cari ?>"
class="form-control"
placeholder="Cari nama / jenis / tanggal">
</div>

<div class="col-md-3">
<select name="jenis" class="form-control">

<option value="semua">Semua Arsip</option>

<option value="teknik" <?= ($jenis=="teknik")?"selected":"" ?>>
Arsip Teknik
</option>

<option value="keuangan" <?= ($jenis=="keuangan")?"selected":"" ?>>
Arsip Keuangan
</option>

<option value="hsse" <?= ($jenis=="hsse")?"selected":"" ?>>
Arsip Komersial
</option>

</select>
</div>

<div class="col-md-2">
<button class="btn btn-primary w-100">
Search
</button>
</div>

<div class="col-md-2">
<a href="laporan_magang.php" class="btn btn-secondary w-100">
Reset
</a>
</div>

</div>

</form>

<?php
if($jenis=="semua" || $jenis=="teknik"){
tampilkanTabel("Arsip Teknik & Operasi","text-primary","📁",$data_teknik);
}

if($jenis=="semua" || $jenis=="hsse"){
tampilkanTabel("Arsip Komersial & Kepatuhan Bisnis","text-danger","🛡️",$data_hsse);
}

if($jenis=="semua" || $jenis=="keuangan"){
tampilkanTabel("Arsip Keuangan & SDM","text-success","💰",$data_keuangan);
}
?>

</div>
</div>
</div>

</body>
</html>