<?php
include 'koneksi.php';
//$otl = $_SESSION['NU'];
$id  = mysqli_real_escape_string($koneksi,$_POST['id']);
$qty = (float)$_POST['qty'];

if($qty < 1){
    $qty = 1;}

/* DATA BARANG */

//$r = mysqli_query($koneksi,"SELECT * FROM User WHERE NU='$otl'");
//if($a=mysqli_fetch_assoc($r))
//    $notl = $a['OUTLET'];

//$sqlBarang = mysqli_query($koneksi,"SELECT $notl as HJ2 FROM outlet where kb='$id'");
//if($hotl = mysqli_fetch_assoc($sqlbarang));    
//

$qBarang = mysqli_query($koneksi,"SELECT * FROM barang WHERE KB='$id'");
$barang = mysqli_fetch_assoc($qBarang);
$harga = $barang['HJ2'];

$total = $qty * $harga;

/* UPDATE BARANG UTAMA */
mysqli_query($koneksi,"UPDATE transaksi SET JUMLAH='$qty', TOTAL=JUMLAH*HJ2 WHERE KB='$id' AND BONUS=0");

/* HITUNG BONUS */
if(
    $barang['QBBNS'] > 0 &&
    $barang['QBNS1'] > 0 &&
    trim($barang['KBNS1']) <> ''
){

    $qtyBonus = floor($qty / $barang['QBBNS']) * $barang['QBNS1'];
    $kodeBonus = trim($barang['KBNS1']);

    /* HAPUS BONUS LAMA */
    mysqli_query($koneksi,"DELETE FROM transaksi WHERE KB='$kodeBonus' AND BONUS=1");

    if($qtyBonus > 0){
        $qBonus = mysqli_query($koneksi,"SELECT * FROM barang WHERE KB='$kodeBonus'");

        if($bonus = mysqli_fetch_assoc($qBonus)){
            mysqli_query($koneksi,"INSERT INTO transaksi(NOTA,TGLMASUK,NB,KB,JUMLAH,HJ2,TOTAL,BONUS)
                VALUES
                (0,CURDATE(),'".$bonus['NB']."','".$bonus['KB']."','$qtyBonus',0,0,1)");}}}

echo "OK";
?>