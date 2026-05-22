<?php
include "../config/koneksi.php";

function normalisasi($text){
    $text = strtoupper($text);
    $text = preg_replace("/[.,]/", "", $text);
    $text = preg_replace("/\s+/", " ", $text);
    return trim($text);
}

$berkas = $_GET['berkas'] ?? "";
$tabel  = $_GET['tabel'] ?? "arsip_teknik"; // default satu saja

$allowed = ['arsip_teknik','arsip_keuangan','arsip_hsse'];

if(!in_array($tabel, $allowed)){
    die("Tabel tidak valid");
}

$berkas_norm = normalisasi($berkas);

$q = mysqli_query($conn,"SELECT berkas_fisik FROM $tabel");

$jumlah = 0;

while($r = mysqli_fetch_assoc($q)){
    if(normalisasi($r['berkas_fisik']) == $berkas_norm){
        $jumlah++;
    }
}

echo $jumlah + 1;
?>