<?php
session_start();
include "../config/koneksi.php";

/* ==================================================
   CEK LOGIN ADMIN
================================================== */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$pesan = "";
$cari  = $_GET['cari'] ?? "";

/* ==================================================
   TAMBAH USER BARU
================================================== */
if (isset($_POST['simpan'])) {

    $nama     = strtoupper(trim($_POST['nama']));
    $password = trim($_POST['password']);
    $jabatan  = strtoupper(trim($_POST['jabatan']));
    $divisi   = strtoupper(trim($_POST['divisi']));

    if ($nama == "" || $password == "" || $jabatan == "" || $divisi == "") {
        $pesan = "Semua data wajib diisi!";
    } else {

        if ($divisi == "TEKNIK & OPERASI") {
            $role = "teknik";
        } elseif ($divisi == "KEUANGAN & SDM") {
            $role = "keuangan";
        } elseif ($divisi == "KOMERSIAL & KEPATUHAN BISNIS") {
            $role = "komersial";
        } else {
            $role = "user";
        }

        $cek = mysqli_query($conn,"SELECT * FROM users WHERE nama='$nama'");

        if(mysqli_num_rows($cek) > 0){
            $pesan = "Nama user sudah terdaftar!";
        }else{

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $simpan = mysqli_query($conn,"
            INSERT INTO users(nama,password,jabatan,divisi,role)
            VALUES('$nama','$hash','$jabatan','$divisi','$role')
            ");

            if($simpan){
                echo "<script>
                alert('User berhasil didaftarkan!');
                window.location='daftar_user.php';
                </script>";
                exit;
            }else{
                $pesan = "Data gagal disimpan!";
            }
        }
    }
}

/* ==================================================
   HAPUS USER
================================================== */
if(isset($_GET['hapus_user'])){
    $id = $_GET['hapus_user'];
    mysqli_query($conn,"DELETE FROM users WHERE id='$id'");
    header("Location: daftar_user.php");
    exit;
}

/* ==================================================
   HAPUS SATU RIWAYAT LOGIN
================================================== */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn,"DELETE FROM riwayat_login WHERE id='$id'");
    header("Location: daftar_user.php");
    exit;
}

/* ==================================================
   HAPUS SEMUA RIWAYAT LOGIN
================================================== */
if(isset($_POST['hapus_semua'])){
    mysqli_query($conn,"DELETE FROM riwayat_login");

    echo "<script>
    alert('Semua riwayat login berhasil dihapus!');
    window.location='daftar_user.php';
    </script>";
    exit;
}

/* ==================================================
   SEARCH RIWAYAT LOGIN
================================================== */
$where = "";

if($cari != ""){
    $where = "WHERE
    nama_lengkap LIKE '%$cari%' OR
    jabatan LIKE '%$cari%' OR
    divisi LIKE '%$cari%'";
}

/* ==================================================
   DATA USER & LOGIN
================================================== */
$user = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");

$data = mysqli_query($conn,"
SELECT * FROM riwayat_login
$where
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar User Premium</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
background:linear-gradient(135deg,#003366,#00509d);
font-family:'Segoe UI';
padding:35px 10px;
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
border-radius:12px;
height:45px;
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

.password-box{
position:relative;
}

.password-box input{
padding-right:45px;
}

.password-box i{
position:absolute;
right:15px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
color:#0d6efd;
}

.scroll-box{
max-height:260px;
overflow-y:auto;
border:1px solid #dee2e6;
border-radius:12px;
}

.scroll-box::-webkit-scrollbar{
width:8px;
}

.scroll-box::-webkit-scrollbar-thumb{
background:#0d6efd;
border-radius:10px;
}
</style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-lg-12">

<div class="card">

<!-- HEADER -->
<div class="card-header d-flex justify-content-between align-items-center">

<div>
<h4><i class="fa fa-users"></i> Daftar User</h4>
<small>Pendaftaran + Data User + Riwayat Login</small>
</div>

<div>
<a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
<a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>

<!-- BODY -->
<div class="card-body p-4">

<?php if($pesan!=""){ ?>
<div class="alert alert-warning"><?= $pesan ?></div>
<?php } ?>

<!-- FORM DAFTAR -->
<h5 class="mb-3">Pendaftaran User</h5>

<form method="POST" id="formDaftar">

<div class="row g-3 mb-4">

<div class="col-md-3">
<input type="text" name="nama" class="form-control" placeholder="Nama User" required>
</div>

<div class="col-md-3">
<div class="password-box">
<input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
<i class="fa fa-eye" id="togglePassword"></i>
</div>
</div>

<div class="col-md-3">
<input type="text" name="jabatan" class="form-control" placeholder="Jabatan" required>
</div>

<div class="col-md-3">
<select name="divisi" class="form-select" required>
<option value="">Pilih Divisi</option>
<option value="TEKNIK & OPERASI">TEKNIK & OPERASI</option>
<option value="KEUANGAN & SDM">KEUANGAN & SDM</option>
<option value="KOMERSIAL & KEPATUHAN BISNIS">KOMERSIAL & KEPATUHAN BISNIS</option>
</select>
</div>

<div class="col-md-12">
<button type="submit" name="simpan" class="btn btn-success w-100">
<i class="fa fa-save"></i> Daftar User
</button>
</div>

</div>
</form>

<hr>

<!-- USER TERDAFTAR -->
<h5 class="mb-3">User Yang Sudah Terdaftar</h5>

<div class="scroll-box mb-5">
<table class="table table-bordered table-hover mb-0">

<tr>
<th>No</th>
<th>Nama</th>
<th>Jabatan</th>
<th>Divisi</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($u=mysqli_fetch_assoc($user)){
?>
<tr>
<td><?= $no++; ?></td>
<td><?= $u['nama']; ?></td>
<td><?= $u['jabatan']; ?></td>
<td><?= $u['divisi']; ?></td>
<td><?= strtoupper($u['role']); ?></td>
<td>
<a href="?hapus_user=<?= $u['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus user ini?')">
<i class="fa fa-trash"></i>
</a>
</td>
</tr>
<?php } ?>

</table>
</div>

<!-- SEARCH -->
<h5 class="mb-3">Riwayat Login User</h5>

<form method="GET" class="row g-2 mb-3">

<div class="col-md-6">
<input type="text" name="cari" class="form-control"
placeholder="Cari nama / jabatan / divisi"
value="<?= $cari ?>">
</div>

<div class="col-md-2">
<button class="btn btn-primary w-100">
<i class="fa fa-search"></i> Cari
</button>
</div>

<div class="col-md-2">
<a href="daftar_user.php" class="btn btn-secondary w-100">
Reset
</a>
</div>

</form>

<form method="POST" class="mb-3">
<div class="row">
<div class="col-md-2 offset-md-10">
<button type="submit" name="hapus_semua"
class="btn btn-danger w-100"
onclick="return confirm('Hapus semua riwayat login?')">
Hapus Semua
</button>
</div>
</div>
</form>

<!-- RIWAYAT LOGIN -->
<div class="scroll-box">
<table class="table table-bordered table-hover mb-0">

<tr>
<th>No</th>
<th>Nama</th>
<th>Jabatan</th>
<th>Divisi</th>
<th>Tanggal</th>
<th>Jam Masuk</th>
<th>Jam Keluar</th>
<th>Aksi</th>
</tr>

<?php
$no=1;

while($d=mysqli_fetch_assoc($data)){


$tgl = date('d-m-Y', strtotime($d['waktu_login']));
$jamMasuk = date('H:i:s', strtotime($d['waktu_login']));
$jamKeluar = empty($d['waktu_logout']) ? "-" : date('H:i:s', strtotime($d['waktu_logout']));
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['nama_lengkap']; ?></td>
<td><?= $d['jabatan']; ?></td>
<td><?= $d['divisi']; ?></td>
<td><?= $tgl; ?></td>
<td><?= $jamMasuk; ?></td>
<td><?= $jamKeluar; ?></td>
<td>
<a href="?hapus=<?= $d['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data ini?')">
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
document.addEventListener("DOMContentLoaded", function(){

/* ENTER PINDAH KOLOM */
const inputs = document.querySelectorAll("#formDaftar input, #formDaftar select");

inputs.forEach((el,index)=>{
el.addEventListener("keydown", function(e){
if(e.key==="Enter"){
e.preventDefault();
let next = inputs[index+1];
if(next){ next.focus(); }
}
});
});

/* SHOW PASSWORD */
const pass = document.getElementById("password");
const eye  = document.getElementById("togglePassword");

eye.onclick = function(){
if(pass.type=="password"){
pass.type="text";
eye.classList.replace("fa-eye","fa-eye-slash");
}else{
pass.type="password";
eye.classList.replace("fa-eye-slash","fa-eye");
}
}

});
</script>

</body>
</html>