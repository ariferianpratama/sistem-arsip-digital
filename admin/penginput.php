<?php
session_start();
include "../config/koneksi.php";

/* =========================================
   CEK LOGIN ADMIN
========================================= */
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php");
    exit;
}

$pesan = "";

/* =========================================
   TAMBAH DATA
========================================= */
if(isset($_POST['simpan'])){

    $nama         = strtoupper(trim($_POST['nama']));
    $posisi       = $_POST['posisi'];
    $jenis_arsip  = $_POST['jenis_arsip'];
    $nama_kampus  = strtoupper(trim($_POST['nama_kampus']));
    $tanggal      = $_POST['tanggal_masuk'];

    /* STATUS OTOMATIS */
    $status = "Aktif";

    if($nama=="" || $posisi=="" || $jenis_arsip=="" || $tanggal==""){
        $pesan = "Semua data wajib diisi!";
    }else{

        if($posisi=="Staf"){
            $nama_kampus = "";
        }

        mysqli_query($conn,"
        INSERT INTO daftar_nama
        (nama,posisi,jenis_arsip,nama_kampus,status,tanggal_masuk)
        VALUES
        ('$nama','$posisi','$jenis_arsip','$nama_kampus','$status','$tanggal')
        ");

        echo "<script>
        alert('Data penginput berhasil disimpan!');
        window.location='penginput.php';
        </script>";
        exit;
    }
}

/* =========================================
   HAPUS DATA
========================================= */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM daftar_nama WHERE id='$id'");

    header("Location: penginput.php");
    exit;
}

/* =========================================
   UBAH STATUS
========================================= */
if(isset($_GET['status'])){

    $id = $_GET['id'];
    $status = $_GET['status'];

    mysqli_query($conn,"
    UPDATE daftar_nama
    SET status='$status'
    WHERE id='$id'
    ");

    header("Location: penginput.php");
    exit;
}

/* =========================================
   UPDATE DATA
========================================= */
if(isset($_POST['update'])){

    $id     = $_POST['id'];
    $nama   = strtoupper($_POST['nama']);
    $posisi = $_POST['posisi'];
    $jenis  = $_POST['jenis_arsip'];
    $status = $_POST['status'];

    $get = mysqli_query($conn,"SELECT nama FROM daftar_nama WHERE id='$id'");
    $lama = mysqli_fetch_assoc($get);
    $nama_lama = $lama['nama'];

    mysqli_query($conn,"
    UPDATE daftar_nama SET
    nama='$nama',
    posisi='$posisi',
    jenis_arsip='$jenis',
    status='$status'
    WHERE id='$id'
    ");

    mysqli_query($conn,"UPDATE laporan_teknik SET nama_petugas='$nama' WHERE nama_petugas='$nama_lama'");
    mysqli_query($conn,"UPDATE laporan_keuangan SET nama_petugas='$nama' WHERE nama_petugas='$nama_lama'");
    mysqli_query($conn,"UPDATE laporan_hsse SET nama_petugas='$nama' WHERE nama_petugas='$nama_lama'");

    header("Location: penginput.php");
    exit;
}

/* =========================================
   SEARCH
========================================= */
$cari = $_GET['cari'] ?? "";
$where = "";

if($cari!=""){
    $where = "WHERE
    nama LIKE '%$cari%' OR
    posisi LIKE '%$cari%' OR
    jenis_arsip LIKE '%$cari%'";
}

/* =========================================
   STATISTIK
========================================= */
$statistik = [];

$q = mysqli_query($conn,"
SELECT 
LOWER(nama) as nama,

SUM(CASE WHEN DATE(tanggal)=CURDATE()
THEN jumlah ELSE 0 END) as hari_ini,

SUM(CASE WHEN YEARWEEK(tanggal,1)=YEARWEEK(CURDATE(),1)
THEN jumlah ELSE 0 END) as minggu_ini,

SUM(CASE WHEN MONTH(tanggal)=MONTH(CURDATE())
AND YEAR(tanggal)=YEAR(CURDATE())
THEN jumlah ELSE 0 END) as bulan_ini

FROM(
SELECT LOWER(nama_petugas) as nama,tanggal_laporan as tanggal,jumlah FROM laporan_teknik
UNION ALL
SELECT LOWER(nama_petugas) as nama,tanggal_laporan as tanggal,jumlah FROM laporan_keuangan
UNION ALL
SELECT LOWER(nama_petugas) as nama,tanggal_laporan as tanggal,jumlah FROM laporan_hsse
) as semua

GROUP BY nama
");

while($s=mysqli_fetch_assoc($q)){
    $statistik[$s['nama']] = $s;
}

/* =========================================
   AMBIL DATA
========================================= */
$data = mysqli_query($conn,"
SELECT * FROM daftar_nama
$where
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Manajemen Penginput Premium</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
background:linear-gradient(135deg,#003366,#00509d);
font-family:'Segoe UI';
padding:30px 10px;
min-height:100vh;
}

.card{
border:none;
border-radius:22px;
overflow:hidden;
box-shadow:0 20px 50px rgba(0,0,0,.25);
}

.card-header{
background:linear-gradient(135deg,#0d6efd,#002f6c);
color:white;
padding:25px;
}

.form-control,.form-select{
height:45px;
border-radius:12px;
}

.btn{
border-radius:12px;
font-weight:600;
}

.table th{
background:#003366;
color:white;
text-align:center;
position:sticky;
top:0;
z-index:2;
}

.table td{
text-align:center;
vertical-align:middle;
}

.scroll-box{
max-height:430px;
overflow-y:auto;
border:1px solid #dee2e6;
border-radius:12px;
}

.info-box{
background:#f8f9fa;
padding:14px;
border-radius:12px;
font-weight:600;
text-align:center;
}
</style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-lg-12">

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">

<div>
<h4><i class="fa fa-users"></i> Manajemen Penginput Arsip</h4>
<small>Status otomatis aktif saat input</small>
</div>

<div>
<a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
<a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>

<div class="card-body p-4">

<?php if($pesan!=""){ ?>
<div class="alert alert-warning"><?= $pesan ?></div>
<?php } ?>

<!-- FORM -->
<h5 class="mb-3">Tambah Penginput</h5>

<form method="POST">

<div class="row g-3 mb-4">

<div class="col-md-3">
<input type="text" name="nama" class="form-control" placeholder="Nama" required>
</div>

<div class="col-md-2">
<select name="posisi" id="posisi" class="form-select" onchange="toggleKampus()" required>
<option value="">Posisi</option>
<option>Anak Magang</option>
<option>Staf</option>
</select>
</div>

<div class="col-md-3">
<select name="jenis_arsip" class="form-select" required>
<option value="">Jenis Arsip</option>
<option>Teknik & Operasi</option>
<option>Keuangan & SDM</option>
<option>Komersial & Kepatuhan Bisnis</option>
</select>
</div>

<div class="col-md-2" id="kampusField">
<input type="text" name="nama_kampus" class="form-control" placeholder="Nama Kampus">
</div>

<div class="col-md-2">
<input type="date" name="tanggal_masuk" class="form-control" required>
</div>

<div class="col-md-12">
<button type="submit" name="simpan" class="btn btn-success w-100">
<i class="fa fa-save"></i> Simpan Penginput
</button>
</div>

</div>

</form>

<hr>

<!-- INFO -->
<div class="row mb-4">

<div class="col-md-4">
<div class="info-box">
Total :
<?php
$a=mysqli_query($conn,"SELECT COUNT(*) total FROM daftar_nama");
$b=mysqli_fetch_assoc($a);
echo $b['total'];
?>
</div>
</div>

<div class="col-md-4">
<div class="info-box">
Aktif :
<?php
$a=mysqli_query($conn,"SELECT COUNT(*) total FROM daftar_nama WHERE status='Aktif'");
$b=mysqli_fetch_assoc($a);
echo $b['total'];
?>
</div>
</div>

<div class="col-md-4">
<div class="info-box">
Tidak Aktif :
<?php
$a=mysqli_query($conn,"SELECT COUNT(*) total FROM daftar_nama WHERE status='Tidak Aktif'");
$b=mysqli_fetch_assoc($a);
echo $b['total'];
?>
</div>
</div>

</div>

<!-- SEARCH -->
<form method="GET" class="row g-2 mb-3">

<div class="col-md-10">
<input type="text" name="cari" class="form-control"
placeholder="Cari nama / posisi / jenis arsip"
value="<?= $cari ?>">
</div>

<div class="col-md-1">
<button class="btn btn-primary w-100">
<i class="fa fa-search"></i>
</button>
</div>

<div class="col-md-1">
<a href="penginput.php" class="btn btn-secondary w-100">
<i class="fa fa-refresh"></i>
</a>
</div>

</form>

<!-- TABLE -->
<div class="scroll-box">

<table class="table table-bordered table-hover mb-0">

<tr>
<th>No</th>
<th>Nama</th>
<th>Posisi</th>
<th>Jenis Arsip</th>
<th>Hari</th>
<th>Minggu</th>
<th>Bulan</th>
<th>Status</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>

<?php
$no=1;

while($d=mysqli_fetch_assoc($data)){

$nama = strtolower($d['nama']);

$hari   = $statistik[$nama]['hari_ini'] ?? 0;
$minggu = $statistik[$nama]['minggu_ini'] ?? 0;
$bulan  = $statistik[$nama]['bulan_ini'] ?? 0;
?>

<tr>

<td><?= $no++; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['posisi']; ?></td>
<td><?= $d['jenis_arsip']; ?></td>
<td><?= $hari; ?></td>
<td><?= $minggu; ?></td>
<td><?= $bulan; ?></td>

<td>
<?php if($d['status']=="Aktif"){ ?>
<span class="badge bg-success">Aktif</span>
<a href="?id=<?= $d['id'] ?>&status=Tidak Aktif"
class="btn btn-sm btn-outline-danger mt-1">Off</a>
<?php } else { ?>
<span class="badge bg-danger">Tidak Aktif</span>
<a href="?id=<?= $d['id'] ?>&status=Aktif"
class="btn btn-sm btn-outline-success mt-1">On</a>
<?php } ?>
</td>

<td><?= $d['tanggal_masuk']; ?></td>

<td>
<a href="?hapus=<?= $d['id']; ?>"
onclick="return confirm('Hapus data ini?')"
class="btn btn-danger btn-sm">
<i class="fa fa-trash"></i>
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>
</div>

</div>
</div>
</div>

<script>
function toggleKampus(){
let posisi = document.getElementById("posisi").value;
let kampus = document.getElementById("kampusField");

if(posisi=="Staf"){
kampus.style.display="none";
}else{
kampus.style.display="block";
}
}
toggleKampus();
</script>

</body>
</html>