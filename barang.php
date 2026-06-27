<?php
session_start();
include 'cek_lisensi.php';
include 'koneksi.php';
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;}
?>

<?php
include 'koneksi.php';

$totalBarang = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang")
);

$totalStok = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT SUM(STOK) as total FROM barang")
);

$halaman = 50;
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$mulai = ($page - 1) * $halaman;

$sqlTotal = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang");
$totalData = mysqli_fetch_assoc($sqlTotal)['total'];
$totalPage = ceil($totalData / $halaman);


$otl = $_SESSION['NU'];
$r = mysqli_query($koneksi,"SELECT * FROM User WHERE NU='$otl'");
if($a=mysqli_fetch_assoc($r))
    $notl = $a['OUTLET'];
    //$sqlBarang = "SELECT barang.KB,barang.NB,outlet.$notl as HJ2,barang.STOK FROM barang,outlet where barang.kb=outlet.kb";

$data = mysqli_query(
    $koneksi,
    "SELECT barang.KB,barang.NB,outlet.$notl as HJ2,barang.STOK FROM barang,outlet where barang.kb=outlet.kb ORDER BY barang.NB ASC LIMIT $mulai,$halaman"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Master Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#f4f6f9;
}

.navbar-brand{
    font-weight:bold;
}

.card-stat{
    border:none;
    border-radius:15px;
    transition:.3s;
}

.card-stat:hover{
    transform:translateY(-3px);
}

.table td{
    vertical-align:middle;
}

.search-box{
    position:relative;
}

#loading{
    display:none;
}

.product-card{
    border-radius:20px;
    overflow:hidden;
    transition:all .25s ease;
    background:#fff;
}

.product-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 30px rgba(0,0,0,.15)!important;
}

.product-img{
    height:180px;
    object-fit:cover;
    background:#f8f9fa;
}

.price-tag{
    font-size:1.1rem;
    color:#198754;
    font-weight:700;
}

.kode-barang{
    font-size:.75rem;
    color:#888;
}

.stock-badge{
    border-radius:20px;
    padding:6px 12px;
}
    
body{
    background:
    linear-gradient(
    135deg,
    #eef2ff,
    #f8fafc);
}
    
<style>
.table-barang{
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    background:#fff;
}

.table-barang thead{
    background:linear-gradient(135deg,#0d6efd,#00c6ff);
    color:white;
}

.table-barang tbody tr{
    transition:all .2s ease;
}

.table-barang tbody tr:hover{
    background:#f1f8ff;
}

.table-barang td{
    vertical-align:middle;
}

.btn{
    border-radius:8px;
}
</style>


</head>

<body>

<nav class="navbar navbar-dark bg-dark shadow">
    <div class="container-fluid">
        <span class="navbar-brand">
            
        <img src="Uploads/logo.png"
             alt="Indosoft Retail"
             class="img-fluid rounded-circle shadow"
             style="width:30px;height:30px;object-fit:cover;">

            Indosoft Retail
        </span>

        <a href="index.php" class="btn btn-outline-light btn-sm">
            <i class="fa fa-arrow-left"></i>
            Kembali
        </a>
    </div>
</nav>

<div class="container-fluid mt-4">
<div class="row g-3 mb-4">

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body">
<i class="fa fa-box fa-2x text-primary"></i>
<h3><?= number_format($totalBarang['total']) ?></h3>
<small>Total Barang</small>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body">
<i class="fa fa-warehouse fa-2x text-success"></i>
<h3><?= number_format($totalStok['total']) ?></h3>
<small>Total Stok</small>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body">
<i class="fa fa-store fa-2x text-warning"></i>
<h3><?= htmlspecialchars($notl) ?></h3>
<small>Outlet Aktif</small>
</div>
</div>
</div>

</div>

<div class="card shadow">

<div class="card-header bg-dark text-white">

<div class="row align-items-center">

<div class="col-md-6">

<div class="input-group">

<span class="input-group-text bg-white">
    <i class="fa fa-search"></i>
</span>

<input type="text"
       id="search"
       class="form-control border-start-0"
       placeholder="Cari barang, kode barang...">

</div>

</div>

</div>

</div>

<div class="card-body">

<div id="loading" class="text-center mb-3">
<div class="spinner-border text-primary"></div>
</div>

<div id="hasil" class="row">

<?php while($d=mysqli_fetch_array($data)){ ?>

<div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-4">
    <a>
<div class="card h-100 product-card">

    <?php
    $foto = file_exists("uploads/".$d['KB'].".jpg")
        ? "uploads/".$d['KB'].".jpg"
        : "uploads/no-image.png";
    ?>

    <div class="position-relative">

        <img src="<?= $foto ?>"
             class="card-img-top product-img">

        <?php if($d['STOK'] <= 0){ ?>
            <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                Habis
            </span>
        <?php } ?>

    </div>

    <div class="card-body">

        <div class="text-center">

            <h6 class="fw-bold mb-1">
                <?= htmlspecialchars($d['NB']) ?>
            </h6>

            <div class="kode-barang mb-2">
                <?= htmlspecialchars($d['KB']) ?>
            </div>

            <div class="price-tag mb-3">
                Rp <?= number_format($d['HJ2']) ?>
            </div>

            <?php
            if($d['STOK'] <= 0){
                echo '<span class="badge bg-danger stock-badge">Stok Habis</span>';
            }
            elseif($d['STOK'] < 10){
                echo '<span class="badge bg-warning text-dark stock-badge">Sisa '.$d['STOK'].'</span>';
            }
            else{
                echo '<span class="badge bg-success stock-badge">Stok '.$d['STOK'].'</span>';
            }
            ?>

        </div>

    </div>

</div>

</a>

</div>

<?php } ?>

</div>




<nav>

<ul class="pagination justify-content-center">

<?php for($i=1;$i<=$totalPage;$i++){ ?>

<li class="page-item <?= ($page==$i)?'active':'' ?>">

<a class="page-link"
href="?halaman=<?= $i ?>">

<?= $i ?>

</a>

</li>

<?php } ?>

</ul>

</nav>

</div>

</div>
    </div>
<script>

const search = document.getElementById('search');

let timer;

search.addEventListener('keyup', function(){

    clearTimeout(timer);

    timer = setTimeout(() => {

        let keyword = this.value;
        if(keyword === ''){
        window.location.href = 'barang.php';
        return;
    }
        document.getElementById('loading').style.display='block';

        fetch('search_barang.php?keyword=' + encodeURIComponent(keyword))
        .then(response => response.text())
        .then(data => {

            document.getElementById('hasil').innerHTML = data;
            document.getElementById('loading').style.display='none';

        });

    },300);

});


</script>

</body>
</html>