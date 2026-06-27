<?php
session_start();
include "koneksi.php";

if (!isset($_GET['nota'])) {
    die("Nomor nota tidak ditemukan.");
}

$nota = mysqli_real_escape_string($koneksi, $_GET['nota']);

//==============================
// HEADER TRANSAKSI
//==============================

$q = mysqli_query($koneksi,"
SELECT *
FROM notajualkassa
WHERE NOTA='$nota'
LIMIT 1
");

if(mysqli_num_rows($q)==0){
    die("Data tidak ditemukan");
}

$f = mysqli_fetch_assoc($q);

//==============================
// DETAIL
//==============================

$d = mysqli_query($koneksi,"
SELECT
d.*,
b.NB
FROM jualkassa d
LEFT JOIN barang b
ON b.KB=d.KB
WHERE d.NOTA='$nota'
ORDER BY d.ID
");

?>
<!doctype html>
<html>
<head>

<meta charset="utf-8">

<title>Cetak Struk</title>

<style>

body{

    width:80mm;

    margin:auto;

    font-family:Courier New;

    font-size:13px;

}

.center{

    text-align:center;

}

.right{

    text-align:right;

}

table{

    width:100%;

    border-collapse:collapse;

}

hr{

    border:none;

    border-top:1px dashed #000;

}

@media print{

    @page{

        margin:3mm;

        size:80mm auto;

    }

}

</style>

</head>

<body>

<div class="center">

<b style="font-size:18px;">

<?=$namaToko ?? "INDOSOFT POS";?>

</b>

<br>

Jl.....................

<br>

Telp...................

</div>

<hr>

No Nota :

<?=$f['NOTA'];?>

<br>

Tanggal :

<?=$f['TGL'];?>

<br>

Kasir :

<?=$f['KASIR'];?>

<hr>

<table>

<?php

while($r=mysqli_fetch_assoc($d)){

?>

<tr>

<td colspan="2">

<?=$r['NB'];?>

</td>

</tr>

<tr>

<td>

<?=number_format($r['Q2']);?>

×

<?=number_format($r['HJ2']);?>

</td>

<td class="right">

<?=number_format($r['HJT']);?>

</td>

</tr>

<?php

}

?>

</table>

<hr>

<table>

<tr>

<td>Total</td>

<td class="right">

<?=number_format($f['TOTAL']);?>

</td>

</tr>

<tr>

<td>Bayar</td>

<td class="right">

<?=number_format($f['BAYAR']);?>

</td>

</tr>

<tr>

<td>Kembali</td>

<td class="right">

<?=number_format($f['BAYAR']-$f['TOTAL']);?>

</td>

</tr>

</table>

<hr>

<div class="center">

Terima Kasih

<br>

Selamat Berbelanja

</div>

<script>

window.onload=function(){

    window.print();

}

window.onafterprint=function(){

    window.location="kasir.php";

}

</script>

</body>

</html>