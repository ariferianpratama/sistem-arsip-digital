<?php
session_start();
include "config/koneksi.php";

if(isset($_SESSION['login_id'])){

$id = $_SESSION['login_id'];

mysqli_query($conn,"
UPDATE riwayat_login
SET waktu_logout = NOW()
WHERE id='$id'
");

}

session_destroy();
header("Location: login.php");
exit;
?>