<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['role']) || 
   ($_SESSION['role'] != 'admin')){
    header("Location: ../login.php");
    exit;
}



/* ================= TOTAL DATA ================= */

$q1 = mysqli_query($conn,"SELECT COUNT(*) as total FROM arsip_teknik");
$d1 = mysqli_fetch_assoc($q1);
$totalArsip = $d1['total'];

$qKeuangan = mysqli_query($conn,"SELECT COUNT(*) as total FROM arsip_keuangan");
$dKeuangan = mysqli_fetch_assoc($qKeuangan);
$totalKeuangan = $dKeuangan['total'];

$qHsse = mysqli_query($conn,"SELECT COUNT(*) as total FROM arsip_hsse");
$dHsse = mysqli_fetch_assoc($qHsse);
$totalHsse = $dHsse['total'];

$q2 = mysqli_query($conn,"SELECT COUNT(*) as total FROM daftar_nama");
$d2 = mysqli_fetch_assoc($q2);
$totalUser = $d2['total'];

/* ================= TOTAL LAPORAN ================= */

$qLaporan = mysqli_query($conn,"
SELECT COUNT(*) as total FROM (

    SELECT nama_petugas, tanggal_laporan
    FROM laporan_teknik
    GROUP BY nama_petugas, tanggal_laporan

    UNION ALL

    SELECT nama_petugas, tanggal_laporan
    FROM laporan_keuangan
    GROUP BY nama_petugas, tanggal_laporan

    UNION ALL

    SELECT nama_petugas, tanggal_laporan
    FROM laporan_hsse
    GROUP BY nama_petugas, tanggal_laporan

) as data
");

$dLaporan = mysqli_fetch_assoc($qLaporan);
$totalLaporan = $dLaporan['total'] ?? 0;

/* ================= STATISTIK MINGGU ================= */

$minggu = mysqli_query($conn,"
SELECT DATE(created_at) as tgl, COUNT(*) as total
FROM arsip_teknik
WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
GROUP BY DATE(created_at)
");

$data_minggu = [];
while($r = mysqli_fetch_assoc($minggu)){
    $data_minggu[] = $r;
}

/* ================= STATISTIK MINGGU KEUANGAN ================= */

$minggu_keuangan = mysqli_query($conn,"
SELECT DATE(created_at) as tgl, COUNT(*) as total
FROM arsip_keuangan
WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
GROUP BY DATE(created_at)
");

$data_minggu_keuangan = [];
while($r = mysqli_fetch_assoc($minggu_keuangan)){
    $data_minggu_keuangan[] = $r;
}

/* ================= STATISTIK MINGGU KOMERSIAL ================= */

$minggu_hsse = mysqli_query($conn,"
SELECT DATE(created_at) as tgl, COUNT(*) as total
FROM arsip_hsse
WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
GROUP BY DATE(created_at)
");

$data_minggu_hsse = [];
while($r = mysqli_fetch_assoc($minggu_hsse)){
    $data_minggu_hsse[] = $r;
}
/* ================= STATISTIK BULAN ================= */

$bulan = mysqli_query($conn,"
SELECT MONTH(created_at) as bulan, COUNT(*) as total
FROM arsip_teknik
GROUP BY MONTH(created_at)
");

$data_bulan=[];
while($r=mysqli_fetch_assoc($bulan)){
$data_bulan[]=$r;
}
/* ================= STATISTIK BULAN KEUANGAN ================= */

$bulan_keuangan = mysqli_query($conn,"
SELECT MONTH(created_at) as bulan, COUNT(*) as total
FROM arsip_keuangan
GROUP BY MONTH(created_at)
");

$data_bulan_keuangan=[];
while($r=mysqli_fetch_assoc($bulan_keuangan)){
$data_bulan_keuangan[]=$r;
}

/* ================= STATISTIK BULAN hsse ================= */

$bulanan_hsse = mysqli_query($conn,"
SELECT MONTH(created_at) as bulan, COUNT(*) as total
FROM arsip_hsse
GROUP BY MONTH(created_at)
");

$data_bulan_hsse=[];
while($r=mysqli_fetch_assoc($bulanan_hsse)){
$data_bulan_hsse[]=$r;
}

/* ================= STATISTIK TAHUN ================= */

$tahun = mysqli_query($conn,"
SELECT YEAR(created_at) as tahun, COUNT(*) as total
FROM arsip_teknik
GROUP BY YEAR(created_at)
");

$data_tahun=[];
while($r=mysqli_fetch_assoc($tahun)){
$data_tahun[]=$r;
}
/* ================= STATISTIK TAHUN KEUANGAN ================= */

$tahun_keuangan = mysqli_query($conn,"
SELECT YEAR(created_at) as tahun, COUNT(*) as total
FROM arsip_keuangan
GROUP BY YEAR(created_at)
");

$data_tahun_keuangan=[];
while($r=mysqli_fetch_assoc($tahun_keuangan)){
$data_tahun_keuangan[]=$r;
}

/* ================= STATISTIK TAHUN hsse ================= */

$tahunan_hsse = mysqli_query($conn,"
SELECT YEAR(created_at) as tahun, COUNT(*) as total
FROM arsip_hsse
GROUP BY YEAR(created_at)
");

$data_tahun_hsse=[];
while($r=mysqli_fetch_assoc($tahunan_hsse)){
$data_tahun_hsse[]=$r;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
margin:0;
font-family:'Segoe UI';
background:#eef2f7;
}

/* SIDEBAR */

.sidebar{
position:fixed;
width:230px;
height:100%;
background:linear-gradient(180deg,#003366,#001f3f);
color:white;
padding-top:20px;
}

.sidebar h5{
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
transition:0.3s;
}

.sidebar a:hover{
background:rgba(255,255,255,0.1);
padding-left:25px;
}

/* CONTENT */

.content{
margin-left:230px;
padding:30px;
}

/* TOPBAR */

.topbar{
background:white;
padding:15px 25px;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
margin-bottom:30px;
}

/* CARD */

.card-modern{
border:none;
border-radius:15px;
padding:20px;
color:white;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
transition:0.3s;
}

.card-modern:hover{
transform:translateY(-5px);
}

.card-modern h2{
font-size:26px;
}

.bg-arsip{
background:linear-gradient(135deg,#2e7d32,#43a047);
}

.bg-user{
background:linear-gradient(135deg,#1565c0,#42a5f5);
}

/* CHART */

.chart-box{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
margin-bottom:25px;
}

.bg-magang{
background:linear-gradient(135deg,#ff9800,#ffb74d);
}

.bg-staf{
background:linear-gradient(135deg,#8e24aa,#ba68c8);
}

</style>

</head>

<body>


<div class="sidebar">

<h5><i class="fa fa-folder-open"></i> Arsip Digital</h5>

<a href="dashboard.php">
<i class="fa fa-home"></i> Dashboard
</a>


<a href="daftar_user.php">
    <i class="fa fa-user"></i> Daftar User
</a>

<a href="penginput.php">
<i class="fa fa-users"></i> Daftar Penginput Arsip
</a>
<a data-bs-toggle="collapse" href="#menuInput">
<i class="fa fa-edit"></i> Input Data Arsip
</a>

<div class="collapse" id="menuInput">

<a href="form_teknik.php" style="padding-left:40px;">
<i class="fa fa-angle-right"></i> Input Teknik & Operasi
</a>

<a href="form_keuangan.php" style="padding-left:40px;">
<i class="fa fa-angle-right"></i> Input Keuangan & SDM
</a>

<a href="form_hsse.php" style="padding-left:40px;">
<i class="fa fa-angle-right"></i> Input Komersial & Kepatuhan Bisnis
</a>

</div>
<a data-bs-toggle="collapse" href="#menuArsip">
<i class="fa fa-folder"></i> Data Arsip
</a>
<div class="collapse" id="menuArsip">

<a href="admin_arsip.php" style="padding-left:40px;">
<i class="fa fa-angle-right"></i> Arsip Teknik & Operasi
</a>

<a href="arsip_keuangan.php" style="padding-left:40px;">
<i class="fa fa-angle-right"></i> Arsip Keuangan & SDM
</a>
<a href="arsip_hsse.php" style="padding-left:40px;">
<i class="fa fa-angle-right"></i> Arsip Komersial & Kepatuhan Bisnis
</a>

</div>
<a data-bs-toggle="collapse" href="#menuLaporan">
<i class="fa fa-chart-pie"></i> Menu Laporan
</a>

<div class="collapse show" id="menuLaporan">

<a href="laporan_magang.php" style="padding-left:40px;">
<i class="fa fa-angle-right"></i> Laporan Input Arsip
</a>

</div>

<a href="../logout.php">
<i class="fa fa-sign-out-alt"></i> Logout
</a>

</div>

<!-- CONTENT -->

<div class="content">


<div class="topbar d-flex justify-content-between">

<h5>Dashboard Admin</h5>

<div>

<i class="fa fa-user-circle"></i>

<b><?= $_SESSION['username']; ?></b>

</div>

</div>



<!-- CARD STATISTIK -->

<div class="row">

<!-- Arsip Teknik -->
<div class="col-md-4 mb-4">
<div class="card-modern bg-arsip text-center">
<i class="fa fa-database fa-2x"></i>
<h2><?= $totalArsip ?></h2>
<p>Total Arsip Teknik & Operasi</p>
</div>
</div>

<!-- Arsip Keuangan -->
<div class="col-md-4 mb-4">
<div class="card-modern text-center" style="background:linear-gradient(135deg,#1565c0,#42a5f5);">
<i class="fa fa-coins fa-2x"></i>
<h2><?= $totalKeuangan ?></h2>
<p>Total Arsip Keuangan & SDM</p>
</div>
</div>

<!-- Arsip hsse -->
<div class="col-md-4 mb-4">
<div class="card-modern text-center" style="background:linear-gradient(135deg,#1565c0,#42a5f5);">
<i class="fa fa-shield-halved fa-2x"></i>
<h2><?= $totalHsse ?></h2>
<p>Total Arsip Komersial & Kepatuhan Bisnis</p>
</div>
</div>

<div class="col-md-6 mb-4">
<div class="card-modern text-center" style="background:linear-gradient(135deg,#ff9800,#ffb74d);">
<i class="fa fa-file-lines fa-2x"></i>
<h2><?= $totalLaporan ?></h2>
<p>Total Laporan</p>
</div>
</div>

<div class="col-md-6 mb-4">
<div class="card-modern bg-user text-center">
<i class="fa fa-users fa-2x"></i>
<h2><?= $totalUser ?></h2>
<p>Total Penginput</p>
</div>
</div>

</div>


<!-- BARIS BARU TOTAL PENGINPUT -->


<!-- GRAFIK -->

<div class="row">

<div class="col-md-4">
<div class="chart-box">
<h6>Statistik 7 Hari Terakhir</h6>
<canvas id="minggu"></canvas>
</div>
</div>

<div class="col-md-4">
<div class="chart-box">
<h6>Statistik Per Bulan</h6>
<canvas id="bulan"></canvas>
</div>
</div>

<div class="col-md-4">
<div class="chart-box">
<h6>Statistik Per Tahun</h6>
<canvas id="tahun"></canvas>
</div>
</div>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<script>

/* MINGGU */

const mingguTeknik = <?php echo json_encode($data_minggu); ?>;
const mingguKeuangan = <?php echo json_encode($data_minggu_keuangan); ?>;
const mingguHsse = <?php echo json_encode($data_minggu_hsse); ?>;

const labelsMinggu = [
...new Set([
...mingguTeknik.map(i=>i.tgl),
...mingguKeuangan.map(i=>i.tgl),
...mingguHsse.map(i=>i.tgl)
])
];

new Chart(document.getElementById("minggu"),{
    type:"bar",
    data:{
        labels:labelsMinggu,
        datasets:[
            {
                label:"Arsip Teknik & OP",
                backgroundColor:"#42a5f5",
                data:labelsMinggu.map(m=>{
                    let d = mingguTeknik.find(x=>x.tgl==m);
                    return d ? d.total : 0;
                })
            },
            {
                label:"Arsip Keuangan & SDM",
                backgroundColor:"#00ab22",
                data:labelsMinggu.map(m=>{
                    let d = mingguKeuangan.find(x=>x.tgl==m);
                    return d ? d.total : 0;
                })
            },
                        {
                label:"Arsip Komersial & KBS",
                backgroundColor:"#ff2727",
                data:labelsMinggu.map(m=>{
                    let d = mingguHsse.find(x=>x.tgl==m);
                    return d ? d.total : 0;
                })
            }
        ]
    },
options:{
    scales:{
        y:{
            ticks:{
                display:false // ❗ hilangkan angka
            },
            grid:{
                display:false // ❗ hilangkan garis (opsional)
            }
        }
    }
}

});

/* BULAN */

const bulanTeknik = <?php echo json_encode($data_bulan); ?>;
const bulanKeuangan = <?php echo json_encode($data_bulan_keuangan); ?>;
const bulanHsse = <?php echo json_encode($data_bulan_hsse); ?>;

const labelsBulan = [
...new Set([
...bulanTeknik.map(i=>i.bulan),
...bulanKeuangan.map(i=>i.bulan),
...bulanHsse.map(i=>i.bulan)
])
];

new Chart(document.getElementById("bulan"),{
type:"bar",
data:{
labels:labelsBulan,
datasets:[
{
label:"Arsip Teknik & OP",
backgroundColor:"#4facfe",
borderRadius:10,
data:labelsBulan.map(b=>{
let d = bulanTeknik.find(x=>x.bulan==b);
return d ? d.total : 0;
})
},
{
label:"Arsip Keuangan & SDM",
backgroundColor:"#00c853",
borderRadius:10,
data:labelsBulan.map(b=>{
let d = bulanKeuangan.find(x=>x.bulan==b);
return d ? d.total : 0;
})
},
{
label:"Arsip Komersial & KBS",
backgroundColor:"#ff2727",
borderRadius:10,
data:labelsBulan.map(b=>{
let d = bulanHsse.find(x=>x.bulan==b);
return d ? d.total : 0;
})
}
]
},
options:{
    scales:{
        y:{
            ticks:{
                display:false // ❗ hilangkan angka
            },
            grid:{
                display:false // ❗ hilangkan garis (opsional)
            }
        }
    }
}

});


/* TAHUN */

/* TAHUN */

const tahunTeknik = <?php echo json_encode($data_tahun); ?>;
const tahunKeuangan = <?php echo json_encode($data_tahun_keuangan); ?>;
const tahunHsse = <?php echo json_encode($data_tahun_hsse); ?>;

const labelsTahun = [
...new Set([
...tahunTeknik.map(i=>i.tahun),
...tahunKeuangan.map(i=>i.tahun),
...tahunHsse.map(i=>i.tahun)
])
];

new Chart(document.getElementById("tahun"),{
type:"bar",
data:{
labels:labelsTahun,
datasets:[
{
label:"Arsip Teknik & OP",
backgroundColor:"#4facfe",
borderRadius:10,
data:labelsTahun.map(t=>{
let d = tahunTeknik.find(x=>x.tahun==t);
return d ? d.total : 0;
})
},
{
label:"Arsip Keuangan & SDM",
backgroundColor:"#00c853",
borderRadius:10,
data:labelsTahun.map(t=>{
let d = tahunKeuangan.find(x=>x.tahun==t);
return d ? d.total : 0;
})
},

{
label:"Arsip Komersial & KBS",
backgroundColor:"#ff2727",
borderRadius:10,
data:labelsTahun.map(t=>{
let d = tahunHsse.find(x=>x.tahun==t);
return d ? d.total : 0;
})
}
]
},
options:{
    scales:{
        y:{
            ticks:{
                display:false // ❗ hilangkan angka
            },
            grid:{
                display:false // ❗ hilangkan garis (opsional)
            }
        }
    }
}

});

</script>

</body>
</html>