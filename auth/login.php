<?php
session_start();
include '../config/koneksi.php';

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    $data = mysqli_query($conn,
    "SELECT * FROM users
    WHERE email='$email'
    AND password='$password'");

    $user = mysqli_fetch_assoc($data);

    if($user){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin'){
            header("Location: ../admin/dashboard.php");
            exit;
        }else{
            header("Location: ../mahasiswa/dashboard.php");
            exit;
        }

    } else {

        $error = "Email atau password salah!";

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login PMB</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    min-height:100vh;
    overflow:hidden;

    background:
    linear-gradient(
    135deg,
    #f7ede2,
    #ddb892,
    #b08968
    );

    display:flex;
    justify-content:center;
    align-items:center;
    position:relative;
}

/* =========================
   BACKGROUND EFFECT
========================= */

.circle1{
    position:absolute;
    width:350px;
    height:350px;
    background:rgba(255,255,255,0.15);
    border-radius:50%;
    top:-100px;
    left:-100px;
}

.circle2{
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.1);
    border-radius:50%;
    bottom:-100px;
    right:-80px;
}

/* =========================
   LOGIN CARD
========================= */

.login-card{

    width:100%;
    max-width:430px;

    background:rgba(255,255,255,0.35);

    backdrop-filter:blur(12px);

    border-radius:25px;

    padding:40px;

    box-shadow:
    0 20px 40px rgba(0,0,0,0.15);

    position:relative;

    z-index:10;

    animation:fadeIn 0.8s ease;
}

.logo{
    text-align:center;
    margin-bottom:25px;
}

.logo img{
    width:90px;
    animation:float 3s ease-in-out infinite;
}

.logo h2{
    margin-top:10px;
    font-weight:700;
    color:#5c3d2e;
}

.logo p{
    color:#7f5539;
}

/* =========================
   INPUT
========================= */

.form-label{
    color:#5c3d2e;
    font-weight:500;
}

.input-group{
    margin-bottom:20px;
}

.input-group-text{

    background:white;
    border:none;
    border-radius:12px 0 0 12px;
}

.form-control{

    border:none;
    border-radius:0 12px 12px 0;
    padding:12px;
    box-shadow:none !important;
}

.password-toggle{
    cursor:pointer;
}

/* =========================
   BUTTON
========================= */

.btn-login{

    background:#6b4226;
    border:none;

    padding:12px;

    border-radius:12px;

    font-weight:600;

    transition:0.3s;
}

.btn-login:hover{

    background:#8b5e3c;

    transform:translateY(-2px);
}

/* =========================
   FOOTER
========================= */

.bottom-text{
    text-align:center;
    margin-top:20px;
    color:#5c3d2e;
}

.bottom-text a{
    color:#6b4226;
    font-weight:600;
    text-decoration:none;
}

/* =========================
   ANIMATION
========================= */

@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(30px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes float{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-10px);
    }

    100%{
        transform:translateY(0px);
    }
}

/* =========================
   MOBILE
========================= */

@media(max-width:576px){

    .login-card{
        margin:20px;
        padding:30px 25px;
    }
}

</style>

</head>

<body>

<div class="circle1"></div>
<div class="circle2"></div>

<div class="login-card">

<div class="logo">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png">

<h2>Login PMB</h2>

<p>Sistem Penerimaan Mahasiswa Baru</p>

</div>

<?php if($error != ""){ ?>

<div class="alert alert-danger text-center">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<label class="form-label">
Email
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-envelope-fill"></i>
</span>

<input
type="email"
name="email"
class="form-control"
placeholder="Masukkan email"
required>

</div>

<label class="form-label">
Password
</label>

<div class="input-group">

<span class="input-group-text">
<i class="bi bi-lock-fill"></i>
</span>

<input
type="password"
name="password"
id="password"
class="form-control"
placeholder="Masukkan password"
required>

<span
class="input-group-text password-toggle"
onclick="togglePassword()">

<i class="bi bi-eye-fill" id="eyeIcon"></i>

</span>

</div>

<button
type="submit"
name="login"
class="btn btn-login text-white w-100">

Login Sekarang

</button>

</form>

<div class="bottom-text">

Belum punya akun?

<a href="register.php">
Daftar Sekarang
</a>

</div>

</div>

<script>

function togglePassword(){

    let password =
    document.getElementById('password');

    let eye =
    document.getElementById('eyeIcon');

    if(password.type === 'password'){

        password.type = 'text';

        eye.classList.remove('bi-eye-fill');

        eye.classList.add('bi-eye-slash-fill');

    }else{

        password.type = 'password';

        eye.classList.remove('bi-eye-slash-fill');

        eye.classList.add('bi-eye-fill');
    }
}

</script>

</body>
</html>