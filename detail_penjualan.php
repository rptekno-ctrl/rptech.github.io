<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$nota = mysqli_real_escape_string(
    $koneksi,
    $_GET['nota']
);

$header = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT *
         FROM notajualkassa
         WHERE NOTA='$nota'"
    )
);

$data = mysqli_query(
    $koneksi,
    "SELECT *
     FROM jualkassa
     WHERE NOTA='$nota'
     ORDER BY ID ASC"
);

$totalBruto  = 0;
$totalDiskon = 0;
$totalNetto  = 0;
?>

<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">
<title>Detail Penjualan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}
</style>

</head>
<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

Detail Nota :

<?= $nota ?>

</div>

<div class="card-body">

<div class="row mb-3">

<div class="col-md-3">
<b>Tanggal</b><br>
<?= $header['TGL'] ?>
</div>

<div class="col-md-3">
<b>Total Netto</b><br>
Rp <?= number_format($header['TOTAL']) ?>
</div>

<div class="col-md-3">
<b>Tunai</b><br>
Rp <?= number_format($header['CASH']) ?>
</div>

<div class="col-md-3">
<b>Non Tunai</b><br>
Rp <?= number_format($header['KREDIT']) ?>
</div>

</div>

<div class="table-responsive">

<table class="table table-bordered">

<thead class="table-dark">

<tr>
<th>Kode</th>
<th>Nama Barang</th>
<th>Qty</th>
<th>Harga</th>
<th>Diskon</th>
<th>Total</th>
<th>Kasir</th>
<th>Via Bayar</th>
</tr>

</thead>

<tbody>

<?php
while($r=mysqli_fetch_assoc($data))
{
    $bruto =
        $r['Q1'] * $r['HJ2'];

    $disc =
        isset($r['DISC'])
        ? $r['DISC']
        : 0;

    $netto =
        $bruto - $disc;

    $totalBruto += $bruto;
    $totalDiskon += $disc;
    $totalNetto += $netto;
?>

<tr>

<td><?= $r['KB'] ?></td>

<td><?= $r['NB'] ?></td>

<td align="center">
<?= $r['Q1'] ?>
</td>

<td align="right">
<?= number_format($r['HJ2']) ?>
</td>

<td align="right">
<?= number_format($disc) ?>
</td>

<td align="right">
<?= number_format($netto) ?>
</td>

<td>
<?= $r['KASIR'] ?>
</td>

<td>
<?= $r['VIABAYAR'] ?>
</td>

</tr>

<?php } ?>

</tbody>

<tfoot>

<tr class="table-warning">

<th colspan="4" align="right">
TOTAL
</th>

<th align="right">
<?= number_format($totalDiskon) ?>
</th>

<th align="right">
<?= number_format($totalNetto) ?>
</th>

<th colspan="2"></th>

</tr>

</tfoot>

</table>

</div>

<div class="row">

<div class="col-md-4">

<div class="alert alert-info">
Bruto :
<b>
Rp <?= number_format($totalBruto) ?>
</b>
</div>

</div>

<div class="col-md-4">

<div class="alert alert-danger">
Diskon :
<b>
Rp <?= number_format($totalDiskon) ?>
</b>
</div>

</div>

<div class="col-md-4">

<div class="alert alert-success">
Netto :
<b>
Rp <?= number_format($totalNetto) ?>
</b>
</div>

</div>

</div>

<a href="laporan.php"
class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</body>
</html>
