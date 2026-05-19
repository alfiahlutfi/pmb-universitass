<?php
session_start();
include '../config/koneksi.php';

/* =========================
   CEK ADMIN
========================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   CEK ID
========================= */
if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan";
    exit;
}

$id = $_GET['id'];

/* =========================
   DATA PENDAFTARAN
========================= */
$data = mysqli_query($conn,
"SELECT pendaftaran.*, users.nama, users.email
FROM pendaftaran
JOIN users ON pendaftaran.user_id = users.id
WHERE pendaftaran.id='$id'");

$d = mysqli_fetch_assoc($data);

/* =========================
   DATA BERKAS
========================= */
$user_id = $d['user_id'];

$berkas = mysqli_query($conn,
"SELECT * FROM berkas WHERE user_id='$user_id'");

$b = mysqli_fetch_assoc($berkas);
?>

<!DOCTYPE html>
<html>
<head>

<title>Detail Mahasiswa</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:15px;
}

.img-preview{
    width:100%;
    border-radius:10px;
    margin-bottom:10px;
}
</style>

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">📄 Detail Mahasiswa</h2>

<div class="card shadow p-4">

<!-- DATA DIRI -->
<h4>Data Pendaftar</h4>
<hr>

<p><b>Nama:</b> <?php echo $d['nama']; ?></p>
<p><b>Email:</b> <?php echo $d['email']; ?></p>
<p><b>NIK:</b> <?php echo $d['nik']; ?></p>
<p><b>Asal Sekolah:</b> <?php echo $d['asal_sekolah']; ?></p>
<p><b>Jurusan:</b> <?php echo $d['jurusan']; ?></p>
<p><b>Status:</b> <?php echo $d['status']; ?></p>

<hr>

<!-- BERKAS -->
<h4>Berkas Upload</h4>

<?php if($b){ ?>

    <div class="row">

        <div class="col-md-4">
            <p><b>Foto</b></p>
            <img src="../uploads/<?php echo $b['foto']; ?>" class="img-preview">
        </div>

        <div class="col-md-4">
            <p><b>Ijazah</b></p>
            <a href="../uploads/<?php echo $b['ijazah']; ?>" target="_blank" class="btn btn-primary btn-sm">
                Lihat Ijazah
            </a>
        </div>

        <div class="col-md-4">
            <p><b>Rapor</b></p>
            <a href="../uploads/<?php echo $b['rapor']; ?>" target="_blank" class="btn btn-success btn-sm">
                Lihat Rapor
            </a>
        </div>

    </div>

<?php } else { ?>

    <div class="alert alert-warning">
        Mahasiswa belum upload berkas.
    </div>

<?php } ?>

<!-- BUTTON -->
<a href="verifikasi.php" class="btn btn-secondary mt-4">
← Kembali
</a>

</div>

</div>

</body>
</html>