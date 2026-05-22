<?php
// =====================================
// KONFIGURASI KONEKSI DATABASE
// =====================================

$host     = "localhost";
$username = "root";
$password = "";
$database = "arsip_digital";

// =====================================
// MEMBUAT KONEKSI
// =====================================

$conn = mysqli_connect($host, $username, $password, $database);

// =====================================
// CEK KONEKSI
// =====================================

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// =====================================
// SET CHARSET UTF-8
// =====================================

mysqli_set_charset($conn, "utf8");
?>