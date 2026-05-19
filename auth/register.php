<?php

include '../config/koneksi.php';

if(isset($_POST['register'])){

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    // Cek email sudah ada atau belum
    $cek = mysqli_query($conn,
    "SELECT * FROM users
    WHERE email='$email'");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
        alert('Email sudah digunakan!');
        window.location='register.php';
        </script>
        ";

    } else {

        mysqli_query($conn,
        "INSERT INTO users
        (nama,email,password,role)
        VALUES
        ('$nama','$email','$password','mahasiswa')");

        echo "
        <script>
        alert('Register berhasil!');
        window.location='login.php';
        </script>
        ";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Register PMB</title>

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

    margin:0;
    padding:0;

    min-height:100vh;

    background:
    linear-gradient(
    135deg,
    #8b5e3c,
    #b08968,
    #ddb892
    );

    display:flex;
    justify-content:center;
    align-items:center;

    overflow:hidden;
}

/* =========================
   BACKGROUND ANIMATION
========================= */

.bg-circle{

    position:absolute;

    border-radius:50%;

    background:rgba(255,255,255,0.12);

    animation:float 6s infinite ease-in-out;
}

.circle1{
    width:300px;
    height:300px;
    top:-80px;
    left:-80px;
}

.circle2{
    width:250px;
    height:250px;
    bottom:-80px;
    right:-80px;
    animation-delay:2s;
}

@keyframes float{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(20px);
    }

    100%{
        transform:translateY(0px);
    }
}

/* =========================
   CARD
========================= */

.register-card{

    width:100%;
    max-width:450px;

    background:rgba(255,255,255,0.18);

    backdrop-filter:blur(12px);

    border-radius:25px;

    padding:40px;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.2);

    color:white;

    position:relative;

    z-index:10;

    animation:fadeIn 1s ease;
}

@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(20px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* =========================
   TITLE
========================= */

.logo{

    font-size:60px;
    text-align:center;
    margin-bottom:10px;
}

.register-card h2{

    text-align:center;

    font-weight:700;

    margin-bottom:10px;
}

.register-card p{

    text-align:center;

    color:#f5ebe0;

    margin-bottom:30px;
}

/* =========================
   INPUT
========================= */

.form-control{

    height:50px;

    border:none;

    border-radius:14px;

    padding-left:15px;

    background:rgba(255,255,255,0.9);
}

.form-control:focus{

    box-shadow:none;

    border:2px solid #b08968;
}

/* =========================
   PASSWORD TOGGLE
========================= */

.password-box{
    position:relative;
}

.password-box i{

    position:absolute;

    right:15px;
    top:15px;

    cursor:pointer;

    color:#6b4226;
}

/* =========================
   BUTTON
========================= */

.btn-register{

    background:#6b4226;

    color:white;

    border:none;

    height:50px;

    border-radius:14px;

    font-weight:600;

    transition:0.3s;
}

.btn-register:hover{

    background:#4e3420;

    transform:translateY(-2px);

    color:white;
}

/* =========================
   LINK
========================= */

.login-link{

    text-align:center;

    margin-top:20px;
}

.login-link a{

    color:white;

    font-weight:600;

    text-decoration:none;
}

.login-link a:hover{

    text-decoration:underline;
}

</style>

</head>

<body>

<!-- ANIMATION -->
<div class="bg-circle circle1"></div>
<div class="bg-circle circle2"></div>

<!-- CARD -->
<div class="register-card">

<div class="logo">
🎓
</div>

<h2>Register PMB</h2>

<p>
Buat akun mahasiswa baru
</p>

<form method="POST">

<!-- NAMA -->
<div class="mb-3">

<input type="text"
name="nama"
class="form-control"
placeholder="Nama Lengkap"
required>

</div>

<!-- EMAIL -->
<div class="mb-3">

<input type="email"
name="email"
class="form-control"
placeholder="Email"
required>

</div>

<!-- PASSWORD -->
<div class="mb-3 password-box">

<input type="password"
name="password"
id="password"
class="form-control"
placeholder="Password"
required>

<i class="bi bi-eye-fill"
id="togglePassword"></i>

</div>

<!-- BUTTON -->
<button type="submit"
name="register"
class="btn btn-register w-100">

<i class="bi bi-person-plus-fill"></i>
Register

</button>

</form>

<!-- LINK -->
<div class="login-link">

Sudah punya akun?

<a href="login.php">
Login di sini
</a>

</div>

</div>

<!-- SCRIPT SHOW HIDE PASSWORD -->
<script>

const togglePassword =
document.getElementById('togglePassword');

const password =
document.getElementById('password');

togglePassword.addEventListener('click', function(){

    const type =
    password.getAttribute('type') === 'password'
    ? 'text'
    : 'password';

    password.setAttribute('type', type);

    this.classList.toggle('bi-eye-fill');
    this.classList.toggle('bi-eye-slash-fill');

});

</script>

</body>
</html>