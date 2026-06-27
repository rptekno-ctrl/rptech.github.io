<?php
session_start();

if(!isset($_SESSION['login']))
{
    header("Location: login.php");
    exit;
}
?>
<?php
include 'koneksi.php';
function updateBonus($koneksi,$KB)
{
    $qBarang = mysqli_query(
        $koneksi,
        "SELECT * FROM barang
         WHERE KB='$KB'"
    );

    if(!$qBarang) return;

    $barang = mysqli_fetch_assoc($qBarang);

    if(
        $barang['QBBNS'] <= 0 ||
        $barang['QBNS1'] <= 0 ||
        trim($barang['KBNS1']) == ''
    ){
        return;
    }

    $kodeBonus = trim($barang['KBNS1']);

    $qQty = mysqli_query(
        $koneksi,
        "SELECT JUMLAH
         FROM transaksi
         WHERE KB='$KB'
         AND BONUS=0"
    );

    if(!$qQty) return;

    $t = mysqli_fetch_assoc($qQty);

    $qtyJual = intval($t['JUMLAH']);

    $qtyBonus =
        floor(
            $qtyJual /
            $barang['QBBNS']
        ) *
        $barang['QBNS1'];

    mysqli_query(
        $koneksi,
        "DELETE FROM transaksi
         WHERE KB='$kodeBonus'
         AND BONUS=1"
    );

    if($qtyBonus<=0){
        return;
    }

    $qBonus = mysqli_query(
        $koneksi,
        "SELECT * FROM barang
         WHERE KB='$kodeBonus'"
    );

    if($bonus=mysqli_fetch_assoc($qBonus))
    {
        mysqli_query(
            $koneksi,
            "INSERT INTO transaksi
            (
                NOTA,
                TGLMASUK,
                NB,
                KB,
                JUMLAH,
                HJ2,
                TOTAL,
                BONUS
            )
            VALUES
            (
                0,
                CURDATE(),
                '".$bonus['NB']."',
                '".$bonus['KB']."',
                '$qtyBonus',
                0,
                0,
                1
            )"
        );
    }
}



/* TAMBAH BARANG */
if(isset($_GET['tambah']))
{
    $KB = mysqli_real_escape_string(
        $koneksi,
        $_GET['tambah']
    );

    $cek = mysqli_query(
        $koneksi,
        "SELECT *
         FROM transaksi
         WHERE KB='$KB'
         AND BONUS=0"
    );

    if(mysqli_num_rows($cek)>0)
    {
        mysqli_query(
            $koneksi,
            "UPDATE transaksi
             SET JUMLAH=JUMLAH+1,
                 TOTAL=(JUMLAH+1)*HJ2
             WHERE KB='$KB'
             AND BONUS=0"
        );
    }
    else
    {
        $q = mysqli_query(
            $koneksi,
            "SELECT *
             FROM barang
             WHERE KB='$KB'"
        );

        if($b=mysqli_fetch_assoc($q))
        {
            $harga = $b['HJ2'];

            mysqli_query(
                $koneksi,
                "INSERT INTO transaksi
                (
                    NOTA,
                    TGLMASUK,
                    NB,
                    KB,
                    JUMLAH,
                    HJ2,
                    TOTAL
                )
                VALUES
                (
                    0,
                    CURDATE(),
                    '".$b['NB']."',
                    '".$b['KB']."',
                    1,
                    '$harga',
                    '$harga'
                )"
            );
        }
    }

    updateBonus($koneksi,$KB);

    header("Location: kasir.php");
    exit;
}

/* HAPUS ITEM */
if(isset($_GET['hapus'])){

    $KB = mysqli_real_escape_string(
        $koneksi,
        $_GET['hapus']
    );

    $qBarang = mysqli_query(
        $koneksi,
        "SELECT KBNS1
         FROM barang
         WHERE KB='$KB'"
    );

    if($b = mysqli_fetch_assoc($qBarang))
    {
        $kodeBonus = trim($b['KBNS1']);

        mysqli_query(
            $koneksi,
            "DELETE FROM transaksi
             WHERE KB='$kodeBonus'
             AND BONUS=1"
        );
    }

    mysqli_query(
        $koneksi,
        "DELETE FROM transaksi
         WHERE KB='$KB'
         AND BONUS=0"
    );

    header("Location: kasir.php");
    exit;
}



/* RESET */
if(isset($_GET['reset'])){
    mysqli_query($koneksi,"TRUNCATE TABLE transaksi");
    header("Location: kasir.php");
    exit;
}

$cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi,$_GET['cari']) : '';

$sqlBarang = "SELECT KB,NB,HJ2,STOK FROM barang";
if($cari!=''){
    $sqlBarang .= " WHERE NB LIKE '%$cari%' OR KB LIKE '%$cari%'";
}
$sqlBarang .= " ORDER BY NB LIMIT 200";
$barang = mysqli_query($koneksi,$sqlBarang);

$list = mysqli_query($koneksi,"
    SELECT *
    FROM transaksi
    ORDER BY BONUS ASC, NB ASC
");
$total=0;
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Indosoft POS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9}
.product-card:hover{transform:translateY(-3px);transition:.2s}
.sticky-cart{position:sticky;top:10px}
.product-img{height:120px;object-fit:contain;padding:8px}

/* Tombol Qty */
.input-group-sm .btn{
    min-width:42px;
    font-weight:bold;
}

.input-group-sm input{
    text-align:center;
    font-weight:bold;
}

/* Tampilan HP */
@media (max-width:768px){

    .product-img{
        height:80px;
    }

    .card-body{
        padding:8px;
    }

    .table td{
        padding:4px;
        font-size:12px;
    }

}
    .input-group-sm .btn{
    width:40px;
    font-weight:bold;
    padding:4px;
}

.input-group-sm input{
    min-width:50px;
    text-align:center;
    font-weight:bold;
}

@media(max-width:768px){

    .table{
        font-size:12px;
    }

    .input-group-sm .btn{
        width:35px;
        padding:2px;
    }

    .input-group-sm input{
        min-width:40px;
        font-size:12px;
    }

}
</style>
</head>
<body>

    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">

<span class="navbar-brand">
    POS Indosoft Retail
</span>

<div>

<span class="text-white me-3">
    <i class="fa fa-user"></i>
    <?= $_SESSION['NU'] ?>
</span>

<a href="index.php"
   class="btn btn-outline-light btn-sm">
   <i class="fa fa-home"></i>
   Menu
</a>

<a href="?reset=1"
   class="btn btn-danger btn-sm">
   <i class="fa fa-trash"></i>
   Reset
</a>

<a href="logout.php"
   class="btn btn-warning btn-sm">
   <i class="fa fa-sign-out-alt"></i>
   Logout
</a>

</div>

</div>
</nav>
    
    

<div class="container-fluid mt-3">
<div class="row">

<div class="col-7">
<div class="card shadow-sm">
<div class="card-header">
<form method="get">
<input type="text" name="cari" class="form-control" placeholder="Cari barang..." value="<?=htmlspecialchars($cari)?>">
</form>
</div>
<div class="card-body">
<div class="row">
<?php while($d=mysqli_fetch_assoc($barang)){ 
$foto="uploads/".$d['KB'];
?>
<div class="col-xl-3 col-md-4 col-6 mb-3">
<a href="?tambah=<?=urlencode($d['KB'])?>" class="text-decoration-none text-dark">
<div class="card product-card h-100">
<img src="<?=$foto?>" onerror="this.src='uploads/no-image.png'" class="product-img">
<div class="card-body text-center">
<div class="fw-bold"><?=$d['NB']?></div>
<small><?=$d['KB']?></small>
<div class="text-success fw-bold">Rp <?=number_format($d['HJ2'])?></div>
<div class="badge bg-secondary">Stok <?=number_format($d['STOK'])?></div>
</div>
</div>
</a>
</div>
<?php } ?>
</div>
</div>
</div>
</div>

<div class="col-5">
<div class="card shadow sticky-cart">
<div class="card-header bg-success text-white">
Keranjang Belanja
</div>
<div class="card-body">
<div class="table-responsive">
<table class="table table-sm">
<thead>
<tr><th>Barang</th><th>Qty</th><th>Harga</th><th>Total</th><th></th></tr>
</thead>
<tbody>
<?php while($r=mysqli_fetch_assoc($list)){
$total += $r['TOTAL'];
?>

<tr>
<td>
    <?=$r['NB']?>

    <?php if(isset($r['BONUS']) && $r['BONUS']==1){ ?>
        <br>
        <span class="badge bg-success">
            BONUS
        </span>
    <?php } ?>
</td>

<td width="140">

    <?php if(isset($r['BONUS']) && $r['BONUS']==1){ ?>

        <input
        type="text"
        value="<?=$r['JUMLAH']?>"
        class="form-control form-control-sm"
        readonly>

    <?php } else { ?>

        <div class="input-group input-group-sm">

            <button
            type="button"
            class="btn btn-outline-danger"
            onclick="ubahQty('<?=$r['KB']?>',-1)">
            -
            </button>

            <input
            type="number"
            id="qty_<?=$r['KB']?>"
            value="<?=$r['JUMLAH']?>"
            class="form-control text-center qtymanual"
            min="1">

            <button
            type="button"
            class="btn btn-outline-success"
            onclick="ubahQty('<?=$r['KB']?>',1)">
            +
            </button>

        </div>

    <?php } ?>

</td>

<td class="text-end">
    <?=number_format($r['HJ2'])?>
</td>

<td class="text-end">
    <?=number_format($r['TOTAL'])?>
</td>

<td>
    <a href="?hapus=<?=$r['KB']?>"
    class="btn btn-danger btn-sm">
    <i class="fa fa-trash"></i>
    </a>
</td>
</tr>    
    
    
    
<?php } ?>
</tbody>
</table>
</div>

<div class="alert alert-success text-center">

    <small>Grand Total</small>

    <h3 class="mb-0">
        Rp <?= number_format($total,0,',','.') ?>
    </h3>

    <input
        type="hidden"
        id="grand_total"
        value="<?= $total ?>">

</div>

    
<div class="mb-3">
    <label class="form-label">Metode Pembayaran</label>

    <select class="form-select"
            id="metode_bayar"
            name="metode_bayar">

        <option value="TUNAI">Tunai</option>
        <option value="QRIS">QRIS</option>
        <option value="TRANSFER">Transfer</option>
        <option value="DEBIT">Kartu Debit</option>

    </select>
</div>

<div id="tunai_area">

    <div class="mb-3">
        <label>Uang Diterima</label>

        <input
            type="number"
            id="bayar"
            name="bayar"
            class="form-control"
            value="0">
    </div>

    <div class="mb-3">
        <label>Kembalian</label>

        <input
            type="text"
            id="kembali"
            name="kembali"
            class="form-control"
            readonly>
    </div>

</div>
    
<form method="post" action="checkout.php">

<input
type="hidden"
name="metode"
id="metode_hidden">

<input
type="hidden"
name="bayar_hidden"
id="bayar_hidden">

<button
type="submit"
class="btn btn-success btn-lg w-100"
onclick="return prosesCheckout();">

<i class="fa fa-cash-register"></i>

CHECKOUT

</button>

</form>

</div>
</div>
</div>

</div>
</div>


    
<script>
document.querySelectorAll('.qty').forEach(function(el){

    el.addEventListener('change',function(){

        let qty=this.value;
        let kb=this.dataset.kb;

        fetch('update_qty.php',{
            method:'POST',
            headers:{
              'Content-Type':'application/x-www-form-urlencoded'
            },
            body:'id='+kb+'&qty='+qty
        })
        .then(response=>response.text())
        .then(data=>{
            location.reload();
        });

    });

});
document
.getElementById("metode_bayar")
.addEventListener("change",function(){

    let area =
        document.getElementById("tunai_area");

    if(this.value!="TUNAI"){
        area.style.display="none";
    }else{
        area.style.display="block";
    }

});

document
.getElementById("bayar")
.addEventListener("input", hitungKembalian);

function hitungKembalian(){

    let total =
        parseInt(
            document.getElementById("grand_total").value
        ) || 0;

    let bayar =
        parseInt(
            document.getElementById("bayar").value
        ) || 0;

    let kembali = bayar - total;

    document.getElementById("kembali").value =
        kembali.toLocaleString('id-ID');
}

    
    
function prosesCheckout()
{
    let metode =
        document.getElementById("metode_bayar").value;

    let total =
    parseInt(
        document.getElementById("grand_total").value
    ) || 0;

    let bayar =
        parseInt(
            document
            .getElementById("bayar")
            .value
        ) || 0;

    if(metode=="TUNAI")
    {
        if(bayar < total)
        {
            alert(
                "Uang pembayaran kurang"
            );
            return false;
        }
    }

    document.getElementById(
        "metode_hidden"
    ).value = metode;

    document.getElementById(
        "bayar_hidden"
    ).value = bayar;

    return confirm(
        "Proses transaksi ini?"
    );
}
window.onload = function(){

    let gt = document.getElementById("grand_total");

    gt.innerText =
        parseInt(gt.innerText)
        .toLocaleString('id-ID');

}
    function ubahQty(kb,nilai)
{
    let obj =
        document.getElementById(
            "qty_"+kb
        );

    let qty =
        parseInt(obj.value) || 1;

    qty += nilai;

    if(qty < 1)
    {
        qty = 1;
    }

    obj.value = qty;

    fetch('update_qty.php',{
        method:'POST',
        headers:{
            'Content-Type':'application/x-www-form-urlencoded'
        },
        body:'id='+kb+'&qty='+qty
    })
    .then(response=>response.text())
    .then(data=>{
        location.reload();
    });
}
    document.querySelectorAll('.qtymanual').forEach(function(el){

    el.addEventListener('change',function(){

        let qty = this.value;
        let kb  = this.id.replace('qty_','');

        if(qty < 1){
            qty = 1;
            this.value = 1;
        }

        fetch('update_qty.php',{
            method:'POST',
            headers:{
                'Content-Type':'application/x-www-form-urlencoded'
            },
            body:'id='+kb+'&qty='+qty
        })
        .then(response=>response.text())
        .then(data=>{
            location.reload();
        });

    });

});
</script>
</body>
</html>
