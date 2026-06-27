<?php
include 'koneksi.php';

$kb     = mysqli_real_escape_string($koneksi,$_POST['kb']);
$persen = floatval($_POST['persen']);

$q = mysqli_query(
    $koneksi,
    "SELECT JUMLAH,HJ2
     FROM transaksi
     WHERE KB='$kb'
     AND BONUS=0"
);

if($d=mysqli_fetch_assoc($q))
{
    $subtotal = $d['JUMLAH'] * $d['HJ2'];

    $diskon = round(
        $subtotal * $persen / 100
    );

    $total = $subtotal - $diskon;

    mysqli_query(
        $koneksi,
        "UPDATE transaksi
         SET DISKPERSEN='$persen',
             DISC='$diskon',
             TOTAL='$total'
         WHERE KB='$kb'
         AND BONUS=0"
    );
}

echo "OK";
?>