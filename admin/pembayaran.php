<?php
session_start();
include '../config/koneksi.php';

/* =========================
   CEK ADMIN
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
   AMBIL DATA PEMBAYARAN
========================= */
$data = mysqli_query($conn,"
SELECT pembayaran.*, users.nama
FROM pembayaran
JOIN users
ON pembayaran.user_id = users.id
ORDER BY pembayaran.id DESC
");

$nama_admin = $_SESSION['nama'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Pembayaran Admin</title>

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

/* ACTIVE MENU */
.sidebar .active{

    background:rgba(255,255,255,0.22);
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
   TABLE CARD
========================= */

.table-card{

    background:white;

    border-radius:20px;

    padding:25px;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.05);

    animation:fadeUp 0.7s ease;
}

/* =========================
   TABLE
========================= */

.table{

    vertical-align:middle;
}

.table thead{

    background:#8b5e3c;
    color:white;
}

.table thead th{

    border:none;
    padding:15px;
}

.table tbody tr{

    transition:0.3s;
}

.table tbody tr:hover{

    background:#f8f1eb;
}

.table tbody td{

    padding:15px;
}

/* =========================
   BUTTON
========================= */

.btn-brown{

    background:#8b5e3c;
    color:white;
    border:none;
}

.btn-brown:hover{

    background:#6b4226;
    color:white;
}

.btn-success{

    border-radius:10px;
}

.btn-primary{

    border-radius:10px;
}

.badge{

    padding:8px 12px;
    border-radius:10px;
    font-size:13px;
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

<a href="pembayaran.php" class="active">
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
<h2>💳 Data Pembayaran</h2>
<p>Kelola pembayaran mahasiswa baru</p>
</div>

<div>
<span class="badge bg-dark p-2">
<i class="bi bi-person-circle"></i>
<?php echo $nama_admin; ?>
</span>
</div>

</div>

<!-- TABLE -->
<div class="table-card">

<?php if(mysqli_num_rows($data) == 0){ ?>

<div class="alert alert-warning text-center">

Belum ada data pembayaran.

</div>

<?php } else { ?>

<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th>No</th>
<th>Nama Mahasiswa</th>
<th>Bukti Pembayaran</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no = 1;

while($d = mysqli_fetch_assoc($data)){
?>

<tr>

<td>
<?php echo $no++; ?>
</td>

<td>

<div class="fw-semibold">
<?php echo $d['nama']; ?>
</div>

</td>

<td>

<a href="../uploads/<?php echo $d['bukti_bayar']; ?>"
target="_blank"
class="btn btn-primary btn-sm">

<i class="bi bi-eye-fill"></i>
Lihat Bukti

</a>

</td>

<td>

<?php if($d['status'] == 'lunas'){ ?>

<span class="badge bg-success">

<i class="bi bi-check-circle-fill"></i>
LUNAS

</span>

<?php } else { ?>

<span class="badge bg-warning text-dark">

<i class="bi bi-clock-fill"></i>
PENDING

</span>

<?php } ?>

</td>

<td>

<?php if($d['status'] == 'pending'){ ?>

<a href="konfirmasi.php?id=<?php echo $d['id']; ?>"
class="btn btn-success btn-sm">

<i class="bi bi-check2-circle"></i>
Konfirmasi

</a>

<?php } else { ?>

<span class="text-success fw-semibold">

<i class="bi bi-check-circle-fill"></i>
Sudah Dikonfirmasi

</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<?php } ?>

</div>

</div>

</body>
</html>