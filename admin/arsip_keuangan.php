<?php
session_start();
if(!isset($_SESSION['role'])){
header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Struktur Arsip Keuangan & SDM</title>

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

/* CARD */
.card-box{
border-radius:20px;
padding:35px 25px;
text-align:center;
background:white;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
transition:all 0.3s ease;
cursor:pointer;
}

.card-box:hover{
transform:translateY(-10px) scale(1.03);
box-shadow:0 20px 40px rgba(0,0,0,0.15);
}

/* ICON */
.icon{
font-size:45px;
color:#198754;
margin-bottom:15px;
}

/* TEXT */
.card-box h6{
font-size:16px;
font-weight:600;
color:#333;
}

/* CHILD MENU */
.child-box{
background:white;
border-radius:15px;
padding:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
animation:fadeIn 0.4s ease;
}

.child-box a{
display:block;
margin-bottom:10px;
}

/* ANIMASI */
@keyframes fadeIn{
from{opacity:0; transform:translateY(-10px);}
to{opacity:1; transform:translateY(0);}
}

</style>

</head>

<body>

<div class="container mt-4">

<!-- HEADER -->
<div class="header d-flex justify-content-between align-items-center">
<h4><i class="fa fa-wallet"></i> Arsip Bagian Keuangan & SDM</h4>
<a href="dashboard.php" class="btn btn-light btn-sm">
<i class="fa fa-arrow-left"></i> Kembali
</a>
</div>

<!-- CARD -->
<div class="row justify-content-center g-4">

<!-- KEUANGAN -->
<div class="col-md-4">

<div class="card-box" data-bs-toggle="collapse" data-bs-target="#keuangan">
<div class="icon"><i class="fa fa-money-bill-wave"></i></div>
<h6>Sub Bagian Keuangan</h6>
</div>

<div class="collapse mt-3" id="keuangan">
<div class="child-box">

<a href="../Penyimpanankeuangan/kelompok_kerja_anggaran_dan_akuntansi.php?sub=Anggaran" class="btn btn-outline-success">
Kelompok Kerja Anggaran & Akuntansi
</a>

<a href="../Penyimpanankeuangan/kelompok_kerja_perbendaharaan.php?sub=Perbendaharaan" class="btn btn-outline-success">
Kelompok Kerja Perbendaharaan
</a>

</div>
</div>

</div>

<!-- SDM -->
<div class="col-md-4">

<div class="card-box" data-bs-toggle="collapse" data-bs-target="#sdm">
<div class="icon"><i class="fa fa-users"></i></div>
<h6>Sub Bagian SDM, Umum & KBL</h6>
</div>

<div class="collapse mt-3" id="sdm">
<div class="child-box">

<a href="../Penyimpanankeuangan/kelompok_kerja_sdm_umum_dan_kbl.php?sub=SDM_UMUM" class="btn btn-outline-primary">
Kelompok Kerja SDM, Umum & KBL
</a>

</div>
</div>

</div>

</div>

</div>

<!-- SCRIPT WAJIB -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>