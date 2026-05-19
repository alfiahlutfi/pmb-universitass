```php
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>PMB Universitas</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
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
    overflow-x:hidden;
    background:#f7f3ef;
}

/* =========================
   BACKGROUND
========================= */
.hero{
    min-height:100vh;
    background:linear-gradient(135deg,#f7ede2,#ddb892,#b08968);
    position:relative;
    overflow:hidden;
}

.hero::before{
    content:'';
    position:absolute;
    width:500px;
    height:500px;
    background:rgba(255,255,255,0.15);
    border-radius:50%;
    top:-150px;
    right:-120px;
}

.hero::after{
    content:'';
    position:absolute;
    width:400px;
    height:400px;
    background:rgba(255,255,255,0.1);
    border-radius:50%;
    bottom:-120px;
    left:-120px;
}

/* =========================
   NAVBAR
========================= */
.navbar-custom{
    padding:20px 60px;
    position:relative;
    z-index:10;
}

.logo{
    font-size:28px;
    font-weight:700;
    color:#6b4226;
}

.nav-btn{
    border:none;
    padding:10px 22px;
    border-radius:12px;
    font-weight:500;
    transition:0.3s;
}

.btn-login{
    background:#6b4226;
    color:white;
}

.btn-login:hover{
    background:#8b5e3c;
    transform:translateY(-2px);
}

.btn-register{
    background:white;
    color:#6b4226;
}

.btn-register:hover{
    background:#f5ebe0;
    transform:translateY(-2px);
}

/* =========================
   HERO CONTENT
========================= */
.hero-content{
    position:relative;
    z-index:10;
    padding:60px;
}

.title{
    font-size:58px;
    font-weight:700;
    color:#5c3d2e;
    line-height:1.2;
    animation:fadeUp 1s ease;
}

.subtitle{
    margin-top:20px;
    color:#6b4f3b;
    font-size:18px;
    max-width:550px;
    line-height:1.8;
    animation:fadeUp 1.3s ease;
}

.hero-btn{
    margin-top:35px;
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    animation:fadeUp 1.6s ease;
}

.hero-btn a{
    padding:14px 30px;
    border-radius:14px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn-masuk{
    background:#6b4226;
    color:white;
}

.btn-masuk:hover{
    background:#8b5e3c;
    color:white;
    transform:translateY(-3px);
}

.btn-daftar{
    background:white;
    color:#6b4226;
}

.btn-daftar:hover{
    background:#f5ebe0;
    color:#6b4226;
    transform:translateY(-3px);
}

/* =========================
   CARD INFO
========================= */
.info-card{
    background:rgba(255,255,255,0.55);
    backdrop-filter:blur(10px);
    border-radius:25px;
    padding:25px;
    margin-top:40px;
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    animation:fadeUp 1.9s ease;
}

.info-item{
    flex:1;
    min-width:140px;
}

.info-item h3{
    color:#6b4226;
    font-size:28px;
    font-weight:700;
}

.info-item p{
    color:#7f5539;
    margin:0;
}

/* =========================
   IMAGE
========================= */
.hero-image{
    position:relative;
    z-index:10;
    display:flex;
    justify-content:center;
    align-items:center;
    animation:float 4s ease-in-out infinite;
}

.hero-image img{
    width:100%;
    max-width:500px;
    filter:drop-shadow(0 20px 30px rgba(0,0,0,0.15));
}

/* =========================
   FLOATING ICONS
========================= */
.float-icon{
    position:absolute;
    background:white;
    width:65px;
    height:65px;
    border-radius:20px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:28px;
    color:#8b5e3c;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    animation:float 3s ease-in-out infinite;
}

.icon1{
    top:20%;
    left:8%;
}

.icon2{
    bottom:18%;
    right:12%;
}

.icon3{
    top:15%;
    right:25%;
}

/* =========================
   ANIMATION
========================= */
@keyframes fadeUp{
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
        transform:translateY(-12px);
    }
    100%{
        transform:translateY(0px);
    }
}

/* =========================
   MOBILE
========================= */
@media(max-width:991px){

    .hero-content{
        padding:40px 25px;
        text-align:center;
    }

    .title{
        font-size:40px;
    }

    .subtitle{
        margin:auto;
        margin-top:20px;
    }

    .hero-btn{
        justify-content:center;
    }

    .navbar-custom{
        padding:20px;
    }

    .hero-image{
        margin-top:20px;
    }

    .info-card{
        justify-content:center;
    }
}

</style>

</head>
<body>

<div class="hero">

<!-- FLOATING ICON -->
<div class="float-icon icon1">
<i class="bi bi-mortarboard"></i>
</div>

<div class="float-icon icon2">
<i class="bi bi-journal-bookmark"></i>
</div>

<div class="float-icon icon3">
<i class="bi bi-award"></i>
</div>

<!-- NAVBAR -->
<div class="navbar-custom d-flex justify-content-between align-items-center">

<div class="logo">
🎓 PMB Universitas
</div>

<div>

<?php if(isset($_SESSION['user_id'])){ ?>

    <?php if($_SESSION['role'] == 'admin'){ ?>

        <a href="admin/dashboard.php" class="btn nav-btn btn-login">
            Dashboard Admin
        </a>

    <?php } else { ?>

        <a href="mahasiswa/dashboard.php" class="btn nav-btn btn-login">
            Dashboard Mahasiswa
        </a>

    <?php } ?>

    <a href="auth/logout.php" class="btn nav-btn btn-register">
        Logout
    </a>

<?php } else { ?>

    <a href="auth/login.php" class="btn nav-btn btn-login">
        Login
    </a>

    <a href="auth/register.php" class="btn nav-btn btn-register">
        Register
    </a>

<?php } ?>

</div>

</div>

<!-- HERO SECTION -->
<div class="container-fluid">
<div class="row align-items-center min-vh-100">

<!-- LEFT -->
<div class="col-lg-6">

<div class="hero-content">

<h1 class="title">
Sistem PMB Online<br>
Modern & Premium
</h1>

<p class="subtitle">
Penerimaan Mahasiswa Baru berbasis website dengan sistem modern,
cepat, aman, dan mudah digunakan untuk calon mahasiswa.
</p>

<div class="hero-btn">

<?php if(isset($_SESSION['user_id'])){ ?>

    <?php if($_SESSION['role'] == 'admin'){ ?>

        <a href="admin/dashboard.php" class="btn-masuk">
            Masuk Dashboard
        </a>

    <?php } else { ?>

        <a href="mahasiswa/dashboard.php" class="btn-masuk">
            Masuk Dashboard
        </a>

    <?php } ?>

<?php } else { ?>

    <a href="auth/login.php" class="btn-masuk">
        Login Sekarang
    </a>

    <a href="auth/register.php" class="btn-daftar">
        Daftar Mahasiswa Baru
    </a>

<?php } ?>

</div>

<!-- INFO -->
<div class="info-card">

<div class="info-item">
<h3>100%</h3>
<p>Online System</p>
</div>

<div class="info-item">
<h3>24/7</h3>
<p>Akses Website</p>
</div>

<div class="info-item">
<h3>Fast</h3>
<p>Verifikasi Cepat</p>
</div>

</div>

</div>

</div>

<!-- RIGHT -->
<div class="col-lg-6">

<div class="hero-image">
<img src="https://cdn-icons-png.flaticon.com/512/4207/4207247.png">
</div>

</div>

</div>
</div>

</div>

</body>
</html>
```
