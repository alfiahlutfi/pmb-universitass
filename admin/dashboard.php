<?php
session_start();
include '../config/koneksi.php';

/* =========================
   CEK LOGIN ADMIN
========================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   STATISTIK
========================= */
$total_pendaftar = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pendaftaran"));

$total_lulus = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pendaftaran
WHERE status='lulus'"));

$total_tolak = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pendaftaran
WHERE status='ditolak'"));

$total_pending = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pendaftaran
WHERE status='pending'"));

$total_pembayaran_lunas = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pembayaran
WHERE status='lunas'"));

$total_pembayaran_pending = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pembayaran
WHERE status='pending'"));

$nama_admin = $_SESSION['nama'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
rel="stylesheet">

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    font-family:'Poppins', sans-serif;
}

body{
    background:#f7f3ef;
    margin:0;
    overflow-x:hidden;
}

/* =========================
   SIDEBAR
========================= */

.sidebar{

    width:260px;
    height:100vh;

    position:fixed;
    left:0;
    top:0;

    background:
    linear-gradient(
    180deg,
    #8b5e3c,
    #a47148
    );

    padding:25px 15px;

    box-shadow:
    5px 0 25px rgba(0,0,0,0.08);

    z-index:1000;
}

.sidebar h3{

    color:white;
    text-align:center;
    font-weight:700;
    margin-bottom:35px;
}

.sidebar a{

    display:block;

    color:white;
    text-decoration:none;

    padding:14px 18px;

    border-radius:14px;

    margin-bottom:10px;

    transition:0.3s;
}

.sidebar a:hover{

    background:rgba(255,255,255,0.18);

    transform:translateX(5px);
}

.sidebar a i{
    margin-right:10px;
}

/* =========================
   CONTENT
========================= */

.content{
    margin-left:260px;
    padding:30px;
}

/* =========================
   TOPBAR
========================= */

.topbar{

    background:white;

    padding:20px 25px;

    border-radius:20px;

    margin-bottom:25px;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.05);

    display:flex;
    justify-content:space-between;
    align-items:center;

    animation:fadeIn 0.7s ease;
}

.topbar h2{
    color:#6b4226;
    font-weight:700;
}

.topbar p{
    margin:0;
    color:#8b5e3c;
}

/* =========================
   CARD
========================= */

.stat-card{

    border:none;

    border-radius:20px;

    padding:25px;

    color:white;

    overflow:hidden;

    position:relative;

    transition:0.3s;

    animation:fadeUp 0.7s ease;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.stat-card i{

    position:absolute;

    right:20px;
    bottom:15px;

    font-size:50px;

    opacity:0.2;
}

.bg-brown{
    background:linear-gradient(135deg,#8b5e3c,#b08968);
}

.bg-green{
    background:linear-gradient(135deg,#198754,#20c997);
}

.bg-red{
    background:linear-gradient(135deg,#dc3545,#ff6b6b);
}

.bg-warning2{
    background:linear-gradient(135deg,#d4a373,#e9c46a);
}

.bg-blue{
    background:linear-gradient(135deg,#6c757d,#adb5bd);
}

.stat-card h6{
    font-size:15px;
}

.stat-card h2{
    font-size:34px;
    font-weight:700;
}

/* =========================
   CHART CARD
========================= */

.chart-card{

    background:white;

    border:none;

    border-radius:20px;

    padding:25px;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.05);

    height:420px;

    animation:fadeUp 0.8s ease;
}

.chart-card h5{

    color:#6b4226;
    margin-bottom:20px;
    font-weight:600;
}

.chart-container{
    position:relative;
    height:320px;
}

/* =========================
   ANIMATION
========================= */

@keyframes fadeUp{

    from{
        opacity:0;
        transform:translateY(25px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes fadeIn{

    from{
        opacity:0;
    }

    to{
        opacity:1;
    }
}

/* =========================
   MOBILE
========================= */

@media(max-width:991px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    .content{
        margin-left:0;
    }

    .topbar{
        flex-direction:column;
        text-align:center;
        gap:10px;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<h3>🎓 ADMIN PMB</h3>

<a href="dashboard.php">
<i class="bi bi-house-door-fill"></i>
Dashboard
</a>

<a href="verifikasi.php">
<i class="bi bi-person-check-fill"></i>
Verifikasi
</a>

<a href="pembayaran.php">
<i class="bi bi-cash-stack"></i>
Pembayaran
</a>

<a href="../auth/logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<!-- CONTENT -->
<div class="content">

<!-- TOPBAR -->
<div class="topbar">

<div>
<h2>Dashboard Admin</h2>
<p>Selamat datang, <?php echo $nama_admin; ?></p>
</div>

<div>
<span class="badge bg-dark p-2">
<i class="bi bi-calendar-event"></i>
PMB Universitas
</span>
</div>

</div>

<!-- STATISTIK -->
<div class="row g-4">

<div class="col-md-6 col-lg-3">

<div class="stat-card bg-brown">

<h6>Total Pendaftar</h6>

<h2>
<?php echo $total_pendaftar; ?>
</h2>

<i class="bi bi-people-fill"></i>

</div>

</div>

<div class="col-md-6 col-lg-3">

<div class="stat-card bg-green">

<h6>Mahasiswa Lulus</h6>

<h2>
<?php echo $total_lulus; ?>
</h2>

<i class="bi bi-award-fill"></i>

</div>

</div>

<div class="col-md-6 col-lg-3">

<div class="stat-card bg-red">

<h6>Ditolak</h6>

<h2>
<?php echo $total_tolak; ?>
</h2>

<i class="bi bi-x-circle-fill"></i>

</div>

</div>

<div class="col-md-6 col-lg-3">

<div class="stat-card bg-warning2">

<h6>Pembayaran Lunas</h6>

<h2>
<?php echo $total_pembayaran_lunas; ?>
</h2>

<i class="bi bi-cash-coin"></i>

</div>

</div>

</div>

<!-- CHART -->
<div class="row mt-4 g-4">

<div class="col-lg-6">

<div class="chart-card">

<h5>
📈 Statistik Pendaftaran
</h5>

<div class="chart-container">
<canvas id="chartPendaftaran"></canvas>
</div>

</div>

</div>

<div class="col-lg-6">

<div class="chart-card">

<h5>
💳 Statistik Pembayaran
</h5>

<div class="chart-container">
<canvas id="chartPembayaran"></canvas>
</div>

</div>

</div>

</div>

</div>

<!-- CHART JS -->
<script>

/* =========================
   CHART PENDAFTARAN
========================= */

const ctx1 =
document.getElementById('chartPendaftaran');

new Chart(ctx1, {

    type:'bar',

    data:{

        labels:[
            'Total',
            'Lulus',
            'Ditolak',
            'Pending'
        ],

        datasets:[{

            label:'Pendaftaran',

            data:[
                <?php echo $total_pendaftar; ?>,
                <?php echo $total_lulus; ?>,
                <?php echo $total_tolak; ?>,
                <?php echo $total_pending; ?>
            ],

            backgroundColor:[
                '#8b5e3c',
                '#198754',
                '#dc3545',
                '#ffc107'
            ],

            borderRadius:10
        }]
    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        plugins:{
            legend:{
                display:false
            }
        }
    }
});

/* =========================
   CHART PEMBAYARAN
========================= */

const ctx2 =
document.getElementById('chartPembayaran');

new Chart(ctx2, {

    type:'doughnut',

    data:{

        labels:[
            'Lunas',
            'Pending'
        ],

        datasets:[{

            data:[
                <?php echo $total_pembayaran_lunas; ?>,
                <?php echo $total_pembayaran_pending; ?>
            ],

            backgroundColor:[
                '#a47148',
                '#e9c46a'
            ],

            borderWidth:0
        }]
    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        cutout:'70%',

        plugins:{

            legend:{
                position:'bottom'
            }
        }
    }
});

</script>

</body>
</html>