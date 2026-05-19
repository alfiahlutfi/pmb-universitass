<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['upload'])) {

    $folder = "../uploads/";

    $foto = time() . "_foto_" . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $foto);

    $ijazah = time() . "_ijazah_" . $_FILES['ijazah']['name'];
    move_uploaded_file($_FILES['ijazah']['tmp_name'], $folder . $ijazah);

    $rapor = time() . "_rapor_" . $_FILES['rapor']['name'];
    move_uploaded_file($_FILES['rapor']['tmp_name'], $folder . $rapor);

    mysqli_query($conn,
        "INSERT INTO berkas (user_id, foto, ijazah, rapor)
        VALUES ('$user_id', '$foto', '$ijazah', '$rapor')"
    );

    echo "<script>
        alert('Upload berhasil!');
        window.location='upload.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Upload Berkas PMB</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>

/* GLOBAL */
body{
    margin:0;
    font-family:Segoe UI;
    background:#f7f3ef;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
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
    padding:30px;
}

/* TOP BAR */
.topbar{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* CARD */
.upload-card{
    background:white;
    border-radius:18px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    animation:fadeUp 0.6s ease;
}

/* INPUT */
label{
    font-weight:600;
    font-size:13px;
    color:#6b4226;
}

input{
    border-radius:10px !important;
    padding:10px !important;
}

/* BUTTON */
.btn-brown{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#8b5e3c,#a47148);
    color:white;
    font-weight:600;
    transition:0.3s;
}

.btn-brown:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

/* ANIMATION */
@keyframes fadeUp{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.subtitle{
    color:#8b5e3c;
    font-size:14px;
}

</style>

</head>

<body>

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

<!-- TOP -->
<div class="topbar">
<h3>Upload Berkas Mahasiswa</h3>
<p class="subtitle">Upload foto, ijazah, dan rapor dengan benar</p>
</div>

<!-- FORM -->
<div class="upload-card">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Foto (KTP / Selfie)</label>
<input type="file" name="foto" class="form-control" required>
</div>

<div class="mb-3">
<label>Ijazah</label>
<input type="file" name="ijazah" class="form-control" required>
</div>

<div class="mb-3">
<label>Rapor</label>
<input type="file" name="rapor" class="form-control" required>
</div>

<button type="submit" name="upload" class="btn-brown">
<i class="bi bi-cloud-upload"></i> Upload Berkas
</button>

</form>

</div>

</div>

</body>
</html>