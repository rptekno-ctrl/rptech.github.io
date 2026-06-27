<?php 
// koneksi database
include 'koneksi.php';
 $kasir = $_SESSION['NU'];
// menghapus data dari database
mysqli_query($koneksi,"delete from transaksi where user='$kasir'");
 
// mengalihkan halaman kembali ke index.php
header("location:barang.php");
 
?>