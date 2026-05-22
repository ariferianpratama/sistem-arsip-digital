<?php
session_start();
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$nama = mysqli_real_escape_string($conn,$_POST['nama']);
$password = trim($_POST['password']);

$cek = mysqli_query($conn,"
SELECT * FROM users
WHERE UPPER(nama)=UPPER('$nama')
");

$data = mysqli_fetch_assoc($cek);

if($data){

if(password_verify($password,$data['password'])){

$_SESSION['nama']    = $data['nama'];
$_SESSION['jabatan'] = $data['jabatan'];
$_SESSION['divisi']  = $data['divisi'];
$_SESSION['role']    = $data['role'];

mysqli_query($conn,"
INSERT INTO riwayat_login
(nama_lengkap,jabatan,divisi,waktu_login)
VALUES
(
'".$data['nama']."',
'".$data['jabatan']."',
'".$data['divisi']."',
NOW()
)
");

/* SIMPAN ID LOGIN TERAKHIR */
$_SESSION['login_id'] = mysqli_insert_id($conn);

header("Location: dashboard.php");
exit;

}else{
echo "<script>alert('Password salah!');</script>";
}

}else{
echo "<script>alert('Nama tidak ditemukan!');</script>";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
background:linear-gradient(135deg,#003366,#00509d);
font-family:Segoe UI;
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
}

.card{
border:none;
border-radius:25px;
box-shadow:0 20px 50px rgba(0,0,0,.25);
overflow:hidden;
width:100%;
max-width:500px;
}

.card-header{
background:linear-gradient(135deg,#0d6efd,#002f6c);
color:white;
text-align:center;
padding:25px;
}

.form-control{
height:50px;
border-radius:12px;
padding-left:42px;
}

.input-box{
position:relative;
}

.input-box i.left{
position:absolute;
left:15px;
top:50%;
transform:translateY(-50%);
color:#0d6efd;
}

.input-box i.right{
position:absolute;
right:15px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
color:#0d6efd;
}

.btn-success{
height:50px;
border-radius:12px;
font-weight:600;
}
</style>

</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card">

<div class="card-header">
<h4><i class="fa fa-user"></i> Login User</h4>
<small>Masuk sesuai akun terdaftar</small>
</div>

<div class="card-body p-4">

<form method="POST">

<div class="mb-3 input-box">
<i class="fa fa-user left"></i>

<input type="text"
name="nama"
class="form-control"
placeholder="Nama Lengkap"
style="text-transform:uppercase"
required>

</div>

<div class="mb-4 input-box">

<i class="fa fa-lock left"></i>

<input type="password"
name="password"
id="password"
class="form-control"
placeholder="Password"
required>

<i class="fa fa-eye right" id="mata"></i>

</div>

<button type="submit"
name="simpan"
class="btn btn-success w-100">

<i class="fa fa-sign-in-alt"></i> Login

</button>

</form>

</div>
</div>

</div>
</div>
</div>

<script>
const pass = document.getElementById("password");
const mata = document.getElementById("mata");

mata.onclick = function(){

if(pass.type=="password"){
pass.type="text";
mata.classList.replace("fa-eye","fa-eye-slash");
}else{
pass.type="password";
mata.classList.replace("fa-eye-slash","fa-eye");
}

}
</script>

</body>
</html>