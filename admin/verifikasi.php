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
   SEARCH
========================= */
$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

/* =========================
   QUERY DATA
========================= */
$data = mysqli_query($conn,
"SELECT pendaftaran.*, users.nama
FROM pendaftaran
JOIN users
ON pendaftaran.user_id = users.id

WHERE
users.nama LIKE '%$search%'
OR pendaftaran.nik LIKE '%$search%'
OR pendaftaran.asal_sekolah LIKE '%$search%'
OR pendaftaran.jurusan LIKE '%$search%'

ORDER BY pendaftaran.id DESC");

/* =========================
   STATISTIK
========================= */
$total = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pendaftaran"));

$total_lulus = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pendaftaran
WHERE status='lulus'"));

$total_pending = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pendaftaran
WHERE status='pending'"));

$total_ditolak = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM pendaftaran
WHERE status='ditolak'"));

?>

<!DOCTYPE html>
<html>
<head>

<title>Verifikasi Mahasiswa</title>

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
    overflow-x:hidden;
}

/* =========================
   SIDEBAR
========================= */

.sidebar{

    width:260px;
    height:100vh;

    position:fixed;
    top:0;
    left:0;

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
    margin-bottom:35px;
    font-weight:700;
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

    padding:22px 25px;

    border-radius:20px;

    margin-bottom:25px;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.05);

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
   CARD STATISTIK
========================= */

.stat-card{

    border:none;

    border-radius:18px;

    padding:20px;

    color:white;

    position:relative;

    overflow:hidden;

    transition:0.3s;

    animation:fadeUp 0.7s ease;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.stat-card i{

    position:absolute;

    right:15px;
    bottom:10px;

    font-size:45px;

    opacity:0.2;
}

.bg-total{
    background:linear-gradient(135deg,#8b5e3c,#b08968);
}

.bg-lulus{
    background:linear-gradient(135deg,#198754,#20c997);
}

.bg-pending{
    background:linear-gradient(135deg,#ffc107,#f4a261);
}

.bg-tolak{
    background:linear-gradient(135deg,#dc3545,#ff6b6b);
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

    animation:fadeUp 0.8s ease;
}

.table thead{

    background:#8b5e3c;
    color:white;
}

.table{

    vertical-align:middle;
}

.table tbody tr:hover{
    background:#f8f1eb;
}

/* =========================
   SEARCH BOX
========================= */

.search-box{

    background:#f7f3ef;

    border:none;

    border-radius:12px;

    padding:12px 15px;
}

.btn-search{

    background:#8b5e3c;
    color:white;

    border:none;

    border-radius:12px;

    padding:12px 20px;
}

.btn-search:hover{

    background:#6b4226;
    color:white;
}

/* =========================
   BUTTON
========================= */

.btn-detail{

    background:#6c757d;
    color:white;
    border:none;
}

.btn-detail:hover{
    background:#495057;
    color:white;
}

/* =========================
   BADGE
========================= */

.badge{
    padding:10px 14px;
    border-radius:10px;
    font-weight:500;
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

<h2>🔍 Verifikasi Mahasiswa</h2>

<p>
Kelola data calon mahasiswa baru
</p>

</div>

<!-- STATISTIK -->
<div class="row g-4 mb-4">

<div class="col-md-3">

<div class="stat-card bg-total">

<h6>Total Pendaftar</h6>

<h2>
<?php echo $total; ?>
</h2>

<i class="bi bi-people-fill"></i>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-lulus">

<h6>Lulus</h6>

<h2>
<?php echo $total_lulus; ?>
</h2>

<i class="bi bi-award-fill"></i>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-pending">

<h6>Pending</h6>

<h2>
<?php echo $total_pending; ?>
</h2>

<i class="bi bi-hourglass-split"></i>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-tolak">

<h6>Ditolak</h6>

<h2>
<?php echo $total_ditolak; ?>
</h2>

<i class="bi bi-x-circle-fill"></i>

</div>

</div>

</div>

<!-- TABLE -->
<div class="table-card">

<!-- SEARCH -->
<form method="GET" class="row mb-4">

<div class="col-md-10 mb-2">

<input
type="text"
name="search"
class="form-control search-box"
placeholder="Cari nama, NIK, sekolah, jurusan..."
value="<?php echo $search; ?>">

</div>

<div class="col-md-2 mb-2">

<button type="submit"
class="btn btn-search w-100">

<i class="bi bi-search"></i>
Cari

</button>

</div>

</form>

<?php if(mysqli_num_rows($data) == 0){ ?>

<div class="alert alert-warning text-center">

Belum ada data pendaftaran.

</div>

<?php } else { ?>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>No</th>
<th>Nama</th>
<th>NIK</th>
<th>Asal Sekolah</th>
<th>Jurusan</th>
<th>Status</th>
<th width="280">Aksi</th>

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
<b><?php echo $d['nama']; ?></b>
</td>

<td>
<?php echo $d['nik']; ?>
</td>

<td>
<?php echo $d['asal_sekolah']; ?>
</td>

<td>
<?php echo $d['jurusan']; ?>
</td>

<td>

<?php if($d['status'] == 'lulus'){ ?>

<span class="badge bg-success">
LULUS
</span>

<?php } elseif($d['status'] == 'ditolak'){ ?>

<span class="badge bg-danger">
DITOLAK
</span>

<?php } else { ?>

<span class="badge bg-warning text-dark">
PENDING
</span>

<?php } ?>

</td>

<td>

<div class="d-flex gap-2 flex-wrap">

<?php if($d['status'] == 'pending'){ ?>

<a href="terima.php?id=<?php echo $d['id']; ?>"
class="btn btn-success btn-sm">

✔ Lulus

</a>

<a href="tolak.php?id=<?php echo $d['id']; ?>"
class="btn btn-danger btn-sm">

✖ Tolak

</a>

<?php } else { ?>

<button class="btn btn-secondary btn-sm" disabled>
Sudah Diproses
</button>

<?php } ?>

<a href="detail.php?id=<?php echo $d['id']; ?>"
class="btn btn-detail btn-sm">

<i class="bi bi-eye-fill"></i>
Detail

</a>

</div>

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