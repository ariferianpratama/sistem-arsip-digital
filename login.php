<?php
session_start();
include "config/koneksi.php";
include "config/setting.php";

/* =========================
   LOGIN SEBAGAI USER (GUEST)
========================= */
if(isset($_GET['guest'])){
    $_SESSION['role'] = 'user';
    $_SESSION['username'] = 'Guest User';

    header("Location: user/isi_profil.php");
    exit;
}

/* =========================
   LOGIN NORMAL
========================= */
if(isset($_POST['login'])){

    if(empty($_POST['username']) || empty($_POST['password'])){
        $error = "Username dan Password wajib diisi!";
    } else {

        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = md5($_POST['password']);

        $query = mysqli_query($conn,"SELECT * FROM login WHERE username='$username' AND password='$password'");

        if(mysqli_num_rows($query) > 0){
            $data = mysqli_fetch_assoc($query);

            $_SESSION['id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            $role = strtolower($data['role']);

                            if($role == 'admin'){
                    header("Location: admin/dashboard.php"); // admin tetap
                }
                elseif($role == 'teknik' || $role == 'keuangan' || $role == 'komersial'){
                    header("Location: penginput/input_arsip.php"); // semua penginput ke sini
                }
                else{
                    header("Location: user/isi_profil.php");
                }
                 exit;

        } else {
            $error = "Username atau Password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Sistem Arsip Pelabuhan</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    height:100vh;
    font-family:'Segoe UI',sans-serif;
    background:url("https://pelindomultiterminal.co.id/storage/images/portfolio/Uk1vFbqQhaX5rfFtdiuGrX9gnpUk1FduPMCfXL9T.jpg") no-repeat center center fixed;
    background-size:cover;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
}

body::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.35);
}

.login-card{
position:relative;
width:360px;
background:rgba(255,255,255,0.97);
border-radius:20px;
padding:22px 25px;
box-shadow:0 25px 60px rgba(0,0,0,0.5);
z-index:2;
}

.logo{
    text-align:center;
    margin-bottom:15px;
}

.logo img{
    width:200px;
}

.title{
    text-align:center;
    margin-bottom:25px;
}

.title h5{
    font-weight:700;
    color:#002244;
}

.form-control{
    height:48px;
    border-radius:12px;
}

.btn-login{
    background:linear-gradient(135deg,#003366,#00509d);
    border:none;
    height:48px;
    border-radius:12px;
    font-weight:600;
    color:white;
}

.btn-login:hover{
    transform:translateY(-2px);
}

/* BUTTON GUEST */
.btn-guest{
    border-radius:12px;
    height:45px;
    font-weight:500;
}

.footer{
    text-align:center;
    font-size:13px;
    margin-top:25px;
    color:#777;
}
</style>
</head>

<body>



<div class="login-card">

    <div class="logo">
        <img src="<?php echo $logo; ?>">
    </div>

    <div class="title">
        <h5>SISTEM ARSIP DIGITAL</h5>
        <small>Internal Port Management System</small>
        <hr>
    </div>

    <?php if(isset($error)){ ?>
        <div class="alert alert-danger text-center">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <label>Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa fa-user"></i></span>
                <input type="text" name="username" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa fa-lock"></i></span>
                <input type="password" name="password" id="password" class="form-control" required>

                  <!-- ICON MATA -->
    <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
        <i class="fa fa-eye" id="iconEye"></i>
    </span>
            </div>
        </div>

        <button type="submit" name="login" class="btn btn-login w-100">
            Login Sistem
        </button>

    </form>

    <!-- 🔥 LOGIN TANPA AKUN -->
    <a href="?guest=true" class="btn btn-outline-secondary btn-guest w-100 mt-3">
        <i class="fa fa-user"></i> Masuk sebagai User
    </a>

    <div class="footer">
        © 2026 Sistem Arsip Pelabuhan <br>
        Authorized Personnel Only
    </div>

</div>
<script>
function togglePassword(){
    var pass = document.getElementById("password");
    var icon = document.getElementById("iconEye");

    if(pass.type === "password"){
        pass.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        pass.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>
</body>
</html>