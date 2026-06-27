<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

include 'cek_lisensi.php';
include 'koneksi.php';

if(!isset($_SESSION['login']))
{header("Location: login.php");
    exit;
}

$q = mysqli_query($koneksi,"SELECT * FROM lisensi LIMIT 1");
$l = mysqli_fetch_assoc($q);

$namaToko     = $l['NAMA_TOKO'] ?? '-';
$serialHardware = $l['SERIAL'] ?? '-';
$kodeAktivasi = $l['KODE_AKTIVASI'] ?? '-';
$expired      = $l['TGL_EXPIRED'] ?? '';

$sisa = 0;

if($expired!='')
{
    $sisa = ceil((strtotime($expired)-time())/86400);
    if($sisa < 0)
    {$sisa = 0;}
}

$totalBarang = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) total FROM barang"));
$totalStok = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT SUM(STOK) total FROM barang"));
?>

<!DOCTYPE html>

<html lang="id">

<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Indosoft </title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    min-height:100vh;
    color:#fff;
}

.navbar{
    background:rgba(15,23,42,.95)!important;
    backdrop-filter:blur(10px);
}

.dashboard-header{
    background:linear-gradient(135deg,#2563eb,#06b6d4);
    border-radius:20px;
    padding:30px;
    margin-bottom:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.3);
    
}

.card{
    border:none;
    border-radius:20px;
}

.card-stat{
    transition:.3s;
    overflow:hidden;
}

.card-stat:hover{
    transform:translateY(-8px);
}

.card-stat i{
    font-size:50px;
    opacity:.3;
    position:absolute;
    right:20px;
    top:20px;
}

.menu-card{
    background:#fff;
    border-radius:20px;
    padding:25px;
    text-align:center;
    text-decoration:none;
    display:block;
    transition:.3s;
    color:#333;
    height:100%;
}

.menu-card:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

.menu-card i{
    font-size:50px;
    margin-bottom:15px;
}

.whatsapp-float{
    position:fixed;
    bottom:20px;
    right:20px;
    z-index:9999;
}

.footer{
    margin-top:50px;
    text-align:center;
    color:#cbd5e1;
    padding:15px;
}

.table td{
    background:#fff;
}

.glass{
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(10px);
}
.menu-card{
    position:relative;
    overflow:hidden;
}

.menu-card:before{
    content:'';
    position:absolute;
    width:150%;
    height:150%;
    background:linear-gradient(
        45deg,
        transparent,
        rgba(255,255,255,.3),
        transparent
    );
    top:-100%;
    left:-100%;
    transition:.5s;
}

.menu-card:hover:before{
    top:100%;
    left:100%;
}
.glass{
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(10px);
    color:#333;
}
.whatsapp-float{
    position:fixed;
    bottom:20px;
    right:20px;
    width:65px;
    height:65px;
    background:#25D366;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    color:#fff;
    text-decoration:none;
    font-size:35px;
    z-index:9999;
    box-shadow:0 0 20px rgba(37,211,102,.5);
}

.whatsapp-float:hover{
    color:#fff;
    transform:scale(1.1);
}

.card-stat{
    background:linear-gradient(
        135deg,
        rgba(255,255,255,.15),
        rgba(255,255,255,.05)
    );
}

.card-stat h1{
    font-size:3rem;
    font-weight:bold;
}

.dashboard-header h2{
    font-weight:700;
}

.dashboard-header{
    position:relative;
    overflow:hidden;
}

.dashboard-header::after{
    content:'';
    position:absolute;
    width:250px;
    height:250px;
    border-radius:50%;
    background:rgba(255,255,255,.1);
    right:-80px;
    top:-80px;
}
</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow">
    
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">
            <img src="Uploads/logo.png"
             alt="Indosoft Retail"
             class="img-fluid rounded-circle shadow"
             style="width:30px;height:30px;object-fit:cover;">
            INDOSOFT RETAIL
        </a>

        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                <i class="fa fa-user-circle"></i>
                <?= $_SESSION['NU'] ?>
            </span>

            <a href="logout.php" class="btn btn-danger btn-sm">
                <i class="fa fa-sign-out-alt"></i> Logout
            </a>
        </div>

    </div>
</nav>
    
<div class="container mt-4">
<div class="row g-4 mb-4">
<div class="dashboard-header">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>
                <i class="fa-solid fa-store"></i>
                <?= $namaToko ?>
            </h2>
            <p class="mb-0">
                Selamat Datang, <?= $_SESSION['NU'] ?>
            </p>
        </div>

        <div class="col-md-4 text-end">
            <h5><?= date('d M Y') ?></h5>
            <small>Sistem POS Indosoft Retail</small>
        </div>
    </div>
</div>
    
    
    <div class="col-md-6">
        <div class="card card-stat bg-primary text-white shadow">
            <div class="card-body position-relative">
                <i class="fa fa-boxes"></i>
                <h6>Total Barang</h6>
                <h1><?= number_format($totalBarang['total']) ?></h1>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-stat bg-success text-white shadow">
            <div class="card-body position-relative">
                <i class="fa fa-warehouse"></i>
                <h6>Total Persediaan</h6>
                <h1><?= number_format($totalStok['total']) ?></h1>
            </div>
        </div>
    </div>

</div>

<div class="card glass shadow mt-4">
    <div class="card-header bg-info text-white">
        <i class="fa fa-shield-alt"></i> Informasi Lisensi
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <h6>Nama Toko</h6>
                <strong><?= $namaToko ?></strong>
            </div>

            <div class="col-md-4">
                <h6>Expired</h6>
                <strong><?= $expired ?></strong>
            </div>

            <div class="col-md-4">
                <h6>Status</h6>

                <?php if($sisa>30){ ?>
                    <span class="badge bg-success p-2">
                        Aktif (<?= $sisa ?> Hari)
                    </span>
                <?php } else { ?>
                    <span class="badge bg-danger p-2">
                        Segera Berakhir (<?= $sisa ?> Hari)
                    </span>
                
                <?php } ?>
            </div>
        </div>
    </div>
</div>
    
<div class="card glass shadow mt-4">
<div class="card-header bg-dark text-white">
    <i class="fa fa-th-large"></i> Menu Utama
</div>

<div class="card-body">
<div class="row g-4">

<div class="col-md-4">
    <a href="barang.php" class="menu-card">
        <i class="fa fa-box text-primary"></i>
        <h5>Data Barang</h5>
        <small>Kelola master barang</small>
    </a>
</div>

<div class="col-md-4">
    <a href="kasir.php" class="menu-card">
        <i class="fa fa-shopping-cart text-success"></i>
        <h5>Transaksi</h5>
        <small>Penjualan & Kasir</small>
    </a>
</div>

<div class="col-md-4">
    <a href="laporan.php" class="menu-card">
        <i class="fa fa-chart-line text-warning"></i>
        <h5>Laporan</h5>
        <small>Analisa Penjualan</small>
    </a>
</div>

</div>
</div>
</div>

<a href="https://wa.me/6287737913142"
   target="_blank"
   class="whatsapp-float">
   <i class="fab fa-whatsapp"></i>
</a>
<div class="footer">
    © <?= date('Y') ?>
    Indosoft Retail ERP |
    Powered by RPTech
</div></div>
</body>
</html>
