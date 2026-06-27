<?php

$kode = '';

if(isset($_POST['generate']))
{
    $namaToko = $_POST['nama_toko'];
    $serial   = $_POST['serial'];
    $expired  = $_POST['expired'];

    $secret = "INDOSOFT2026";

$kode = strtoupper(
    hash(
        'sha256',
        strtoupper(trim($namaToko)).
        $expired.
        $secret
    )
);
}
?>

<form method="post">

Nama Toko<br>
<input type="text"
       name="nama_toko"
       required><br><br>

Serial<br>
<input type="text"
       name="serial"
       required><br><br>

Expired<br>
<input type="date"
       name="expired"
       required><br><br>

<button type="submit"
        name="generate">
Generate
</button>

</form>

<?php
if($kode!='')
{
    echo "<hr>";
    echo "<b>Kode Aktivasi:</b><br>";
    echo "<textarea rows='4' cols='80'>$kode</textarea>";
}
?>