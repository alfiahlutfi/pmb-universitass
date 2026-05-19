<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

$query = mysqli_query($conn,
"SELECT * FROM pendaftaran WHERE user_id='$id'");

$d = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>

<title>Hasil Seleksi PMB</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>

/* BACKGROUND ANIMASI */
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#f7f3ef,#e7d3c1);
    overflow-x:hidden;
}

/* FLOATING SHAPES */
.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(139,94,60,0.15);
    animation:float 8s infinite ease-in-out;
}

.circle:nth-child(1){
    width:120px;height:120px;
    top:10%;left:5%;
}

.circle:nth-child(2){
    width:80px;height:80px;
    bottom:10%;right:10%;
}

.circle:nth-child(3){
    width:60px;height:60px;
    top:50%;right:20%;
}

@keyframes float{
    0%{transform:translateY(0px);}
    50%{transform:translateY(-20px);}
    100%{transform:translateY(0px);}
}

/* SIDEBAR */
.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    padding-top:20px;
    background:linear-gradient(180deg,#8b5e3c,#a47148);
    z-index:10;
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
    text-decoration:none;
    margin:5px 10px;
    border-radius:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    transform:translateX(5px);
}

/* CONTENT */
.content{
    margin-left:250px;
    padding:40px;
    position:relative;
    z-index:2;
}

/* GLASS CARD */
.glass-card{
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(10px);
    border-radius:20px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
    animation:fadeUp 0.8s ease;
    max-width:600px;
    margin:auto;
}

/* TITLE */
.title{
    font-weight:700;
    color:#6b4226;
    text-align:center;
}

.subtitle{
    color:#8b5e3c;
    text-align:center;
}

/* BUTTON */
.btn-brown{
    background:linear-gradient(135deg,#8b5e3c,#a47148);
    color:white;
    padding:12px;
    border:none;
    border-radius:12px;
    width:100%;
    transition:0.3s;
    font-weight:600;
}

.btn-brown:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

/* ANIMATION */
@keyframes fadeUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

/* STATUS BOX */
.status-box{
    padding:15px;
    border-radius:12px;
    text-align:center;
    font-weight:600;
}

</style>

</head>

<body>

<!-- floating background -->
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

<h2 class="title">Hasil Seleksi PMB</h2>
<p class="subtitle">Nama: <b><?= $nama; ?></b></p>

<?php if(!$d){ ?>

    <div class="alert alert-secondary text-center mt-3">
        Kamu belum mengisi formulir pendaftaran.
    </div>

<?php } else { ?>

    <?php if($d['status'] == 'lulus'){ ?>

        <div class="status-box bg-success text-white mt-3">
            🎉 SELAMAT! ANDA DINYATAKAN LULUS
        </div>

    <?php } elseif($d['status'] == 'ditolak'){ ?>

        <div class="status-box bg-danger text-white mt-3">
            ❌ MAAF, ANDA TIDAK LULUS
        </div>

    <?php } else { ?>

        <div class="status-box bg-warning text-dark mt-3">
            ⏳ MENUNGGU VERIFIKASI ADMIN
        </div>

    <?php } ?>

<?php } ?>

<a href="dashboard.php" class="btn btn-brown mt-4">
    ← Kembali ke Dashboard
</a>

</div>

</div>

</body>
</html>