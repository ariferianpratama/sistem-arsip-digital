<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['role']) || 
   ($_SESSION['role'] != "komersial" && $_SESSION['role'] != "admin")){
    header("Location: ../login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: input_arsip.php");
    exit;
}

$id_daftar = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM daftar_nama WHERE id='$id_daftar'");
$d = mysqli_fetch_assoc($data);
$posisi = $d['posisi'];

if(!$d){
    echo "Data tidak ditemukan!";
    exit;
}

// ================= SIMPAN LAPORAN =================
if(isset($_POST['simpan_laporan'])){
    $nama     = strtoupper($_POST['nama_laporan']);
    $tanggal  = $_POST['tanggal_laporan'];

$rekap_detail = mysqli_query($conn,"
SELECT 
    jenis_naskah_dinas,
    MAX(status_arsip) as status_arsip,
    COUNT(*) as jumlah,
    MIN(tahun) as tahun_arsip
FROM arsip_hsse
WHERE id_daftar='$id_daftar'
AND status_laporan = 0
GROUP BY jenis_naskah_dinas
");

    $total_query = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM arsip_hsse
WHERE id_daftar='$id_daftar'
");

    $total_data = mysqli_fetch_assoc($total_query);
    $total = $total_data['total'];

    while($row = mysqli_fetch_assoc($rekap_detail)){

    $status_arsip = $row['status_arsip'];
    $tahun_arsip  = $row['tahun_arsip'];

    mysqli_query($conn,"INSERT INTO laporan_hsse SET
        id_daftar='$id_daftar',
        nama_petugas='$nama',
        tanggal_laporan='$tanggal',
        jenis_arsip='$status_arsip',
        tahun_arsip='$tahun_arsip',
        jenis_naskah='".$row['jenis_naskah_dinas']."',
        jumlah='".$row['jumlah']."',
        total='$total',
        posisi='$posisi'
    ");
}

    mysqli_query($conn,"
UPDATE arsip_hsse 
SET status_laporan = 1
WHERE id_daftar='$id_daftar'
AND status_laporan = 0
");

    echo "<script>alert('Laporan Komersial Dan Kepatuhan Bisnis berhasil disimpan');
    window.location='laporan_hsse.php?id=$id_daftar';
    </script>";
    exit;
}

// ================= REKAP =================
$rekap = mysqli_query($conn,"
SELECT 
    jenis_naskah_dinas,
    MAX(status_arsip) as status_arsip,
    COUNT(*) as jumlah
FROM arsip_hsse
WHERE id_daftar='$id_daftar'
AND status_laporan = 0
GROUP BY jenis_naskah_dinas
");

$total = mysqli_query($conn,"
SELECT COUNT(*) as total 
FROM arsip_hsse 
WHERE id_daftar='$id_daftar'
AND status_laporan = 0
");

$totalData = mysqli_fetch_assoc($total);
?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan Arsip Komersial Dan Kepatuhan Bisnis</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{ font-family:'Segoe UI',sans-serif; background:#f4f6f8; padding:20px; font-size:13px; }
h5{ color:#1a237e; font-weight:700; margin-bottom:25px; }
h6{ color:#1a237e; font-weight:600; margin-top:25px; margin-bottom:15px; }
.table-container{ max-height:400px; overflow:auto; border:1px solid #ddd; border-radius:10px; background:white; box-shadow:0 5px 15px rgba(0,0,0,0.08);}
table{ width:100%; border-collapse:collapse; }
table th, table td{ padding:8px 10px; text-align:center; }
table th{ background:#3949ab; color:white; position:sticky; top:0; }
table tbody tr:nth-child(even){ background:#f9f9f9; }
table tbody tr:hover{ background:#e3f2fd; }
</style>

</head>
<body>

<h5>Laporan Arsip Komersial Dan Kepatuhan Bisnis - <?= strtoupper($d['nama']); ?></h5>

<a href="input_arsip.php" class="btn btn-danger btn-sm mb-3">Back</a>

<form method="POST">

<h6>Rekap Laporan</h6>

<div class="table-container">
<table class="table table-bordered table-sm">

<tr>
<th>Jenis Naskah</th>
<th>Jumlah</th>
<th>Status Arsip</th>
</tr>

<?php while($r = mysqli_fetch_assoc($rekap)){ ?>
<tr>
<td><?= strtoupper($r['jenis_naskah_dinas']); ?></td>
<td><?= $r['jumlah']; ?></td>
<td>
    <?php if($r['status_arsip'] == 'AKTIF'){ ?>
        <span class="badge bg-success">AKTIF</span>
    <?php } elseif($r['status_arsip'] == 'INAKTIF'){ ?>
        <span class="badge bg-danger">INAKTIF</span>
    <?php } else { ?>
        <span class="badge bg-secondary"><?= $r['status_arsip']; ?></span>
    <?php } ?>
</td>
</tr>
<?php } ?>

<tr style="font-weight:bold; background:#f1f1f1;">
<td align="right">TOTAL</td>
<td><?= $totalData['total']; ?></td>
</tr>

<tr>
<td>Nama</td>
<td>
<input type="text" 
name="nama_laporan" 
class="form-control form-control-sm"
value="<?= strtoupper($d['nama']); ?>"
readonly>
</td>
</tr>

<tr>
<td>Tanggal</td>
<td>
<input type="date" name="tanggal_laporan" class="form-control form-control-sm" required>
</td>
</tr>

</table>
</div>

<button type="submit" name="simpan_laporan" class="btn btn-warning btn-sm mt-2">
Simpan Laporan
</button>

</form>

</body>
</html>