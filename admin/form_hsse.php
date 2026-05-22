<?php
session_start();
include "../config/koneksi.php";

if($_SESSION['role'] != 'komersial' && $_SESSION['role'] != 'admin'){
    header("Location: input_arsip.php");
    exit;
}

if($_SESSION['role'] != 'komersial' && $_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit;
}

/* =========================
   JIKA ADMIN
========================= */
if($_SESSION['role'] == 'admin'){

    $ambil = mysqli_query($conn,"
SELECT * FROM daftar_nama
WHERE nama='ADMIN'
AND jenis_arsip='Keuangan & SDM'
AND status='Aktif'
LIMIT 1
");

    $auto = mysqli_fetch_assoc($ambil);

    if($auto){
        $id_daftar = $auto['id'];
    }else{
        echo "Admin Komersial belum terdaftar di daftar_nama!";
        exit;
    }

}else{

    if(!isset($_GET['id'])){
        header("Location: input_arsip.php");
        exit;
    }

    $id_daftar = $_GET['id'];
}
$data = mysqli_query($conn,"SELECT * FROM daftar_nama WHERE id='$id_daftar'");
$d = mysqli_fetch_assoc($data);

if(!isset($_SESSION['last_id']) || $_SESSION['last_id'] != $id_daftar){
    unset($_SESSION['last_input']);
}
$_SESSION['last_id'] = $id_daftar;

if(!$d){
    echo "Data tidak ditemukan!";
    exit;
}
function normalisasi($text){
    $text = strtoupper($text);
    $text = preg_replace("/[.,]/", "", $text);
    $text = preg_replace("/\s+/", " ", $text);
    return trim($text);
}
if(isset($_POST['simpan_data'])){

    $bagian = "KOMERSIAL & KEPATUHAN BISNIS";
    $sub_bagian = $_POST['sub_bagian'];
    $kelompok = $_POST['kelompok'];

    if(empty($sub_bagian) || empty($kelompok)){
        echo "<script>alert('Pilih Sub Bagian & Kelompok!');</script>";
        exit;
    }
    
    $pesan_duplikat = false;
    $pesan_sukses = false;

    foreach($_POST['kode_unit'] as $i => $val){
        $kode_unit = strtoupper($_POST['kode_unit'][$i]);
        $indeks = strtoupper($_POST['indeks'][$i]);
        $berkas_input = trim($_POST['berkas_fisik'][$i]);
        $judul_berkas = strtoupper($_POST['judul_berkas'][$i]);
        $berkas_fisik = strtoupper($berkas_input);
        $berkas_norm = normalisasi($berkas_input);

        // ambil semua data lama

                $jumlah = 0;

        $q = mysqli_query($conn,"SELECT berkas_fisik FROM arsip_hsse");

        while($r = mysqli_fetch_assoc($q)){
            if(normalisasi($r['berkas_fisik']) == $berkas_norm){
                $jumlah++;
            }
        }

        $isi_berkas = $jumlah + 1;
        $jenis = strtoupper($_POST['jenis_naskah_dinas'][$i]);
        $klasifikasi = strtoupper($_POST['klasifikasi'][$i]);
       $nomor = strtoupper(trim($_POST['nomor_naskah_dinas'][$i]));
        $tanggal = strtoupper($_POST['tanggal'][$i]);
        $perihal = strtoupper($_POST['perihal'][$i]);
        $tahun = strtoupper($_POST['tahun'][$i]);
        $tingkat = strtoupper($_POST['tingkat_perkembangan'][$i]);
        $kondisi = strtoupper($_POST['kondisi'][$i]);
        $lokasi = strtoupper($_POST['lokasi_simpan'][$i]);
        $ket = strtoupper($_POST['keterangan'][$i]);
        $status = strtoupper($_POST['status_arsip'][$i]);
        $file_name = $_FILES['file_upload']['name'][$i];
$tmp_name  = $_FILES['file_upload']['tmp_name'][$i];

$folder = "../uploads/";
$nama_file = "";

if($file_name != ""){
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = ['pdf','jpg','jpeg','png'];

    if(in_array($ext, $allowed)){
        $nama_file = time().'_'.$i.'.'.$ext;
        move_uploaded_file($tmp_name, $folder.$nama_file);
    }
}

        if($nomor != ""){

            $cek = mysqli_query($conn,"SELECT id FROM arsip_hsse 
WHERE TRIM(UPPER(nomor_naskah_dinas)) = TRIM(UPPER('$nomor'))");

            if(mysqli_num_rows($cek) > 0){
    $pesan_duplikat = true;
    continue; // 🔥 hentikan input baris ini
} else {

    $sql = "INSERT INTO arsip_hsse (
        id_daftar,
        bagian,
        sub_bagian,
        kelompok,
        kode_unit,
        indeks,
        berkas_fisik,
        judul_berkas,
        isi_berkas_fisik,
        jenis_naskah_dinas,
        klasifikasi,
        nomor_naskah_dinas,
        tanggal,
        perihal,
        tahun,
        tingkat_perkembangan,
        kondisi,
        lokasi_simpan,
        keterangan,
        status_arsip,
        file_upload
    ) VALUES (
        '$id_daftar',
        '$bagian',
        '$sub_bagian',
        '$kelompok',
        '$kode_unit',
        '$indeks',
        '$berkas_fisik',
        '$judul_berkas',
        '$isi_berkas',
        '$jenis',
        '$klasifikasi',
        '$nomor',
        '$tanggal',
        '$perihal',
        '$tahun',
        '$tingkat',
        '$kondisi',
        '$lokasi',
        '$ket',
        '$status',
        '$nama_file'
    )";
$_SESSION['last_input'] = [
'kode_unit'=>$kode_unit,
'indeks'=>$indeks,
'berkas_fisik'=>$berkas_fisik,
'judul_berkas'=>$judul_berkas,
'jenis'=>$jenis,
'klasifikasi'=>$klasifikasi,
'lokasi'=>$lokasi
];
    mysqli_query($conn,$sql) or die(mysqli_error($conn));
    $pesan_sukses = true;
}
        }
    }

    

    if($pesan_duplikat) echo "<script>alert('Data tidak tersimpan (Nomor Naskah Duplikat)');</script>";
    if($pesan_sukses){
    echo "
    <script>
        alert('Data berhasil disimpan');
        window.location='form_hsse.php?id=$id_daftar&last=1';
    </script>
    ";
    exit;
}
}

// ================= REKAP OTOMATIS =================
$rekap = mysqli_query($conn,"SELECT jenis_naskah_dinas, COUNT(*) as jumlah FROM arsip_hsse WHERE id_daftar='$id_daftar' AND status_laporan = 0 GROUP BY jenis_naskah_dinas");
$total = mysqli_query($conn,"SELECT COUNT(*) as total FROM arsip_hsse WHERE id_daftar='$id_daftar' AND status_laporan = 0");
$totalData = mysqli_fetch_assoc($total);
?>

<!DOCTYPE html>
<html>
<head>
<title>Input Arsip Komersial Dan Kepatuhan Bisnis</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f8;
    padding:20px;
    font-size:13px;
}
h5{
    color:#1a237e;
    font-weight:700;
    margin-bottom:25px;
}
.table-container{
    max-height:500px;
    overflow:auto;
    border:1px solid #ddd;
    border-radius:10px;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}
table{
    width:100%;
    border-collapse:collapse;
    table-layout:auto;
}
table th, table td{
    padding:0;
    border:1px solid #cfd8dc;
    text-align:center;
}
table td, table th{
    white-space:nowrap;
}
table th{
    background:#3949ab;
    color:white;
    border:1px solid #283593;
    height:40px;
    font-size:12px;
}

table tbody tr:hover{
    background:#e3f2fd;
}

table input:focus{
    background:#e8f0fe;
}

table tbody tr:nth-child(even){ background:#f9f9f9; }
table tbody tr:hover{ background:#e3f2fd; transition:0.2s; }
table input{
    width:auto;
    min-width:120px;
    height:35px;
    border:none;
    outline:none;
    padding:5px;
    background:white;
    text-transform:uppercase;
    font-size:12px;
}
input:focus{ background:#e3f2fd;}
#jumlahBaris{
    width:80px;
    display:inline-block;
    margin-right:5px;
    padding:4px 6px;
    border-radius:5px;
    border:1px solid #ccc;
}

/* ================= BUTTON ================= */
a.btn, button.btn {
    border-radius: 6px;
    font-size: 13px;
    padding: 7px 14px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    font-weight: 600;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Tombol biru utama */
a.btn-primary, button.btn-primary {
    background-color: #003366;
    color: white;
    border: none;
}
a.btn-primary:hover, button.btn-primary:hover {
    background-color: #1a237e;
    transform: translateY(-1px);
}

/* Tombol hijau simpan */
button.btn-success {
    background-color: #2e7d32;
    color: white;
    border: none;
}
button.btn-success:hover {
    background-color: #1b5e20;
    transform: translateY(-1px);
}

/* Tombol merah logout */
a.btn-danger {
    background-color: #c62828;
    color: white;
    border: none;
}
a.btn-danger:hover {
    background-color: #8e0000;
    transform: translateY(-1px);
}

/* Tombol info / tambah baris */
button.btn-info {
    background-color: #0277bd;
    color: white;
    border: none;
}
button.btn-info:hover {
    background-color: #01579b;
    transform: translateY(-1px);
}
</style>
</head>
<body>

<h5>Input Arsip Komersial Dan Kepatuhan Bisnis - <?= strtoupper($d['nama']); ?></h5>

<div class="mb-3 d-flex gap-2">
<a href="laporan_hsse.php?id=<?= $id_daftar; ?>" class="btn btn-primary btn-sm">
    📄 Laporan
</a>
<a href="dashboard.php" class="btn btn-danger btn-sm">
    🔒 Kembali
</a>
</div>

<!-- FORM ARSIP -->
<form method="POST" enctype="multipart/form-data">

<div class="mb-3 d-flex align-items-center gap-2">

<button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalSimpan">
📤 Simpan Data
</button>

</div>
<div class="card p-3 shadow-sm mb-3">

    <h5>Input Arsip</h5>

    <div class="row">

        <div class="col-md-4">
            <label>Kode Unit</label>
            <input type="text" name="kode_unit[]" class="form-control"
value="<?= $_SESSION['last_input']['kode_unit'] ?? '' ?>" required>
        </div>
        <div class="col-md-4">
           <label>Judul Berkas</label>
<input type="text" name="judul_berkas[]" class="form-control"
value="<?= $_SESSION['last_input']['judul_berkas'] ?? '' ?>" required>
        </div>
    
<div class="col-md-4 mt-2">
    <label>Berkas Fisik</label>
    <input type="text" name="berkas_fisik[]" class="form-control"
value="<?= $_SESSION['last_input']['berkas_fisik'] ?? '' ?>">
</div>
        <div class="col-md-4 mt-2">
    <label>Indeks</label>
    <input type="text" name="indeks[]" class="form-control"
value="<?= $_SESSION['last_input']['indeks'] ?? '' ?>">
</div>    
<div class="col-md-4 mt-2">
    <label>Isi Berkas Fisik</label>
    <input type="text" name="isi_berkas_fisik[]" class="form-control" readonly>
</div>
        <div class="col-md-4">
            <label>Tanggal</label>
            <input type="date" name="tanggal[]" class="form-control" required>
        </div>
<div class="col-md-12 mt-2">
    <label>Perihal</label>
    <input type="text" name="perihal[]" id="perihal" class="form-control">
</div>       
<div class="col-md-4 mt-2">
    <label>Tahun</label>
    <input type="text" name="tahun[]" id="tahun" class="form-control" readonly>
</div>
<div class="col-md-4 mt-2">
   <label>Jenis Naskah</label>
<input list="jenis_list"
name="jenis_naskah_dinas[]"
class="form-control"
value="<?= strtoupper($_SESSION['last_input']['jenis'] ?? '') ?>"
oninput="this.value=this.value.toUpperCase()">
</div>
<div class="col-md-4 mt-2">
    <label>Tingkat Perkembangan</label>
    <select name="tingkat_perkembangan[]" class="form-control">
        <option value="">-- PILIH --</option>
        <option value="ASLI">ASLI</option>
        <option value="COPY">COPY</option>
    </select>
</div>
      <div class="col-md-4 mt-2">
    <label>Klasifikasi</label>
    <input type="text" name="klasifikasi[]" class="form-control"
    value="<?= $_SESSION['last_input']['klasifikasi'] ?? '' ?>">
</div>

<div class="col-md-4 mt-2">
    <label>Nomor Naskah</label>
    <input type="text" name="nomor_naskah_dinas[]" class="form-control">
</div>

        <div class="col-md-4 mt-2">
            <label>Kondisi</label>
            <select name="kondisi[]" class="form-control">
                <option>BAIK</option>
                <option>RUSAK</option>
            </select>
        </div>
        <div class="col-md-4 mt-2">
<label>Lokasi Simpan</label>
<input type="text" name="lokasi_simpan[]" class="form-control"
value="<?= $_SESSION['last_input']['lokasi'] ?? '' ?>">
</div>
    <div class="col-md-4 mt-2">
    <label>Keterangan</label>
    <select name="keterangan[]" class="form-control">
        <option value="">-- PILIH --</option>
        <option value="KERTAS">KERTAS</option>
        <option value="FILE">FILE</option>
    </select>
</div>

        <div class="col-md-4 mt-2">
            <label>Status Arsip</label>
            <select name="status_arsip[]" class="form-control">
                <option>AKTIF</option>
                <option>INAKTIF</option>
                <option>PERMANEN</option>
            </select>
        </div>

        <div class="col-md-12 mt-2">
            <label>Upload File</label>
            <input type="file" name="file_upload[]" class="form-control" accept=".pdf,.jpg,.png">
        </div>

    </div>

</div>
<!-- MODAL PILIH -->
<div class="modal fade" id="modalSimpan">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5>Pilih Sub Bagian & Kelompok</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <!-- SUB BAGIAN -->
        <label>Sub Bagian</label>
        <select name="sub_bagian" id="sub" class="form-control mb-2" onchange="loadKelompok()" required>
           <option value="">-- Pilih Sub Bagian --</option>
            <option value="SUB BAGIAN HUKUM & ASURANSI">SUB BAGIAN HUKUM & ASURANSI</option>
            <option value="SUB BAGIAN MANAJEMEN RESIKO, PENGENDALIAN INTERNAL & MUTU">SUB BAGIAN MANAJEMEN RESIKO, PENGENDALIAN INTERNAL & MUTU</option>
            <option value="SUB BAGIAN KOMERSIAL">SUB BAGIAN KOMERSIAL</option>
            <option value="SUB BAGIAN PROPERTI">SUB BAGIAN PROPERTI</option>


        </select>

        <!-- KELOMPOK -->
        <label>Kelompok</label>
        <select name="kelompok" id="kelompok" class="form-control" required></select>

      </div>


      <div class="modal-footer">
       <button type="submit" name="simpan_data" class="btn btn-success w-100">
💾 Simpan Sekarang
</button>
      </div>

    </div>
  </div>
</div>
</form>


<datalist id="jenis_list">
<?php
$q = mysqli_query($conn,"SELECT DISTINCT jenis_naskah_dinas FROM arsip_hsse");
while($r = mysqli_fetch_assoc($q)){
    echo "<option value='".$r['jenis_naskah_dinas']."'>";
}
?>
</datalist>


<script>
let jenisInput   = document.querySelector('[name="jenis_naskah_dinas[]"]');
let nomorInput   = document.querySelector('[name="nomor_naskah_dinas[]"]');
let judulInput   = document.querySelector('[name="judul_berkas[]"]');
let tanggalInput = document.querySelector('[name="tanggal[]"]');
let perihal      = document.getElementById("perihal");
let tahunInput   = document.getElementById("tahun");

/* kalau user ketik manual */
perihal.addEventListener("input", function(e){
    if(document.activeElement === this){
        this.dataset.manual = "true";
    }
});

/* kalau dikosongkan, auto aktif lagi */
perihal.addEventListener("blur", function(){
    if(this.value.trim()==""){
        delete this.dataset.manual;
        updatePerihal();
    }
});

function updatePerihal(){

    if(tanggalInput.value){
        tahunInput.value = tanggalInput.value.substring(0,4);
    }

    if(perihal.dataset.manual) return;

    let jenis = jenisInput.value.toUpperCase();
    let nomor = nomorInput.value.toUpperCase();
    let judul = judulInput.value.toUpperCase();

    let hasil = "";

    if(jenis) hasil += jenis;
    if(nomor) hasil += " NO. " + nomor;
    if(judul) hasil += " - " + judul;

    hasil += " CABANG PELABUHAN TELUK BAYUR";

    perihal.value = hasil;
}

/* field pemicu */
jenisInput.addEventListener("input", updatePerihal);
nomorInput.addEventListener("input", updatePerihal);
judulInput.addEventListener("input", updatePerihal);
tanggalInput.addEventListener("input", updatePerihal);

window.addEventListener("load", updatePerihal);
</script>
<script>
let berkasInput = document.querySelector('[name="berkas_fisik[]"]');
let isiInput = document.querySelector('[name="isi_berkas_fisik[]"]');

function updateCounter(){
    let berkas = berkasInput.value.trim();
    if(berkas=="") return;

    fetch("get_counter.php?berkas=" + encodeURIComponent(berkas) + "&tabel=arsip_hsse")
    .then(res => res.text())
    .then(data => isiInput.value = data);
}

berkasInput.addEventListener("input", updateCounter);
window.addEventListener("load", updateCounter);
</script>
<script>
function loadKelompok(){

    let sub = document.getElementById("sub").value;
    let kelompok = document.getElementById("kelompok");

    kelompok.innerHTML = "";

    if(sub == "SUB BAGIAN HUKUM & ASURANSI"){
        kelompok.innerHTML = `
            <option value="HUKUM KLAIM & ASURANSI">HUKUM KLAIM & ASURANSI</option>
        `;
    }

    if(sub == "SUB BAGIAN MANAJEMEN RESIKO, PENGENDALIAN INTERNAL & MUTU"){
        kelompok.innerHTML = `
            <option value="MANAJEMEN RESIKO & MUTU">MANAJEMEN RESIKO & MUTU</option>
        `;
    }

    if(sub == "SUB BAGIAN KOMERSIAL"){
        kelompok.innerHTML = `
            <option value="KOMERSIAL">KOMERSIAL</option>
        `;
    }

    if(sub == "SUB BAGIAN PROPERTI"){
        kelompok.innerHTML = `
            <option value="PROPERTI">PROPERTI</option>
        `;
    }
}
    
</script>

<script>
document.querySelectorAll('input[type="text"], textarea').forEach(function(el){

    el.addEventListener("input", function(){
        this.value = this.value.toUpperCase();
    });

});
</script>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</html>