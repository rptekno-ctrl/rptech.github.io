<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=0.7">
	<title>Indosoft Retail - RPTech</title>
    
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
</head>
<body>
	<h2>Indosoft</h2>
	<h2>By PT. Rumah Produksi Teknologi</h2>
	<table border="5">
<div class="box-login">
 
		<tr>
			<th>Kode</th>
			<th>Nama</th>
			<th>Barcode</th>
            <th>Harga Unit</th>
            <th>Isi</th>
			<th>Harga Pcs</th>
			<th>Stok</th>
		</tr>
		    <?php 
		    include 'koneksi.php';{
            }?>
    
    <form action="barang.php" method="get">
	<label>Cari :</label>
	<input type="text"; size=50% height=100; name="cari">
	<input type="submit" ; value="Cari">
    </form>
    <br/>
<?php 
if(isset($_GET['cari'])){
	$cari = $_GET['cari'];
	echo "<b>  Hasil pencarian : ".$cari."</b>";
}
?>
    <br/>
        <?php
		$halaman = 500;
  		$page = isset($_GET["halaman"]) ? (int)$_GET["halaman"] : 1;
  		$mulai = ($page>1) ? ($page * $halaman) - $halaman : 0;
        
		if(isset($_GET['cari'])){
			$cari = $_GET['cari'];
			$data = mysqli_query($koneksi,"select * from barang where nb like '$cari%'");
            $sql = mysqli_query($koneksi,"select * from barang where nb like '$cari%'");
		}else{
			$data = mysqli_query($koneksi,"select * from barang LIMIT $mulai, $halaman");
            $sql = mysqli_query($koneksi,"select * from barang");
		}
        $total = mysqli_num_rows($sql);
            $pages = ceil($total/$halaman);
            for ($i=1; $i<=$pages ; $i++){ ?>
            <a href="?halaman=<?php echo $i; ?>">  <?php echo $i; ?></a>
        <?php }
		while($d = mysqli_fetch_array($data)){?>
            <?php
            $kod = $d['KB'];
            $stk = mysqli_query($koneksi,"select sum(tq) as tq from detjual where kb = '$kod' and post=0");
            ($e = mysqli_fetch_array($stk))
            ?>
			<tr>
                <td><?php echo $d['KB'] ?></td>
				<td><?php echo $d['NB']; ?></td>
				<td><?php echo $d['B']; ?></td>
                <td> <div align="right"><?php echo number_format($d['HJ1']); ?> </div> </td>
                <td> <div align="center"><?php echo number_format($d['I']); ?> </div> </td>
				<td> <div align="right"><?php echo number_format($d['HJ2']); ?> </div> </td>
				<td><div align="center"><?php echo number_format($d['STOK']-$e['tq']); ?> </div>
				</td>
			</tr>
			<?php
		}
		?>
<?php
?>
    </div>
        </table>
</body>
</html>