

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
$kasir = $_SESSION['NU'];
$keyword = mysqli_real_escape_string(
    $koneksi,
    $_GET['keyword'] ?? ''
);



$otl = $_SESSION['NU'];
$r = mysqli_query($koneksi,"SELECT * FROM User WHERE NU='$otl'");
if($a=mysqli_fetch_assoc($r))
    $notl = $a['OUTLET'];
    //$sqlBarang = "SELECT barang.KB,barang.NB,outlet.$notl as HJ2,barang.STOK FROM barang,outlet where barang.kb=outlet.kb";

$query = mysqli_query(
    $koneksi,
    "SELECT barang.KB,barang.NB,outlet.$notl as HJ2,barang.STOK,barang.B FROM barang,outlet where NB LIKE '%$keyword%' and barang.kb=outlet.kb ORDER BY barang.NB ASC");

while($d = mysqli_fetch_assoc($query)){

    $stok = (float)$d['STOK'];

    if($stok <= 5){
        $warnaStok = "#dc3545";
        $status = "Stok Kritis";
    }elseif($stok <= 20){
        $warnaStok = "#ffc107";
        $status = "Stok Menipis";
    }else{
        $warnaStok = "#198754";
        $status = "Stok Aman";
    }

    echo "
    <tr class='barang-row'>

        <td width='120'>
            <div class='kode-box'>
                {$d['KB']}
            </div>
        </td>

        <td>
            <div class='barang-info'>
                <div class='barang-nama'>
                    {$d['NB']}
                </div>
            </div>
        </td>

        <td width='120' align='center'>
            <span class='satuan-box'>
                {$d['B']}
            </span>
        </td>

        <td width='180' align='right'>
            <div class='harga-box'>
                Rp ".number_format($d['HJ2'],0,',','.')."
            </div>
        </td>

        <td width='140' align='center'>

            <div class='stok-box'
                 style='background:{$warnaStok}'>

                 ".number_format($stok)."
            </div>

            <small style='color:{$warnaStok};font-weight:bold'>
                {$status}
            </small>

        </td>

        <td width='170' align='center'>

        </td>

    </tr>";
}
?>