<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
$kasir = $_SESSION['NU'];
$tgl1 = isset($_GET['tgl1']) ? $_GET['tgl1'] : date('Y-m-01');
$tgl2 = isset($_GET['tgl2']) ? $_GET['tgl2'] : date('Y-m-d');
$diskon = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT SUM(DISC) AS totaldiskon
         FROM jualkassa
         WHERE TGL BETWEEN '$tgl1' AND '$tgl2' AND KASIR='$kasir'"
    )
);

$totalDiskon = $diskon['totaldiskon'] ?: 0;
$data = mysqli_query(
    $koneksi,
    "SELECT *
     FROM notajualkassa
     WHERE TGL BETWEEN '$tgl1' AND '$tgl2' AND KASIR='$kasir'
     ORDER BY NOTA ASC"
);

$grand = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT
            SUM(TOTAL)  AS total,
            SUM(CASH)   AS tunai,
            SUM(KREDIT) AS nontunai
         FROM notajualkassa
         WHERE TGL BETWEEN '$tgl1' AND '$tgl2' AND KASIR='$kasir'"
    )
);

$totalPenjualan = $grand['total'] ?: 0;
$totalBruto = $totalPenjualan + $totalDiskon;
$cash = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT SUM(CASH) total
         FROM notajualkassa
         WHERE TGL BETWEEN '$tgl1' AND '$tgl2' AND KASIR='$kasir'"
    )
);

$kredit = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT SUM(KREDIT) total
         FROM notajualkassa
         WHERE TGL BETWEEN '$tgl1' AND '$tgl2' AND KASIR='$kasir'"
    )
);

$totalTunai    = $cash['total'] ?: 0;
$totalNonTunai = $kredit['total'] ?: 0;
?>

<!DOCTYPE html>

<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Laporan Penjualan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:15px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container-fluid">

<span class="navbar-brand">

<i class="fa fa-chart-line"></i>

Laporan Penjualan

</span>

<div>

<a href="index.php"
class="btn btn-outline-light btn-sm">

<i class="fa fa-home"></i>
Menu

</a>

</div>

</div>

</nav>

<div class="container-fluid mt-4">

<div class="card shadow">

<div class="card-body">

<form method="get">

<div class="row">

<div class="col-md-3">

<label>Dari Tanggal</label>

<input
type="date"
name="tgl1"
class="form-control"
value="<?= $tgl1 ?>">

</div>

<div class="col-md-3">

<label>Sampai Tanggal</label>

<input
type="date"
name="tgl2"
class="form-control"
value="<?= $tgl2 ?>">

</div>

<div class="col-md-2 d-flex align-items-end">

<button
type="submit"
class="btn btn-primary w-100">

<i class="fa fa-search"></i>

Tampilkan

</button>

</div>

<div class="col-md-2 d-flex align-items-end">

<button
type="button"
onclick="window.print()"
class="btn btn-success w-100">

<i class="fa fa-print"></i>

Cetak

</button>

</div>

</div>

</form>

</div>

</div>

<div class="row mt-3">

<div class="col-md-2">
<div class="card bg-info text-white shadow">
<div class="card-body">
<h6>Total Bruto</h6>
<h4>
Rp <?= number_format($totalBruto) ?>
</h4>
</div>
</div>
</div>

<div class="col-md-2">
<div class="card bg-danger text-white shadow">
<div class="card-body">
<h6>Total Diskon</h6>
<h4>
Rp <?= number_format($totalDiskon) ?>
</h4>
</div>
</div>
</div>

<div class="col-md-2">
<div class="card bg-success text-white shadow">
<div class="card-body">
<h6>Total Netto</h6>
<h4>
Rp <?= number_format($totalPenjualan) ?>
</h4>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-primary text-white shadow">
<div class="card-body">
<h6>Total Tunai</h6>
<h4>
Rp <?= number_format($totalTunai) ?>
</h4>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-warning text-dark shadow">
<div class="card-body">
<h6>Total Non Tunai</h6>
<h4>
Rp <?= number_format($totalNonTunai) ?>
</h4>
</div>
</div>
</div>

</div>

<div class="card shadow mt-3">

<div class="card-header bg-primary text-white">

Daftar Transaksi

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>
<th>No</th>
<th>Tanggal</th>
<th>Nota</th>
<th>Diskon</th>
<th>Tunai</th>
<th>Non Tunai</th>
<th>Netto</th>
<th>Detail</th>
</tr>

</thead>

<tbody>

<?php
$no=1;

while($r=mysqli_fetch_assoc($data)){ 
    $qDisc = mysqli_query(
    $koneksi,
    "SELECT SUM(DISC) AS DISC
     FROM jualkassa
     WHERE NOTA='".$r['NOTA']."' AND KASIR='$kasir'"
);

$dDisc = mysqli_fetch_assoc($qDisc);

$discNota = $dDisc['DISC'] ?: 0;
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $r['TGL'] ?></td>

<td><?= $r['NOTA'] ?></td>

<td align="right">
<?= number_format($discNota) ?>
</td>

<td align="right">
<?= number_format($r['CASH']) ?>
</td>

<td align="right">
<?= number_format($r['KREDIT']) ?>
</td>

<td align="right">
<?= number_format($r['TOTAL']) ?>
</td>

<td>
<a href="detail_penjualan.php?nota=<?= $r['NOTA'] ?>"
class="btn btn-info btn-sm">
Detail
</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>
