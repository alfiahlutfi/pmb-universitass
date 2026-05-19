<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

$cek = mysqli_query($conn,
"SELECT * FROM pembayaran WHERE user_id='$id' AND status='lunas'");

$lunas = mysqli_num_rows($cek);
?>

<!DOCTYPE html>
<html>
<head>

<title>Ospek PMB</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>

/* ======================
   BACKGROUND PREMIUM
====================== */
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#f7f3ef,#e7d3c1);
    overflow-x:hidden;
}

/* FLOATING ORNAMENT */
.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(139,94,60,0.15);
    animation:float 8s infinite ease-in-out;
}

.circle:nth-child(1){width:120px;height:120px;top:10%;left:5%;}
.circle:nth-child(2){width:80px;height:80px;bottom:10%;right:10%;}
.circle:nth-child(3){width:60px;height:60px;top:50%;right:20%;}

@keyframes float{
    0%{transform:translateY(0);}
    50%{transform:translateY(-20px);}
    100%{transform:translateY(0);}
}

/* ======================
   SIDEBAR (KONSISTEN)
====================== */
.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    padding-top:20px;
    background:linear-gradient(180deg,#8b5e3c,#a47148);
}

.sidebar h3{
    color:white;
    text-align:center;
    margin-bottom:20px;
}

.sidebar a{
    display:block;
    color:white;
    padding:12px 15px;
    margin:5px 10px;
    text-decoration:none;
    border-radius:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    transform:translateX(5px);
}

/* ======================
   CONTENT
====================== */
.content{
    margin-left:250px;
    padding:40px;
    position:relative;
    z-index:2;
}

/* GLASS CARD */
.glass-card{
    background:rgba(255,255,255,0.8);
    backdrop-filter:blur(10px);
    border-radius:20px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

/* TEXT */
.title{
    font-weight:700;
    color:#6b4226;
}

.sub{
    color:#8b5e3c;
}

/* ======================
   BUTTON COKLAT PREMIUM
====================== */
.btn-brown{
    background:linear-gradient(135deg,#8b5e3c,#a47148);
    color:white;
    padding:12px;
    border:none;
    border-radius:12px;
    width:100%;
    font-weight:600;
    transition:0.3s;
    text-decoration:none;
    display:block;
    text-align:center;
}

.btn-brown:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
    color:white;
}

</style>

</head>

<body>

<!-- FLOATING -->
<div class="circle"></div>
<div class="circle"></div>
<div class="circle"></div>

<!-- SIDEBAR -->
<div class="sidebar">

<h3>🎓 PMB</h3>

<a href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
<a href="daftar.php"><i class="bi bi-pencil-square"></i> Pendaftaran</a>
<a href="upload.php"><i class="bi bi-upload"></i> Upload Berkas</a>
<a href="hasil.php"><i class="bi bi-award"></i> Hasil Seleksi</a>
<a href="pembayaran.php"><i class="bi bi-cash-stack"></i> Pembayaran</a>
<a href="ospek.php"><i class="bi bi-people"></i> Ospek</a>
<a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>

<!-- CONTENT -->
<div class="content">

<div class="glass-card">

<h3 class="title">Informasi Ospek</h3>
<p class="sub">Selamat datang, <?php echo $nama; ?></p>

<?php if($lunas > 0){ ?>

<div class="alert alert-success text-center">
    <h4>🎉 ANDA RESMI MAHASISWA BARU</h4>
    <hr>
    <p><b>Tanggal Ospek:</b> 10 Agustus 2026</p>
    <p><b>Lokasi:</b> Aula Kampus</p>
    <p><b>Dresscode:</b> Putih Hitam</p>
</div>

<div class="alert alert-info text-center">
    Jangan lupa hadir tepat waktu dan membawa perlengkapan yang diminta.
</div>

<?php } else { ?>

<div class="alert alert-danger text-center">
    ❌ Kamu belum menyelesaikan pembayaran.
</div>

<div class="alert alert-warning text-center">
    Silakan lakukan pembayaran terlebih dahulu untuk mendapatkan akses ospek.
</div>

<?php } ?>

<!-- BUTTON COKLAT (FIX) -->
<a href="dashboard.php" class="btn-brown mt-3">
← Kembali ke Dashboard
</a>

</div>

</div>

</body>
</html>