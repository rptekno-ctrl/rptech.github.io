<?php
include 'koneksi.php';
$kasir = $_SESSION['NU'];
/*
|--------------------------------------------------------------------------
| INSERT ITEM KE TRANSAKSI
|--------------------------------------------------------------------------
*/

if (isset($_GET['KB'])) {

    $KB = mysqli_real_escape_string($koneksi, $_GET['KB']);

    $barang = mysqli_query(
        $koneksi,
        "SELECT * FROM barang WHERE KB='$KB'"
    );

    $cek = mysqli_query(
        $koneksi,
        "SELECT * FROM transaksi WHERE KB='$KB' and user='$kasir'"
    );

    if (mysqli_num_rows($cek) > 0) {

        mysqli_query(
            $koneksi,
            "UPDATE transaksi
             SET JUMLAH = JUMLAH + 1
             WHERE KB='$KB' and user='$kasir'"
        );

    } else {

        if ($d = mysqli_fetch_assoc($barang)) {

            mysqli_query(
                $koneksi,
                "INSERT INTO transaksi
                (KB,NB,HJ2,JUMLAH,user)
                VALUES
                (
                    '{$d['KB']}',
                    '{$d['NB']}',
                    '{$d['HJ2']}',
                    '$kasir'
                    1
                )"
            );
        }
    }
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA TRANSAKSI
|--------------------------------------------------------------------------
*/

$list = mysqli_query(
    $koneksi,
    "SELECT * FROM transaksi ORDER BY NB ASC"
);

$totalItem = mysqli_num_rows($list);

mysqli_data_seek($list, 0);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>POS Indosoft Retail</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#f5f7fb;
}

.navbar-brand{
    font-weight:bold;
}

.card{
    border:none;
    border-radius:15px;
}

.table td{
    vertical-align:middle;
}

.qty-box{
    width:140px;
}

.total-box{
    position:sticky;
    top:20px;
}

.price{
    font-weight:600;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

<div class="container-fluid">

    <span class="navbar-brand">

        <i class="fa-solid fa-cash-register"></i>
        POS Indosoft Retail

    </span>

    <div>

        <a href="barang.php"
           class="btn btn-outline-light">

            <i class="fa fa-box"></i>
            Pilih Barang

        </a>

        <a href="reset.php"
           class="btn btn-danger">

            <i class="fa fa-trash"></i>
            Reset

        </a>

    </div>

</div>

</nav>

<div class="container-fluid mt-4">

<div class="row">

<!-- DAFTAR TRANSAKSI -->

<div class="col-lg-9">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<div class="row">

<div class="col-md-6">
<h5 class="mb-0">
<i class="fa fa-list"></i>
Daftar Transaksi
</h5>
</div>

<div class="col-md-6 text-end">

<span class="badge bg-light text-dark fs-6">

<?= number_format($totalItem) ?>

Item

</span>

</div>

</div>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th width="100">Kode</th>
<th>Nama Barang</th>
<th width="140">Harga</th>
<th width="180">Qty</th>
<th width="160">Subtotal</th>
<th width="80">Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($list)) { ?>

<?php

$id     = $row['KB'];
$harga  = $row['HJ2'];
$qty    = $row['JUMLAH'];

?>

<tr>

<td>
    <span class="badge bg-secondary">
        <?= $row['KB']; ?>
    </span>
</td>

<td>
    <strong><?= $row['NB']; ?></strong>
</td>

<td
class="text-end price"
id="harga_<?= $id; ?>"
data-harga="<?= $harga; ?>">

<?= number_format($harga); ?>

</td>

<td>

<div class="input-group qty-box">

<button
class="btn btn-outline-secondary"
type="button"
onclick="kurangQty('<?= $id ?>')">
-
</button>

<input
type="number"
class="form-control text-center"
id="qty_<?= $id ?>"
value="<?= $qty ?>"
min="1"
oninput="hitungSubtotal('<?= $id ?>')">

<button
class="btn btn-outline-secondary"
type="button"
onclick="tambahQty('<?= $id ?>')">
+
</button>

</div>

</td>

<td class="text-end">
<strong>
Rp <span id="subtotal_<?= $id; ?>">0</span>
</strong>
</td>

<td class="text-center">

<a href="hapus_transaksi.php?id=<?= $id ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Yakin ingin menghapus item ini?')">

    <i class="fa fa-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<!-- TOTAL BELANJA -->

<div class="col-lg-3">

<div class="card shadow total-box">

<div class="card-header bg-success text-white">

<h4 class="mb-0">

<i class="fa fa-receipt"></i>

Ringkasan

</h4>

</div>

<div class="card-body">

<div class="mb-3">

<label>Total Item</label>

<h4>

<?= number_format($totalItem) ?>

</h4>

</div>

<hr>

<div class="mb-3">

<label>Grand Total</label>

<h2 class="text-success">

Rp

<span id="grand_total">

0

</span>

</h2>

</div>

<hr>

<button
class="btn btn-success btn-lg w-100">

<i class="fa fa-cash-register"></i>

CHECKOUT

</button>

</div>

</div>

</div>

</div>

</div>

<script>

let timer = {};

function tambahQty(id){

    let qty = document.getElementById("qty_" + id);

    qty.value = parseInt(qty.value) + 1;

    hitungSubtotal(id);
}

function kurangQty(id){

    let qty = document.getElementById("qty_" + id);

    if(parseInt(qty.value) > 1){

        qty.value = parseInt(qty.value) - 1;

        hitungSubtotal(id);
    }
}

function hitungSubtotal(id){

    let harga = parseInt(
        document.getElementById("harga_" + id)
        .getAttribute("data-harga")
    );

    let qtyInput = document.getElementById("qty_" + id);

    let qty = parseInt(qtyInput.value);

    if(isNaN(qty) || qty < 1){

        qty = 1;

        qtyInput.value = 1;
    }

    let subtotal = harga * qty;

    document.getElementById(
        "subtotal_" + id
    ).innerText = subtotal.toLocaleString('id-ID');

    hitungGrandTotal();

    clearTimeout(timer[id]);

    timer[id] = setTimeout(function(){

        updateQtyDB(id, qty);

    }, 500);
}

function updateQtyDB(id, qty){

    let xhr = new XMLHttpRequest();

    xhr.open(
        "POST",
        "update_qty.php",
        true
    );

    xhr.setRequestHeader(
        "Content-type",
        "application/x-www-form-urlencoded"
    );

    xhr.send(
        "id=" +
        encodeURIComponent(id) +
        "&qty=" +
        encodeURIComponent(qty)
    );
}

function hitungGrandTotal(){

    let total = 0;

    document
    .querySelectorAll("[id^='subtotal_']")
    .forEach(function(el){

        let val = el.innerText.replace(/\./g,'');

        if(val){

            total += parseInt(val);
        }

    });

    document.getElementById(
        "grand_total"
    ).innerText = total.toLocaleString('id-ID');
}

window.onload = function(){

    document
    .querySelectorAll(
        "input[type='number']"
    )
    .forEach(function(input){

        input.dispatchEvent(
            new Event('input')
        );

    });

};

</script>

</body>
</html>