<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['role']) || 
   ($_SESSION['role'] != 'admin' &&
    $_SESSION['role'] != 'teknik' &&
    $_SESSION['role'] != 'keuangan' &&
    $_SESSION['role'] != 'komersial')){
    header("Location: ../login.php");
    exit;
}

/* =========================
   FILTER DATA BERDASARKAN ROLE
========================= */

$role = $_SESSION['role'];

if($role == 'admin'){
    
    $query = "
    SELECT * FROM daftar_nama
    WHERE status='Aktif'
    ORDER BY id ASC
    ";

} elseif($role == 'teknik'){

    $query = "
    SELECT * FROM daftar_nama
    WHERE status='Aktif'
    AND jenis_arsip='Teknik & Operasi'
    ORDER BY id ASC
    ";

} elseif($role == 'keuangan'){

    $query = "
    SELECT * FROM daftar_nama
    WHERE status='Aktif'
    AND jenis_arsip='Keuangan & SDM'
    ORDER BY id ASC
    ";

} elseif($role == 'komersial'){

    $query = "
    SELECT * FROM daftar_nama
    WHERE status='Aktif'
    AND jenis_arsip='Komersil & Kepatuhan Bisnis'
    ORDER BY id ASC
    ";

}

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Input Arsip</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#eef2f7;
    font-family:Segoe UI;
}

.box{
    max-width:1200px;
    margin:40px auto;
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

h2{
    font-weight:700;
    color:#0d3b66;
    margin-bottom:25px;
}

.table th{
    background:#0d47a1;
    color:white;
    text-align:center;
}

.table td{
    vertical-align:middle;
    text-align:center;
}

.btn-sm{
    border-radius:10px;
}

.logout{
    float:right;
}
</style>
</head>

<body>

<div class="box">

<a href="../logout.php" class="btn btn-danger btn-sm logout">Logout</a>

<h2>🗄️ Data Penginput</h2>

<div class="table-responsive">
<table class="table table-bordered table-hover">

<tr>
<th>No</th>
<th>Nama</th>
<th>Posisi</th>
<th>Jenis Arsip</th>
<th>Status</th>
<th>Tanggal Masuk</th>
<th>Kegiatan</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $no++; ?></td>
<td><?= strtoupper($d['nama']); ?></td>
<td><?= $d['posisi']; ?></td>
<td><?= $d['jenis_arsip']; ?></td>
<td>
<span class="badge bg-success"><?= $d['status']; ?></span>
</td>
<td><?= $d['tanggal_masuk']; ?></td>

<td>

<?php if($d['jenis_arsip']=="Teknik & Operasi"){ ?>

<a href="form_teknik.php?id=<?= $d['id']; ?>" 
class="btn btn-primary btn-sm">
Input Teknik & Operasi
</a>

<?php } elseif($d['jenis_arsip']=="Keuangan & SDM"){ ?>

<a href="form_keuangan.php?id=<?= $d['id']; ?>" 
class="btn btn-success btn-sm">
Input Keuangan & SDM
</a>

<?php } elseif($d['jenis_arsip']=="Komersil & Kepatuhan Bisnis"){ ?>

<a href="form_hsse.php?id=<?= $d['id']; ?>" 
class="btn btn-dark btn-sm">
Input Komersial & Kepatuhan Bisnis
</a>

<?php } ?>

</td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>