<!DOCTYPE html>
<html>
<head>
    <title>Indosoft Retail - RPTech</title>
</head>
<body>

<h2>Indosoft By PT. Rumah Produksi Teknologi</h2>

<a href="barang.php">Kembali</a><br>
<a href="reset.php">Reset</a>

<h3>LIST DATA TRANSAKSI</h3>

<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>Kode</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Subtotal</th>
</tr>

<?php
include 'koneksi.php';

// INSERT hanya sekali
if (isset($_GET['NB'])) {
    $KB = $_GET['NB'];
        $data = mysqli_query($koneksi,"SELECT * FROM barang WHERE KB='$KB'");
    
    
    
    $cek = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE PGW='$KB'");
    if (mysqli_num_rows($cek) > 0) {
    // update qty (misal tambah 1)
    mysqli_query($koneksi, "
        UPDATE transaksi 
        SET JUMLAH = JUMLAH + 1 
        WHERE KB='$KB'
    ");
} else {
    // insert baru dengan qty = 1
    $d = mysqli_fetch_assoc($data)
    mysqli_query($koneksi,"
        INSERT INTO transaksi (PGW,KTRG,HARGA,JUMLAH)
        VALUES ('{$d['KB']}','{$d['NB']}','{$d['HJ2']}',1)
    ");
}
    
    

}

// tampilkan transaksi
$list = mysqli_query($koneksi, "SELECT * FROM transaksi");

while ($row = mysqli_fetch_assoc($list)) {
    $id = $row['PGW'];
    $harga = $row['HARGA'];
?>

<tr>
    <td><?= $row['PGW']; ?></td>
    <td><?= $row['KTRG']; ?></td>

    <!-- harga TANPA format -->
    <td align="right" id="harga_<?= $id; ?>">
        <?= $harga; ?>
    </td>

    <td>
        <input type="number"
            id="qty_<?= $id; ?>"
            value="1"
            min="1"
            oninput="hitungSubtotal('<?= $id; ?>')"
            style="width:60px;">
    </td>

    <td align="right">
        Rp <span id="subtotal_<?= $id; ?>">0</span>
    </td>
</tr>

<?php } ?>

<tr>
    <td colspan="4" align="right"><b>Total</b></td>
    <td align="right"><b>Rp <span id="grand_total">0</span></b></td>
</tr>

</table>

<script>
function hitungSubtotal(id) {
    let harga = parseInt(document.getElementById("harga_" + id).innerText);
    let qty = parseInt(document.getElementById("qty_" + id).value);

    if (isNaN(qty) || qty < 1) qty = 1;

    let subtotal = harga * qty;

    document.getElementById("subtotal_" + id).innerText = subtotal.toLocaleString();

    hitungTotal();
}

function hitungTotal() {
    let total = 0;

    document.querySelectorAll("[id^='subtotal_']").forEach(function(el) {
        let val = el.innerText.replace(/,/g, "");
        if (val !== "") total += parseInt(val);
    });

    document.getElementById("grand_total").innerText = total.toLocaleString();
}

// hitung otomatis saat load
window.onload = function() {
    document.querySelectorAll("input[type='number']").forEach(function(input) {
        input.dispatchEvent(new Event('input'));
    });
};
</script>

</body>
</html>