<?php
session_start();
if(!isset($_SESSION['role'])){
header("Location: ../login.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Arsip Teknik & Operasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#eef2f7,#d9e4f5);
font-family:'Segoe UI';
}

.header{
background:linear-gradient(135deg,#003366,#00509d);
color:white;
padding:20px 25px;
border-radius:15px;
margin-bottom:30px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.container{
max-width:1100px;
}

.main-box{
background:white;
border-radius:20px;
padding:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
width:100%;
display:flex;
flex-direction:column;
}

.card-box{
padding:25px;
border-radius:15px;
text-align:center;
cursor:pointer;
transition:0.3s;
}

.card-box:hover{
transform:translateY(-5px);
}

.icon{
font-size:40px;
color:#0d6efd;
margin-bottom:10px;
}

.child-box{
margin-top:10px;
padding-top:10px;
border-top:1px dashed #ccc;
}

.child-box a{
display:block;
width:100%;
margin-bottom:10px;
}

</style>

</head>

<body>

<div class="container mt-4">

<!-- HEADER -->
<div class="header d-flex justify-content-between align-items-center">
<h4><i class="fa fa-folder"></i> Arsip Teknik & Operasi</h4>
<a href="dashboard.php" class="btn btn-light btn-sm">
<i class="fa fa-arrow-left"></i> Kembali
</a>
</div>

<div class="row justify-content-center g-4">

<!-- SUB BAGIAN PERENCANAAN -->
<div class="col-lg-5 col-md-6 d-flex">
<div class="main-box">

<div class="card-box" data-bs-toggle="collapse" data-bs-target="#perencanaan">
<div class="icon"><i class="fa fa-chart-line"></i></div>
<h6>Sub Bagian Perencanaan & Pengendalian Operasi Umum</h6>
</div>

<div class="collapse" id="perencanaan">
<div class="child-box">

<a href="../penyimpananteknik/perencanaan_pengendalian_operasi.php" class="btn btn-outline-primary">
Kelompok Kerja Perencanaan & Pengendalian Operasi
</a>

</div>
</div>

</div>
</div>

<!-- SUB BAGIAN HSSE -->
<div class="col-lg-5 col-md-6 d-flex">
<div class="main-box">

<div class="card-box" data-bs-toggle="collapse" data-bs-target="#hsse">
<div class="icon"><i class="fa fa-shield-alt"></i></div>
<h6>Sub Bagian HSSE</h6>
</div>

<div class="collapse" id="hsse">
<div class="child-box">

<a href="../penyimpananteknik/kelompok_kerja_lingkungan.php" class="btn btn-outline-success">
Kelompok Kerja Lingkungan
</a>

<a href="../penyimpananteknik/kelompok_kerja_k3_pmk_pfso.php" class="btn btn-outline-success">
Kelompok Kerja K3, PMK & PFSO
</a>

</div>
</div>

</div>
</div>

<!-- SUB BAGIAN TEKNIK -->
<div class="col-lg-5 col-md-6 d-flex">
<div class="main-box">

<div class="card-box" data-bs-toggle="collapse" data-bs-target="#teknik">
<div class="icon"><i class="fa fa-cogs"></i></div>
<h6>Sub Bagian Teknik</h6>
</div>

<div class="collapse" id="teknik">
<div class="child-box">

<a href="../penyimpananteknik/kelompok_kerja_fasilitas.php" class="btn btn-outline-dark">
Kelompok Kerja Fasilitas
</a>

<a href="../penyimpananteknik/kelompok_kerja_utilitas_sistem_informasi.php" class="btn btn-outline-dark">
Kelompok Kerja Utilitas & Sistem Informasi
</a>

</div>
</div>

</div>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>