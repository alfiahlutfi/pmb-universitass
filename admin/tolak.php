<?php

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE pendaftaran
SET status='ditolak'
WHERE id='$id'");

header("Location: verifikasi.php");

?>