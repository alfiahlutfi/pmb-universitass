<?php

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE pembayaran
SET status='lunas'
WHERE id='$id'");

header("Location: pembayaran.php");

?>