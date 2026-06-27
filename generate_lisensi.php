<?php

$namaToko   = $_POST['nama'];
$mac        = $_POST['mac'];
$masa       = $_POST['masa'];

$expired =
date(
    'Y-m-d',
    strtotime("+$masa month")
);

$secret = "INDOSOFT2026";

$kode =
hash(
    'sha256',
    strtoupper($namaToko).
    strtoupper($mac).
    $expired.
    $secret
);
echo "Nama Toko : ".$namaToko."\n";
echo "MAC       : ".$mac."\n";
echo "Expired   : ".$expired."\n";
echo "DB Key    : ".$l['KODE_AKTIVASI']."\n";
echo "Gen Key   : ".$kodeServer."\n";

echo "</pre>";
echo $kode;