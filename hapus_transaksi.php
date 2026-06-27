<?php

include 'koneksi.php';
$kasir = $_SESSION['NU'];
if(isset($_GET['id'])){

    $id = mysqli_real_escape_string(
        $koneksi,
        $_GET['id']
    );

    mysqli_query(
        $koneksi,
        "DELETE FROM transaksi
         WHERE KB='$id' and user='$kasir'" 
    );

}

header("Location: List.php");
exit;