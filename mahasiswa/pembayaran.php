<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['upload'])) {

    $bukti = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];

    $folder = "../uploads/";
    $new_name = time() . "_bayar_" . $bukti;

    move_uploaded_file($tmp, $folder . $new_name);

    $cek = mysqli_query($conn, "SELECT * FROM pembayaran WHERE user_id='$user_id'");
    $exist = mysqli_fetch_assoc($cek);

    if ($exist) {
        mysqli_query($conn,
        "UPDATE pembayaran 
        SET bukti_bayar='$new_name', status='pending'
        WHERE user_id='$user_id'");
    } else {
        mysqli_query($conn,
        "INSERT INTO pembayaran (user_id, bukti_bayar, status)
        VALUES ('$user_id', '$new_name', 'pending')");
    }

    echo "<script>
        alert('Pembayaran berhasil dikirim');
        window.location='pembayaran.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Pembayaran PMB</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>

/* BACKGROUND */
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#f7f3ef,#e7d3c1);
    overflow-x:hidden;
}

/* FLOATING */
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

@keyframes float{
    0%{transform:translateY(0);}
    50%{transform:translateY(-20px);}
    100%{transform:translateY(0);}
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
    margin:5px 10px;
    border-radius:10px;
    text-decoration:none;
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
}

/* GLASS CARD */
.glass-card{
    max-width:550px;
    margin:auto;
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(10px);
    border-radius:20px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
    animation:fadeUp 0.7s ease;
}

/* TITLE */
.title{
    text-align:center;
    font-weight:700;
    color:#6b4226;
}

.subtitle{
    text-align:center;
    color:#8b5e3c;
    font-size:13px;
}

/* BUTTON */
.btn-brown{
    background:linear-gradient(135deg,#8b5e3c,#a47148);
    color:white;
    border:none;
    width:100%;
    padding:12px;
    border-radius:12px;
    transition:0.3s;
    font-weight:600;
}

.btn-brown:hover{
    transform:translateY(-3px);
}

/* ANIMATION */
@keyframes fadeUp{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

</style>

</head>

<body>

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

<h2 class="title">Pembayaran PMB</h2>
<p class="subtitle">Upload bukti pembayaran dengan benar</p>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3 mt-3">
<label>Bukti Pembayaran</label>
<input type="file" name="bukti" class="form-control" required>
</div>

<button type="submit" name="upload" class="btn btn-brown">
<i class="bi bi-upload"></i> Upload Bukti
</button>

</form>

<a href="dashboard.php" class="btn btn-secondary w-100 mt-3">
← Kembali ke Dashboard
</a>

</div>

</div>

</body>
</html>