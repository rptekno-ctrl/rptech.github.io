<?php
session_start();

include 'koneksi.php';

$kasir = $_SESSION['NU'];

$tgl = date('Y-m-d');
$jam = date('H:i:s');

/* CEK ADA ISI KERANJANG */
$q = mysqli_query($koneksi,"SELECT * FROM transaksi where user='$kasir'");

if(mysqli_num_rows($q)==0){
    header("Location: kasir.php");
    exit;
}

/* HITUNG GRAND TOTAL */
$rTotal = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT SUM(TOTAL) grandtotal FROM transaksi where user='$kasir'"
    )
);

$grandTotal = (int)$rTotal['grandtotal'];
$metode = $_POST['metode'] ?? 'TUNAI';
$bayar  = intval($_POST['bayar_hidden'] ?? 0);
/* GENERATE NOTA YYYYMMDD0001 */

$today = date('Ymd');

$qNota = mysqli_query(
    $koneksi,
    "SELECT MAX(NOTA) nota
     FROM notajualkassa
     WHERE LEFT(NOTA,8)='$today'"
);

$dNota = mysqli_fetch_assoc($qNota);

if($dNota['nota']==""){
    $urut = 1;
}else{
    $urut = intval(substr($dNota['nota'],8,4)) + 1;
}

$nota = $today . str_pad($urut,4,"0",STR_PAD_LEFT);

/* SIMPAN HEADER */
if($metode=="TUNAI")
{
    $cash   = $grandTotal;
    $kredit = 0;
}
else
{
    $cash   = 0;
    $kredit = $grandTotal;
}
mysqli_query(
    $koneksi,
    
    "INSERT INTO notajualkassa
    (
        NOTA,
        TGL,
        TOTAL,
        CASH,
        KREDIT,
        BAYAR,KASIR
    )
    VALUES
    (
        '$nota',
        '$tgl',
        '$grandTotal',
        '$cash',
        '$kredit',
        '$bayar','$kasir'
    )"
);
mysqli_query(
    $koneksi,
    
    "UPDATE NOTAJUALKASSA SET KEMBALI=BAYAR-TOTAL WHERE NOTA='$nota'"
);
/* SIMPAN DETAIL */

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM transaksi where user='$kasir'"
);

while($d=mysqli_fetch_assoc($data))
{
    $kb  = trim($d['KB']);
    $nb  = trim($d['NB']);
    $qty = $d['JUMLAH'];
    $hj2 = $d['HJ2'];
    $hjt = $qty * $hj2;
    $diskon = $d['DISC'];
    $discpersen  = $d['DISKPERSEN'];
    mysqli_query(
        $koneksi,
        "INSERT INTO jualkassa
        (TGL,JAM,NOTA,KASSA,KASIR,PRM,KB,NB,Q2,HJ2,HJT,
    VIABAYAR,Q1,HPJ1,HJ1,PPN,PTS,POST,POST1,BULAN,EXPDATE,FLAG,DISC,DISKPERSEN
)
VALUES
(
    '$tgl',
    '$jam',
    '$nota',
    1,
    '$kasir',
    'ADMIN',
    '$kb',
    '$nb',
    '$qty',
    '$hj2',
    '$hjt',
    '$metode',0,0,0,0,1,0,0,MONTHNAME(CURDATE()),'0000-00-00','PLU',$diskon,$discpersen
)"
    );

    mysqli_query(
        $koneksi,
        "UPDATE jualkassa,barang SET jualkassa.KD=barang.KD, jualkassa.KSUP=barang.KSUP, jualkassa.NSUP=barang.NSUP, jualkassa.hpj2=barang.hpb2, jualkassa.I=barang.I
         WHERE jualkassa.KB='$kb' AND jualkassa.NOTA='$nota'"
    );
    mysqli_query(
        $koneksi,
        "UPDATE jualkassa SET HPT=HPJ2*Q2, PRFT=HJT-HPT WHERE KB='$kb' AND NOTA='$nota' "
    );
    mysqli_query(
        $koneksi,
        "UPDATE jualkassa,user SET jualkassa.PRM=user.outlet WHERE jualkassa.kasir=user.nu AND jualkassa.NOTA='$nota' "
    );
}

/* KOSONGKAN KERANJANG */

mysqli_query($koneksi,"delete from transaksi where user='$kasir'");

/* KEMBALI KE KASIR */
mysqli_commit($koneksi);

unset($_SESSION['cart']);

header("Location: cetak_struk.php?nota=".$nota);

exit;
?>
