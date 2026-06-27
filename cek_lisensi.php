<?php

include 'koneksi.php';

$secret = "INDOSOFT2026";

$q = mysqli_query(
    $koneksi,
    "SELECT *
     FROM lisensi
     LIMIT 1"
);

$l = mysqli_fetch_assoc($q);
if(!$l)
{
    die("Data lisensi belum dibuat");
}
$namaToko =
    strtoupper(
        trim($l['NAMA_TOKO'])
    );

$mac = strtoupper($l['SERIAL']);


$expired =
    $l['TGL_EXPIRED'];


echo "<pre>";
$kodeServer =
    hash(
        'sha256',
        $namaToko .
        $mac .
        $expired .
        $secret
    );


//echo "Nama Toko : ".$namaToko."\n";
//echo "MAC       : ".$mac."\n";
//echo "Expired   : ".$expired."\n";
//echo "DB Key    : ".$l['KODE_AKTIVASI']."\n";
//echo "Gen Key   : ".$kodeServer."\n";

echo "</pre>";

$secret = "INDOSOFT2026";

$kodeServer = strtoupper(
    hash(
        'sha256',
        strtoupper(trim($namaToko)).
        $expired.
        $secret
    )
);
if($kodeServer != $l['KODE_AKTIVASI'])
{
    die("Lisensi tidak valid");
}

if(
    strtotime(date('Y-m-d'))
    >
    strtotime($expired)
)
{
    die("Lisensi expired");
}