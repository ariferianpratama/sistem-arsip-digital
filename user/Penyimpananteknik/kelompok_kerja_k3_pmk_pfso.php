<?php
session_start();
include "../../config/koneksi.php";

/* ================= SEARCH ================= */

$where="";
$search="";

if(isset($_GET['search']) && $_GET['search']!=""){

    $search=$_GET['search'];

    $where=" AND (
        nomor_naskah_dinas LIKE '%$search%'
        OR jenis_naskah_dinas LIKE '%$search%'
        OR perihal LIKE '%$search%'
    )";
}

$data = mysqli_query($conn,"
SELECT * FROM arsip_teknik
WHERE sub_bagian='HSSE'
AND kelompok='K3'
$where
ORDER BY CAST(tahun AS UNSIGNED) DESC, id DESC
");

$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Arsip Sub Bagian HSSE - Kelompok Kerja k3,pmk dan pfso</title>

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

.table-container{
max-height:520px;
overflow:auto;
}

th{
position:sticky;
top:0;
background:#0d6efd;
color:white;
font-size:13px;
}

.table td{
font-size:13px;
}

.btn-group .btn{
font-size:12px;
}

input{
text-transform:uppercase;
}

.logo{
height:40px;
margin-right:10px;
}

.header-title{
display:flex;
align-items:center;
gap:10px;
}

.header-title{
display:flex;
align-items:center;
gap:12px;
}

/* Kotak Logo */

.logo-box{

background:white;
padding:6px 10px;
border-radius:8px;

box-shadow:0 4px 10px rgba(0,0,0,0.15);

/* motif garis */
background-image: repeating-linear-gradient(
45deg,
#ffffff,
#ffffff 10px,
#f2f2f2 10px,
#f2f2f2 20px
);

}

.logo{
height:50px;
object-fit:contain;
}
tr.group-tahun {
    background: #0d6efd;
    color: white;
    font-weight: bold;
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="card">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

<div class="header-title">
<div class="logo-box">
<img src="../../assets/lo.png" class="logo">
</div>
<h5 class="mb-0 text-white">
ARSIP DIGITAL - PT PELINDO (PERSERO) TELUK BAYUR REGIONAL II <br>
BAGIAN HSSE - KELOMPOK KERJA K3,PMK dan PFSO
</h5>

</div>

<div>

<a href="../dashboard.php" class="btn btn-danger btn-sm">
← Kembali
</a>

</div>

</div>

<div class="card-body">

<form method="GET" class="mb-3">

<div class="input-group">

<input type="text"
name="search"
class="form-control"
placeholder="Cari nomor / jenis / perihal"
value="<?= $search ?>">

<button class="btn btn-primary">
Search
</button>

<a href="kelompok_kerja_k3_pmk_pfso.php" class="btn btn-secondary">
Reset
</a>

</div>

</form>

<p><b>Total Data :</b> <?= $total ?></p>

<div class="table-container">

<table class="table table-bordered table-hover table-sm">

<tr>
<th>No</th>
<th>Kode Unit</th>
<th>Indeks</th>
<th>Berkas Fisik</th>
<th>Judul Berkas</th>
<th>Isi Berkas</th>
<th>Jenis Naskah</th>
<th>Klasifikasi</th>
<th>Nomor Naskah</th>
<th>Tanggal</th>
<th>Perihal</th>
<th>Tahun</th>
<th>Tingkat</th>
<th>Kondisi</th>
<th>Lokasi</th>
<th>Keterangan</th>
<th>status arsip</th>
<th>File Arsip</th>
</tr>


<?php $no=1; $tahun_sekarang = ""; while($row=mysqli_fetch_assoc($data)){

    // cek kalau tahun berubah
    if($tahun_sekarang != $row['tahun']){
        
        $tahun_sekarang = $row['tahun'];
        
        echo "
        <tr style='background:#222; color:white; font-weight:bold;'>
            <td colspan='20'>
                📁 TAHUN $tahun_sekarang
            </td>
        </tr>
        ";
    }
     ?>

<tr>

<td><?= $no++; ?></td>
<td><?= $row['kode_unit']; ?></td>
<td><?= $row['indeks']; ?></td>
<td><?= $row['berkas_fisik']; ?></td>
<td><?= $row['judul_berkas']; ?></td>
<td><?= $row['isi_berkas_fisik']; ?></td>
<td><?= $row['jenis_naskah_dinas']; ?></td>
<td><?= $row['klasifikasi']; ?></td>
<td><?= $row['nomor_naskah_dinas']; ?></td>
<td><?= $row['tanggal']; ?></td>
<td><?= $row['perihal']; ?></td>
<td><?= $row['tahun']; ?></td>
<td><?= $row['tingkat_perkembangan']; ?></td>
<td><?= $row['kondisi']; ?></td>
<td><?= $row['lokasi_simpan']; ?></td>
<td><?= $row['keterangan']; ?></td>
<td><?= $row['status_arsip']; ?></td>

<!-- 🔥 FILE ARSIP -->
<td>
<?php if($row['file_upload']){ 

    $file = $row['file_upload'];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    // Tentukan icon
    if(in_array($ext, ['jpg','jpeg','png'])){
        $icon = "🖼️";
    } elseif($ext == 'pdf'){
        $icon = "📄";
    } else {
        $icon = "📁";
    }
?>

<div class="d-flex align-items-center gap-2">

    <!-- 🔥 ICON FILE -->
    <span style="font-size:20px;"><?= $icon ?></span>

    <!-- 🔥 TOMBOL -->
    <div class="d-flex gap-1">
        <a href="../../uploads/<?= $file ?>" target="_blank" class="btn btn-sm btn-primary">👁</a>
        <a href="../../uploads/<?= $file ?>" download class="btn btn-sm btn-success">⬇</a>
    </div>

</div>

<?php } else { ?>
    <span class="text-muted">-</span>
<?php } ?>
</td>


</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</div>

<!-- MODAL EDIT -->

<div class="modal fade" id="editModal">

<div class="modal-dialog modal-lg">

<div class="modal-content">

<form method="POST">

<div class="modal-header bg-primary text-white">
<h5>Edit Data Arsip</h5>
</div>

<div class="modal-body">

<input type="hidden" name="id" id="e_id">

<!-- KODE UNIT -->
<label>Kode Unit</label>
<input type="text" name="kode_unit" id="e_kode_unit" class="form-control mb-2">

<label>Indeks</label>
<input type="text" name="indeks" id="e_indeks" class="form-control mb-2">

<label>Berkas Fisik</label>
<input type="text" name="berkas_fisik" id="e_berkas_fisik" class="form-control mb-2">

<label>Judul Berkas</label>
<input type="text" name="judul_berkas" id="e_judul_berkas" class="form-control mb-2">

<label>Isi Berkas Fisik</label>
<input type="text" name="isi_berkas_fisik" id="e_isi_berkas_fisik" class="form-control mb-2">

<!-- 🔥 JENIS NASKAH (DATALIST) -->
<label>Jenis Naskah</label>
<input list="jenis_list" name="jenis_naskah_dinas" id="e_jenis_naskah_dinas" class="form-control mb-2">

<!-- 🔥 KLASIFIKASI -->
<label>Klasifikasi</label>
<input type="text" name="klasifikasi" id="e_klasifikasi" class="form-control mb-2">

<label>Nomor Naskah</label>
<input type="text" name="nomor_naskah_dinas" id="e_nomor_naskah_dinas" class="form-control mb-2">

<label>Tanggal</label>
<input type="date" name="tanggal" id="e_tanggal" class="form-control mb-2">

<label>Perihal</label>
<input type="text" name="perihal" id="e_perihal" class="form-control mb-2">

<label>Tahun</label>
<input type="text" name="tahun" id="e_tahun" class="form-control mb-2">

<!-- 🔥 TINGKAT -->
<label>Tingkat Perkembangan</label>
<select name="tingkat_perkembangan" id="e_tingkat_perkembangan" class="form-control mb-2">
    <option value="ASLI">ASLI</option>
    <option value="COPY">COPY</option>
</select>

<!-- 🔥 KONDISI -->
<