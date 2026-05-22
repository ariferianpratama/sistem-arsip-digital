<?php
session_start();
include "../config/koneksi.php";

/* ================= LOGOUT ================= */

if(isset($_GET['logout'])){
header("Location: ../admin/arsip_keuangan.php");
exit;
}

/* ================= HAPUS DATA ================= */

if(isset($_GET['hapus'])){
$id = intval($_GET['hapus']);
mysqli_query($conn,"DELETE FROM arsip_keuangan WHERE id='$id'");
header("Location: kelompok_kerja_anggaran_dan_akuntansi.php");
exit;
}

/* ================= UPDATE DATA ================= */

if(isset($_POST['update'])){

$id=$_POST['id'];
$file_sql = "";

if($_FILES['file_arsip']['name'] != ''){
    
    $nama_file = time().'_'.$_FILES['file_arsip']['name'];
    $tmp = $_FILES['file_arsip']['tmp_name'];

    move_uploaded_file($tmp,"../uploads/".$nama_file);

    $file_sql = ", file_arsip='$nama_file'";
}

mysqli_query($conn,"UPDATE arsip_keuangan SET

kode_unit='".strtoupper($_POST['kode_unit'])."',
indeks='".strtoupper($_POST['indeks'])."',
berkas_fisik='".strtoupper($_POST['berkas_fisik'])."',
judul_berkas='".strtoupper($_POST['judul_berkas'])."',
isi_berkas_fisik='".strtoupper($_POST['isi_berkas_fisik'])."',
jenis_naskah_dinas='".strtoupper($_POST['jenis_naskah_dinas'])."',
klasifikasi='".strtoupper($_POST['klasifikasi'])."',
nomor_naskah_dinas='".strtoupper($_POST['nomor_naskah_dinas'])."',
tanggal='".strtoupper($_POST['tanggal'])."',
perihal='".strtoupper($_POST['perihal'])."',
tahun='".strtoupper($_POST['tahun'])."',
tingkat_perkembangan='".strtoupper($_POST['tingkat_perkembangan'])."',
kondisi='".strtoupper($_POST['kondisi'])."',
keterangan='".strtoupper($_POST['keterangan'])."',
status_arsip='".strtoupper($_POST['status_arsip'])."'
$file_sql
WHERE id='$id'
");

header("Location: kelompok_kerja_anggaran_dan_akuntansi.php");
exit;
}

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
SELECT * FROM arsip_keuangan
WHERE sub_bagian='SUB BAGIAN KEUANGAN PERBENDAHARAAN'
AND kelompok='KELOMPOK KERJA ANGGARAN & AKUNTANSI'
$where
ORDER BY CAST(tahun AS UNSIGNED) DESC, id DESC
");

$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Arsip Sub Bagian Teknik - Kelompok Kerja Anggaran & Akuntansi</title>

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
<img src="../assets/lo.png" class="logo">
</div>
<h5 class="mb-0 text-white">
ARSIP DIGITAL - PT PELINDO (PERSERO) TELUK BAYUR REGIONAL II <br>
BAGIAN KEUANGAN & OPERASI - KELOMPOK KERJA ANGGARAN & AKUNTANSI 
</h5>

</div>

<div>

<a href="?logout=true" class="btn btn-danger btn-sm">
Kembali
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

<a href="kelompok_kerja_anggaran_dan_akuntansi.php" class="btn btn-secondary">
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
<th>Aksi</th>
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
        <a href="../uploads/<?= $file ?>" target="_blank" class="btn btn-sm btn-primary">👁</a>
        <a href="../uploads/<?= $file ?>" download class="btn btn-sm btn-success">⬇</a>
    </div>

</div>

<?php } else { ?>
    <span class="text-muted">-</span>
<?php } ?>
</td>

<!-- 🔥 AKSI -->
<td class="text-center">
<div class="d-flex gap-1 justify-content-center">

<button
class="btn btn-warning btn-sm"
onclick="editData(
'<?= $row['id']; ?>',
'<?= $row['kode_unit']; ?>',
'<?= $row['indeks']; ?>',
'<?= $row['berkas_fisik']; ?>',
'<?= $row['judul_berkas']; ?>',
'<?= $row['isi_berkas_fisik']; ?>',
'<?= $row['jenis_naskah_dinas']; ?>',
'<?= $row['klasifikasi']; ?>',
'<?= $row['nomor_naskah_dinas']; ?>',
'<?= $row['tanggal']; ?>',
'<?= $row['perihal']; ?>',
'<?= $row['tahun']; ?>',
'<?= $row['tingkat_perkembangan']; ?>',
'<?= $row['kondisi']; ?>',
'<?= $row['lokasi_simpan']; ?>',
'<?= $row['keterangan']; ?>',
'<?= $row['status_arsip']; ?>'
)">
✏
</button>

<a
href="?hapus=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data ini?')">
🗑
</a>

</div>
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

<form method="POST" enctype="multipart/form-data">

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

<label>Tingkat Perkembangan</label>
<select name="tingkat_perkembangan" id="e_tingkat_perkembangan" class="form-control mb-2">
    <option value="ASLI">ASLI</option>
    <option value="COPY">COPY</option>
</select>

<label>Kondisi</label>
<select name="kondisi" id="e_kondisi" class="form-control mb-2">
    <option value="BAIK">BAIK</option>
    <option value="RUSAK">RUSAK</option>
</select>

<label>Lokasi Simpan</label>
<input type="text" name="lokasi_simpan" id="e_lokasi_simpan" class="form-control mb-2">

<label>Keterangan</label>
<select name="keterangan" id="e_keterangan" class="form-control mb-2">
    <option value="KERTAS">KERTAS</option>
    <option value="FILE">FILE</option>
</select>

<label>Status Arsip</label>
<select name="status_arsip" id="e_status_arsip" class="form-control mb-2">
    <option value="AKTIF">AKTIF</option>
    <option value="INAKTIF">INAKTIF</option>
    <option value="PERMANEN">PERMANEN</option>
</select>

<label>Upload File Baru</label>
<input type="file" name="file_arsip" class="form-control mb-2">

</div>

<div class="modal-footer">

<button type="submit" name="update" class="btn btn-success">
💾 Update
</button>

<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
❌ Batal
</button>

</div>

</form>

</div>
</div>
</div>

<!-- DATALIST -->
<datalist id="jenis_list">
<?php
$q = mysqli_query($conn,"SELECT DISTINCT jenis_naskah_dinas FROM arsip_hsse");
while($j=mysqli_fetch_assoc($q)){
echo "<option value='".$j['jenis_naskah_dinas']."'>";
}
?>
</datalist>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function editData(
id,kode,indeks,berkas,judul,isi,jenis,klasifikasi,nomor,tanggal,
perihal,tahun,tingkat,kondisi,lokasi,keterangan,status
){

document.getElementById("e_id").value = id;
document.getElementById("e_kode_unit").value = kode;
document.getElementById("e_indeks").value = indeks;
document.getElementById("e_berkas_fisik").value = berkas;
document.getElementById("e_judul_berkas").value = judul;
document.getElementById("e_isi_berkas_fisik").value = isi;
document.getElementById("e_jenis_naskah_dinas").value = jenis;
document.getElementById("e_klasifikasi").value = klasifikasi;
document.getElementById("e_nomor_naskah_dinas").value = nomor;
document.getElementById("e_tanggal").value = tanggal;
document.getElementById("e_perihal").value = perihal;
document.getElementById("e_tahun").value = tahun;
document.getElementById("e_tingkat_perkembangan").value = tingkat;
document.getElementById("e_kondisi").value = kondisi;
document.getElementById("e_lokasi_simpan").value = lokasi;
document.getElementById("e_keterangan").value = keterangan;
document.getElementById("e_status_arsip").value = status;

new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

</body>
</html>