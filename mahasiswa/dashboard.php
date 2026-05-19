<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

/* DATA */
$data_pendaftaran = mysqli_query($conn,
"SELECT * FROM pendaftaran WHERE user_id='$id'");
$pendaftaran = mysqli_fetch_assoc($data_pendaftaran);

$data_pembayaran = mysqli_query($conn,
"SELECT * FROM pembayaran WHERE user_id='$id'");
$pembayaran = mysqli_fetch_assoc($data_pembayaran);

/* STATUS CHART DATA */
$status_pendaftaran = isset($pendaftaran['status']) ? $pendaftaran['status'] : 'belum';
$status_pembayaran = isset($pembayaran['status']) ? $pembayaran['status'] : 'belum';

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Mahasiswa</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f7f3ef;
    font-family:Segoe UI;
}

/* SIDEBAR (SAMA STYLE ADMIN) */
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
    padding:25px;
}

/* TOP */
.topbar{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* CARD */
.card{
    border:none;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* CHART BOX */
.chart-box{
    height:320px;
}

canvas{
    width:100% !important;
    height:100% !important;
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
<h2>Dashboard Mahasiswa</h2>
<p>Halo, <b><?php echo $nama; ?></b></p>
</div>

<!-- CHART -->
<div class="row g-4">

<!-- CHART PENDAFTARAN -->
<div class="col-md-6">
<div class="card p-4 chart-box">

<h5>📊 Status Pendaftaran</h5>

<canvas id="chartPendaftaran"></canvas>

</div>
</div>

<!-- CHART PEMBAYARAN -->
<div class="col-md-6">
<div class="card p-4 chart-box">

<h5>💰 Status Pembayaran</h5>

<canvas id="chartPembayaran"></canvas>

</div>
</div>

</div>

</div>

<script>

/* =====================
   CHART PENDAFTARAN
===================== */

new Chart(document.getElementById('chartPendaftaran'), {
    type: 'pie',
    data: {
        labels: ['Lulus', 'Ditolak', 'Pending / Belum'],
        datasets: [{
            data: [
                "<?php echo ($status_pendaftaran=='lulus')?1:0; ?>",
                "<?php echo ($status_pendaftaran=='ditolak')?1:0; ?>",
                "<?php echo ($status_pendaftaran=='pending'||$status_pendaftaran=='belum')?1:0; ?>"
            ],
            backgroundColor: ['#28a745','#dc3545','#ffc107']
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false
    }
});


/* =====================
   CHART PEMBAYARAN
===================== */

new Chart(document.getElementById('chartPembayaran'), {
    type: 'doughnut',
    data: {
        labels: ['Lunas', 'Pending / Belum'],
        datasets: [{
            data: [
                "<?php echo ($status_pembayaran=='lunas')?1:0; ?>",
                "<?php echo ($status_pembayaran=='pending'||$status_pembayaran=='belum')?1:0; ?>"
            ],
            backgroundColor: ['#8b5e3c','#e9c46a']
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false
    }
});

</script>

</body>
</html>