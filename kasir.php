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
$otl = $_SESSION['NU'];
function updateBonus($koneksi,$KB){
    $qBarang = mysqli_query($koneksi,"SELECT * FROM barang WHERE KB='$KB'");
    if(!$qBarang) return;
    $barang = mysqli_fetch_assoc($qBarang);
    if(
        $barang['QBBNS'] <= 0 ||
        $barang['QBNS1'] <= 0 ||
        trim($barang['KBNS1']) == ''){return;}
        $kodeBonus = trim($barang['KBNS1']);
        $qQty = mysqli_query($koneksi,"SELECT JUMLAH  FROM transaksi WHERE KB='$KB' AND BONUS=0 and user='$otl'");
    if(!$qQty) return;
        $t = mysqli_fetch_assoc($qQty);
        $qtyJual = intval($t['JUMLAH']);
        $qtyBonus =floor($qtyJual / $barang['QBBNS']) * $barang['QBNS1'];
    mysqli_query($koneksi,"DELETE FROM transaksi WHERE KB='$kodeBonus' AND BONUS=1");
    if($qtyBonus<=0){return;}
        $qBonus = mysqli_query($koneksi,"SELECT * FROM barang WHERE KB='$kodeBonus'");
    if($bonus=mysqli_fetch_assoc($qBonus))
        {mysqli_query($koneksi,"INSERT INTO transaksi(NOTA,TGLMASUK,NB,KB,JUMLAH,HJ2,TOTAL,BONUS,USER)VALUES(0,CURDATE(),'".$bonus['NB']."','".$bonus['KB']."','$qtyBonus',0,0,1,'$otl')");}}


/* TAMBAH BARANG */
if(isset($_GET['tambah'])){
    $KB = mysqli_real_escape_string($koneksi,$_GET['tambah']);
    $cek = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE KB='$KB' AND BONUS=0 AND USER='$otl'");
    if(mysqli_num_rows($cek)>0)
        {mysqli_query($koneksi,"UPDATE transaksi SET JUMLAH=JUMLAH+1, TOTAL=(JUMLAH+1)*HJ2 WHERE KB='$KB' AND BONUS=0 AND USER='$otl'" );}
    else{
        //$otl = $_SESSION['NU'];
        $r = mysqli_query($koneksi,"SELECT * FROM User WHERE NU='$otl'");
        if($a=mysqli_fetch_assoc($r))
            $notl = $a['OUTLET'];
            $q = mysqli_query($koneksi,"SELECT * FROM barang WHERE KB='$KB'");
        if($b=mysqli_fetch_assoc($q))
            $s = mysqli_query($koneksi,"SELECT * FROM outlet WHERE KB='$KB'");
        if($c=mysqli_fetch_assoc($s)){
            $harga = $c[$notl];
            mysqli_query($koneksi,"INSERT INTO transaksi(NOTA,TGLMASUK,NB,KB,JUMLAH,HJ2,TOTAL,USER)VALUES(0,CURDATE(),'".$b['NB']."','".$b['KB']."',1,'$harga','$harga','$otl')");}}
    updateBonus($koneksi,$KB);
    header("Location: kasir.php");
    exit;}

/* HAPUS ITEM */
if(isset($_GET['hapus'])){
    $KB = mysqli_real_escape_string($koneksi,$_GET['hapus']);
    $qBarang = mysqli_query($koneksi,"SELECT KBNS1 FROM barang WHERE KB='$KB'");
    if($b = mysqli_fetch_assoc($qBarang)){
        $kodeBonus = trim($b['KBNS1']);
        mysqli_query($koneksi,"DELETE FROM transaksi WHERE KB='$kodeBonus' AND BONUS=1 AND user='$otl'" );}
    mysqli_query($koneksi,"DELETE FROM transaksi WHERE KB='$KB' AND BONUS=0 AND user='$otl'");
    header("Location: kasir.php");
    exit;}

/* RESET */
if(isset($_GET['reset'])){
    mysqli_query($koneksi,"delete from transaksi where user='$otl'"); header("Location: kasir.php");
    exit;}

/*Isi barang */
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi,$_GET['cari']) : '';
$halaman = isset($_GET['hal']) ? (int)$_GET['hal'] : 1;
$perPage = 9;
$offset = ($halaman-1) * $perPage;
$r = mysqli_query($koneksi,"SELECT * FROM User WHERE NU='$otl'");
if($a=mysqli_fetch_assoc($r))
    //$otl = $_SESSION['NU'];
    $notl = $a['OUTLET'];
    $sqlBarang = "SELECT barang.KB,barang.NB,outlet.$notl as HJ2,barang.STOK FROM barang,outlet where barang.kb=outlet.kb";
if($cari!=''){
    $sqlBarang .= " AND barang.NB LIKE '%$cari%' OR barang.KB LIKE '%$cari%'";}
$sqlBarang .= " ORDER BY barang.NB
                LIMIT $offset,$perPage";
$barang = mysqli_query($koneksi,$sqlBarang);
$list = mysqli_query($koneksi,"SELECT * FROM transaksi Where user='$otl' ORDER BY BONUS ASC, NB ASC ");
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

<link rel="stylesheet" href="css/kasir.css">
    
</head>
    
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">
<span class="navbar-brand"> POS Indosoft Retail</span>
<div>
<span class="text-white me-3"><i class="fa fa-user"></i> <?= $_SESSION['NU'] ?></span>
<a href="index.php" class="btn btn-outline-light btn-sm"> <i class="fa fa-home"></i>Menu</a>
<a href="?reset=1" class="btn btn-danger btn-sm"> <i class="fa fa-trash"></i> Reset </a>
<a href="logout.php" class="btn btn-warning btn-sm"> <i class="fa fa-sign-out-alt"></i>Logout</a>
</div></div></nav>
    
<div class="container-fluid mt-3">
<div class="row">
    
    
    
    
<div class="col-12 col-lg-7 mb-1">
    
<div class="card shadow-sm">
<div class="card-header"><form method="get"><input type="text" name="cari" class="form-control" placeholder="Cari barang..." value="<?=htmlspecialchars($cari)?>"></form></div>
    
    <div class="d-flex justify-content-between mt-2">

<?php if($halaman>1){ ?>
<a href="?hal=<?=$halaman-1?>"
   class="btn btn-secondary">
   ◀ Sebelumnya
</a>
<?php } ?>

<a href="?hal=<?=$halaman+1?>"
   class="btn btn-primary">
   Berikutnya ▶
</a>

</div> 
    
    
<div class="card-body"><div class="row">
<?php while($d=mysqli_fetch_assoc($barang)){ 
$foto = file_exists("uploads/".$d['KB'].".jpg")
        ? "uploads/".$d['KB'].".jpg"
        : "uploads/no-image.png";
?>
<div class="col-4 col-md-3 mb-2"><a href="?tambah=<?=urlencode($d['KB'])?>" class="text-decoration-none text-dark">
<div class="card product-card h-100"><img src="<?=$foto?>" onerror="this.src='uploads/no-image.png'" class="product-img">
<div class="card-body text-center"><div class="fw-bold"><?=$d['NB']?></div><small><?=$d['KB']?></small>
<div class="text-success fw-bold">Rp <?=number_format($d['HJ2'])?></div><div class="badge bg-secondary">Stok <?=number_format($d['STOK'])?></div>
</div></div></a></div>
<?php } ?>
</div></div></div></div>


    
<div class="col-lg-5 col-12"><div class="card shadow sticky-cart">
<div class="card-header bg-success text-white">Keranjang Belanja</div>
<div class="card-body"><div class="table-responsive"><table class="table table-sm">
<thead>
<tr>
    <th>Barang</th>
    <th width="120">Qty</th>
    <th class="text-end">Harga</th>
    <th width="70">Disc%</th>
    <th class="text-end">Diskon</th>
    <th class="text-end">Total</th>
    <th width="40"></th>
</tr></thead>
<tbody>
<?php while($r=mysqli_fetch_assoc($list)){
$total += $r['TOTAL'];
?>

<tr>
<td>
    <?=$r['NB']?>
    <?php if(isset($r['BONUS']) && $r['BONUS']==1){ ?>
        <br><span class="badge bg-success">BONUS</span>
    <?php } ?>
</td>

<td width="140">
    <?php if(isset($r['BONUS']) && $r['BONUS']==1){ ?>
        <input type="text" value="<?=$r['JUMLAH']?>" class="form-control form-control-sm" readonly>
    <?php } else { ?>
        <div class="input-group input-group-sm">
            <button type="button" class="btn btn-outline-danger" onclick="ubahQty('<?=$r['KB']?>',-1)">-</button>
            <input type="number" id="qty_<?=$r['KB']?>" value="<?=$r['JUMLAH']?>" class="form-control text-center qtymanual" min="1">
            <button type="button" class="btn btn-outline-success" onclick="ubahQty('<?=$r['KB']?>',1)">+</button>
        </div>
    <?php } ?>

</td>
<td class="text-end"><?=number_format($r['HJ2'])?></td>
<td width="90"><input type="number" class="form-control form-control-sm discpersen" data-kb="<?=$r['KB']?>" value="<?=$r['DISKPERSEN']?>" min="0" max="100"></td>
<td class="text-end"><?=number_format($r['DISC'])?></td>
<td class="text-end"><?=number_format($r['TOTAL'])?></td>
<td><a href="?hapus=<?=$r['KB']?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a></td>
</tr>    
<?php } ?>
</tbody></table></div>

<div class="alert alert-success text-center">
    <small>Grand Total</small><h3 class="mb-0">Rp <?= number_format($total,0,',','.') ?></h3><input type="hidden" id="grand_total" value="<?= $total ?>">
</div>

<button
class="btn btn-success btn-lg w-100 mb-3"
data-bs-toggle="modal"
data-bs-target="#modalPembayaran">
<i class="fa fa-money-bill-wave"></i>Bayar</button>
    

</div></div></div></div></div>

    
<div class="modal fade"
     id="modalPembayaran"
     tabindex="-1">

<div class="modal-dialog modal-dialog-centered modal-lg">

<div class="modal-content">

<div class="modal-header bg-success text-white">

<h5 class="modal-title">

<i class="fa fa-cash-register"></i>

Pembayaran

</h5>

<button
type="button"
class="btn-close btn-close-white"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<div class="alert alert-success text-center">

<h6>Total Belanja</h6>

<h2 class="mb-0">

Rp <?=number_format($total,0,',','.')?>

</h2>

</div>

<div class="mb-3">

<label>Metode Pembayaran</label>

<select
class="form-select"
id="metode_bayar"
name="metode_bayar">

<option value="TUNAI">Tunai</option>
<option value="QRIS">QRIS</option>
<option value="TRANSFER">Transfer</option>
<option value="DEBIT">Debit</option>

</select>

</div>

<div id="tunai_area">

<div class="mb-3">

<label>Uang Diterima</label>

<input
type="text"
id="bayar"
class="form-control form-control-lg text-end fw-bold fs-3"
value=""
readonly>

</div>

<div class="mb-3">

<label>Kembalian</label>

<input
type="text"
id="kembali"
class="form-control form-control-lg fw-bold"
readonly>

</div>

<hr>

<div class="row g-2 mb-3">

<div class="col-4">
<button class="btn btn-outline-success w-100"
onclick="uangPas()">
UANG PAS
</button>
</div>

<div class="col-4">
<button class="btn btn-outline-primary w-100"
onclick="nominalCepat(10000)">
10K
</button>
</div>

<div class="col-4">
<button class="btn btn-outline-primary w-100"
onclick="nominalCepat(20000)">
20K
</button>
</div>

<div class="col-4">
<button class="btn btn-outline-primary w-100"
onclick="nominalCepat(50000)">
50K
</button>
</div>

<div class="col-4">
<button class="btn btn-outline-primary w-100"
onclick="nominalCepat(100000)">
100K
</button>
</div>

<div class="col-4">
<button class="btn btn-outline-primary w-100"
onclick="nominalCepat(200000)">
200K
</button>
</div>

</div>
    

<div class="row g-2">

<button class="col-3 btn btn-light border py-3 fs-4"
onclick="inputAngka('7')">7</button>

<button class="col-3 btn btn-light border py-3 fs-4"
onclick="inputAngka('8')">8</button>

<button class="col-3 btn btn-light border py-3 fs-4"
onclick="inputAngka('9')">9</button>

<button class="col-3 btn btn-warning py-3 fs-4"
onclick="hapusAngka()">⌫</button>

<button class="col-3 btn btn-light border py-3 fs-4"
onclick="inputAngka('4')">4</button>

<button class="col-3 btn btn-light border py-3 fs-4"
onclick="inputAngka('5')">5</button>

<button class="col-3 btn btn-light border py-3 fs-4"
onclick="inputAngka('6')">6</button>

<button class="col-3 btn btn-danger py-3"
onclick="clearBayar()">C</button>

<button class="col-3 btn btn-light border py-3 fs-4"
onclick="inputAngka('1')">1</button>

<button class="col-3 btn btn-light border py-3 fs-4"
onclick="inputAngka('2')">2</button>

<button class="col-3 btn btn-light border py-3 fs-4"
onclick="inputAngka('3')">3</button>

<button class="col-3 btn btn-info py-3"
onclick="inputAngka('000')">
000
</button>

<button class="col-6 btn btn-light border py-3 fs-4"
onclick="inputAngka('0')">
0
</button>
<div class="col-6">
        <button type="button"
                class="btn btn-success w-100 py-3 fw-bold"
                onclick="prosesCheckout()">
            <i class="fa fa-check-circle"></i> BAYAR
        </button>
    </div>


</div>
    
    
    
</div>

<form id="formCheckout"
      method="post"
      action="checkout.php">

<input
type="hidden"
name="metode"
id="metode_hidden">

<input
type="hidden"
name="bayar_hidden"
id="bayar_hidden">

<div class="d-grid mt-3">



</div>
</form>

</div>

</div>

</div>

</div>    
    

<script src="js/kasir.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 
    
</body>
</html>
