<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['nama'])){
    header("Location: ../login.php");
    exit;
}

$nama   = $_SESSION['nama'];
$divisi = strtoupper(trim($_SESSION['divisi'] ?? ''));

$judul = "";

if($divisi == "TEKNIK & OPERASI"){
    $judul = "Arsip Teknik & Operasi";
}
elseif($divisi == "KEUANGAN & SDM"){
    $judul = "Arsip Bagian Keuangan & SDM";
}
elseif($divisi == "KOMERSIAL & KEPATUHAN BISNIS"){
    $judul = "Arsip Komersial & Kepatuhan Bisnis";
}
else{
    echo "Divisi tidak dikenali";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(to bottom,#dfe6ee,#c5d0dc);
}

/* HEADER */
.header-box{
    background:#1f7a4d;
    color:white;
    padding:15px 25px;
    border-radius:15px;
    margin-bottom:30px;
}

/* CARD */
.card-menu{
    background:#f5f5f5;
    border-radius:15px;
    padding:30px;
    text-align:center;
    transition:0.3s;
}
.card-menu:hover{
    transform:scale(1.05);
}

.btn-menu{
    border:1px solid green;
    border-radius:10px;
    padding:10px;
    margin-top:10px;
    display:block;
    text-decoration:none;
    color:green;
}

.sub-menu{
    display:none;
    margin-top:10px;
    animation:fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(-5px);}
    to{opacity:1; transform:translateY(0);}
}

.card-menu{
    cursor:pointer;
}
</style>
</head>

<body>

<div class="container mt-4">

<!-- HEADER -->
<div class="header-box d-flex justify-content-between">
    <h5>📁 <?= $judul ?></h5>
    <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
</div>

<div class="row g-4">

<?php if($divisi == "TEKNIK & OPERASI"){ ?>

<!-- TEKNIK -->


<div class="col-md-4">
<div class="card-menu" onclick="toggleMenu('menu2')">

<h6>Sub Bagian HSSE</h6>

<div id="menu2" class="sub-menu">
<a href="../user/penyimpananteknik/kelompok_kerja_lingkungan.php" class="btn-menu">Kelompok Kerja Lingkungan</a>
<a href="../user/penyimpananteknik/kelompok_kerja_k3_pmk_pfso.php" class="btn-menu">Kelompok Kerja K3 PMK PFSO</a>
</div>

</div>
</div>

<div class="col-md-5">
<div class="card-menu" onclick="toggleMenu('menu1')">

<h6>Sub Bagian Perencanaan & Pengendalian Operasi Umum</h6>

<div id="menu1" class="sub-menu">
<a href="../user/penyimpananteknik/perencanaan_pengendalian_operasi.php" class="btn-menu">Kelompok Kerja Perencanaan</a>
</div>

</div>
</div>

<div class="col-md-3">
<div class="card-menu" onclick="toggleMenu('menu3')">
<h6>Sub Bagian Teknik</h6>
<div id="menu3" class="sub-menu">
<a href="../user/penyimpananteknik/kelompok_kerja_fasilitas.php" class="btn-menu">Kelompok Kerja Fasilitas</a>
<a href="../user/penyimpananteknik/kelompok_kerja_utilitas_sistem_informasi.php" class="btn-menu">Kelompok Kerja Utilitas</a>
</div>
</div>
</div>

<?php } ?>


<?php if($divisi == "KEUANGAN & SDM"){ ?>

<!-- KEUANGAN -->
<div class="col-md-6">
<div class="card-menu" onclick="toggleMenu('menu1')">
<h6>Sub Bagian Keuangan</h6>
<div id="menu1" class="sub-menu">
<a href="../user/Penyimpanankeuangan/kelompok_kerja_anggaran_dan_akuntansi.php" class="btn-menu">Anggaran & Akuntansi</a>
<a href="../user/penyimpanankeuangan/kelompok_kerja_perbendaharaan.php" class="btn-menu">Perbendaharaan</a>
</div>
</div>
</div>

<div class="col-md-6">
<div class="card-menu" onclick="toggleMenu('menu2')">
<h6>Sub Bagian SDM</h6>
<div id="menu2" class="sub-menu">
<a href="../user/penyimpanankeuangan/kelompok_kerja_sdm_umum_dan_kbl.php" class="btn-menu">SDM & Umum</a>
</div>
</div>
</div>
<?php } ?>


<?php if($divisi == "KOMERSIAL & KEPATUHAN BISNIS"){ ?>

<!-- KOMERSIAL -->
<div class="col-md-3">
<div class="card-menu" onclick="toggleMenu('menu6')">
<h6>Sub Bagian Hukum</h6>
<div id="menu6" class="sub-menu">
<a href="../user/penyimpanankomersial/hukum_asuransi.php" class="btn-menu">Hukum & Asuransi</a>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card-menu" onclick="toggleMenu('menu7')">
<h6>Manajemen Resiko</h6>
<div id="menu7" class="sub-menu">
<a href="../user/penyimpanankomersial/manajemen_resiko.php" class="btn-menu">Resiko & Mutu</a>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card-menu" onclick="toggleMenu('menu8')">
<h6>Komersial</h6>
<div id="menu8" class="sub-menu">
<a href="../user/penyimpanankomersial/komersial.php" class="btn-menu">Kelompok Komersial</a>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card-menu" onclick="toggleMenu('menu9')">
<h6>Properti</h6>
<div id="menu9" class="sub-menu">
<a href="../user/penyimpanankomersial/properti.php" class="btn-menu">Kelompok Properti</a>
</div>
</div>
</div>

<?php } ?>

</div>

</div>
<script>
function toggleMenu(id){
    let menus = document.querySelectorAll('.sub-menu');

    menus.forEach(m => {
        if(m.id !== id){
            m.style.display = "none";
        }
    });

    let el = document.getElementById(id);
    el.style.display = (el.style.display === "block") ? "none" : "block";
}
</script>
</body>
</html>