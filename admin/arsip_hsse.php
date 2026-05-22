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
<title>Arsip Komersial & Kepatuhan Bisnis</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#eef2f7,#d9e4f5);
font-family:'Segoe UI';
}

/* HEADER */
.header{
background:linear-gradient(135deg,#198754,#157347);
color:white;
padding:20px 25px;
border-radius:15px;
margin-bottom:30px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* CONTAINER */
.container{
max-width:1100px;
}

/* BOX */
.main-box{
background:white;
border-radius:20px;
padding:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
width:100%;
display:flex;
flex-direction:column;
}

/* CARD */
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

/* ICON */
.icon{
font-size:40px;
color:#198754;
margin-bottom:10px;
}

/* CHILD */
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

/* RESPONSIVE */
@media(max-width:768px){
.main-box{
height:auto;
}
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="header d-flex justify-content-between align-items-center">
<h4><i class="fa fa-folder"></i> Arsip Komersial & Kepatuhan Bisnis</h4>
<a href="dashboard.php" class="btn btn-light btn-sm">
<i class="fa fa-arrow-left"></i> Kembali
</a>
</div>

<div class="row justify-content-center g-4">

<!-- HUKUM -->
<div class="col-lg-3 col-md-6 d-flex">
<div class="main-box">

<div class="card-box" data-bs-toggle="collapse" data-bs-target="#hukum">
<div class="icon"><i class="fa fa-balance-scale"></i></div>
<h6>Sub Bagian Hukum & Asuransi</h6>
</div>

<div class="collapse" id="hukum">
<div class="child-box">
<a href="../penyimpanankomersial/hukum_asuransi.php" class="btn btn-outline-success">
Kelompok Kerja Hukum Klaim & Asuransi
</a>
</div>
</div>

</div>
</div>

<!-- RESIKO -->
<div class="col-lg-3 col-md-6 d-flex">
<div class="main-box">

<div class="card-box" data-bs-toggle="collapse" data-bs-target="#resiko">
<div class="icon"><i class="fa fa-chart-pie"></i></div>
<h6>Sub Bagian Manajemen Resiko, Pengendalian Internal & Mutu</h6>
</div>

<div class="collapse" id="resiko">
<div class="child-box">
<a href="../penyimpanankomersial/manajemen_resiko.php" class="btn btn-outline-success">
Kelompok Kerja MANAJEMEN RESIKO & MUTU
</a>
</div>
</div>

</div>
</div>

<!-- KOMERSIAL -->
<div class="col-lg-3 col-md-6 d-flex">
<div class="main-box">

<div class="card-box" data-bs-toggle="collapse" data-bs-target="#komersial">
<div class="icon"><i class="fa fa-briefcase"></i></div>
<h6>Sub Bagian Komersial</h6>
</div>

<div class="collapse" id="komersial">
<div class="child-box">
<a href="../penyimpanankomersial/komersial.php" class="btn btn-outline-success">
Kelompok Kerja Komersial
</a>
</div>
</div>

</div>
</div>

<!-- PROPERTI -->
<div class="col-lg-3 col-md-6 d-flex">
<div class="main-box">

<div class="card-box" data-bs-toggle="collapse" data-bs-target="#properti">
<div class="icon"><i class="fa fa-building"></i></div>
<h6>Sub Bagian Properti</h6>
</div>

<div class="collapse" id="properti">
<div class="child-box">
<a href="../penyimpanankomersial/properti.php" class="btn btn-outline-success">
Kelompok Kerja Properti
</a>
</div>
</div>
<!-- kjr-->

</div>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>