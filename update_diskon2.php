<?php
include 'koneksi.php';

$kb     = mysqli_real_escape_string($koneksi,$_POST['kb']);
$diskon = floatval($_POST['diskon']);

$q = mysqli_query(
    $koneksi,
    "SELECT JUMLAH,HJ2
     FROM transaksi
     WHERE KB='$kb'"
);

$d = mysqli_fetch_assoc($q);

$total =
    ($d['JUMLAH'] * $d['HJ2'])
    - $diskon;

mysqli_query(
    $koneksi,
    "UPDATE transaksi
     SET DISC='$diskon',
         TOTAL='$total'
     WHERE KB='$kb'"
);

echo "OK";