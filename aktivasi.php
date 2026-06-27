<?php

include 'koneksi.php';

function getSerial()
{
    return strtoupper(gethostname());
}

$serial = getSerial();

$pesan = '';

if(isset($_POST['simpan']))
{
    $namaToko = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama_toko']
    );

    $expired = $_POST['expired'];

    $kodeAktivasi = strtoupper(
        trim($_POST['kode_aktivasi'])
    );

    $cek = mysqli_query(
        $koneksi,
        "SELECT * FROM lisensi LIMIT 1"
    );

    if(mysqli_num_rows($cek)>0)
    {
        mysqli_query(
            $koneksi,
            "UPDATE lisensi SET
            NAMA_TOKO='$namaToko',
            SERIAL='$serial',
            TGL_EXPIRED='$expired',
            KODE_AKTIVASI='$kodeAktivasi'"
        );
    }
    else
    {
        mysqli_query(
            $koneksi,
            "INSERT INTO lisensi
            (
                NAMA_TOKO,
                SERIAL,
                TGL_EXPIRED,
                KODE_AKTIVASI
            )
            VALUES
            (
                '$namaToko',
                '$serial',
                '$expired',
                '$kodeAktivasi'
            )"
        );
    }

    $pesan = "Data aktivasi berhasil disimpan";
}

$q = mysqli_query(
    $koneksi,
    "SELECT * FROM lisensi LIMIT 1"
);

$d = mysqli_fetch_assoc($q);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Aktivasi Aplikasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">

Aktivasi Indosoft Retail

</div>

<div class="card-body">

<?php if($pesan!=''){ ?>

<div class="alert alert-success">
<?= $pesan ?>
</div>

<?php } ?>

<form method="post">

<div class="mb-3">
<label>Serial Komputer</label>

<input
type="text"
class="form-control"
value="<?= $serial ?>"
readonly>

</div>

<div class="mb-3">

<label>Nama Toko</label>

<input
type="text"
name="nama_toko"
class="form-control"
value="<?= $d['NAMA_TOKO'] ?? '' ?>"
required>

</div>

<div class="mb-3">

<label>Tanggal Expired</label>

<input
type="date"
name="expired"
class="form-control"
value="<?= $d['TGL_EXPIRED'] ?? '' ?>"
required>

</div>

<div class="mb-3">

<label>Kode Aktivasi</label>

<input
type="text"
name="kode_aktivasi"
class="form-control"
value="<?= $d['KODE_AKTIVASI'] ?? '' ?>"
required>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success w-100">

SIMPAN AKTIVASI

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>