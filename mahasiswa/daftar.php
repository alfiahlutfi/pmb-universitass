<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$cek = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE user_id='$user_id'");
$sudah = mysqli_fetch_assoc($cek);

if(isset($_POST['submit'])){

    $nik = $_POST['nik'];
    $alamat = $_POST['alamat'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn,
    "INSERT INTO pendaftaran
    (user_id, nik, alamat, asal_sekolah, jurusan, status)
    VALUES
    ('$user_id','$nik','$alamat','$asal_sekolah','$jurusan','pending')");

    echo "<script>
        alert('Pendaftaran berhasil dikirim');
        window.location='dashboard.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Form Pendaftaran PMB</title>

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
}

/* INPUT */
.form-control, .form-select{
    border-radius:12px;
    padding:12px;
    transition:0.3s;
}

.form-control:focus, .form-select:focus{
    box-shadow:0 0 0 4px rgba(139,94,60,0.2);
    border-color:#8b5e3c;
}

/* BUTTON PREMIUM */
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

.title{
    font-weight:700;
    color:#6b4226;
}

.subtitle{
    color:#8b5e3c;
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

<h2 class="title">Form Pendaftaran</h2>
<p class="subtitle">Isi data dengan benar untuk proses seleksi</p>

<?php if($sudah){ ?>
<div class="alert alert-warning">
    Kamu sudah mengisi formulir pendaftaran.
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>NIK</label>
<input type="text" name="nik" class="form-control" required>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control" required></textarea>
</div>

<div class="mb-3">
<label>Asal Sekolah</label>
<input type="text" name="asal_sekolah" class="form-control" required>
</div>

<div class="mb-3">
<label>Jurusan</label>
<select name="jurusan" class="form-select" required>
    <option>Informatika</option>
    <option>Sistem Informasi</option>
    <option>Teknik Elektro</option>
</select>
</div>

<button type="submit" name="submit" class="btn btn-brown">
<i class="bi bi-send"></i> Kirim Pendaftaran
</button>

</form>

</div>

</div>

</body>
</html>