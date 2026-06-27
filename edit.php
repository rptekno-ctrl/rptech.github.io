<?php
include 'koneksi.php';

$KB = mysqli_real_escape_string($koneksi, $_GET['KB']);

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM barang WHERE KB='$KB'"
);

$d = mysqli_fetch_assoc($data);

if(!$d){
    die("Data barang tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#f5f7fb;
}

.card{
    border:none;
    border-radius:15px;
}

.card-header{
    border-radius:15px 15px 0 0 !important;
}

.form-label{
    font-weight:600;
}

.kode-box{
    font-size:20px;
    font-weight:bold;
    color:#0d6efd;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container-fluid">

    <span class="navbar-brand">

        <i class="fa-solid fa-box"></i>

        Indosoft Retail

    </span>

    <a href="barang.php"
       class="btn btn-outline-light">

       <i class="fa fa-arrow-left"></i>

       Kembali

    </a>

</div>

</nav>

<div class="container mt-4">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

<i class="fa fa-edit"></i>

Edit Data Barang

</h4>

</div>

<div class="card-body">

<form method="POST" action="update.php">

<input
type="hidden"
name="KB"
value="<?= htmlspecialchars($d['KB']) ?>">

<div class="mb-3">

<label class="form-label">

Kode Barang

</label>

<div class="kode-box">

<?= htmlspecialchars($d['KB']) ?>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Nama Barang

</label>

<input
type="text"
name="NB"
class="form-control"
value="<?= htmlspecialchars($d['NB']) ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Barcode

</label>

<input
type="text"
name="B"
class="form-control"
value="<?= htmlspecialchars($d['B']) ?>">

</div>

<div class="mb-3">

<label class="form-label">

Harga Jual

</label>

<div class="input-group">

<span class="input-group-text">

Rp

</span>

<input
type="number"
name="HJ2"
class="form-control"
value="<?= $d['HJ2'] ?>"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Stok

</label>

<input
type="number"
name="STOK"
class="form-control"
value="<?= $d['STOK'] ?>"
required>

</div>

<hr>

<div class="d-flex justify-content-between">

<a href="barang.php"
   class="btn btn-secondary">

   <i class="fa fa-arrow-left"></i>

   Kembali

</a>

<button
type="submit"
class="btn btn-success">

<i class="fa fa-save"></i>

Simpan Perubahan

</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>