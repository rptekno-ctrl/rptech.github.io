<?php
include 'koneksi.php';

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM barang
     ORDER BY NB ASC
     LIMIT 100"
);

while($d = mysqli_fetch_assoc($query)){

    $stok = $d['STOK'];

    if($stok <= 5){
        $badge = "danger";
    }elseif($stok <= 20){
        $badge = "warning";
    }else{
        $badge = "success";
    }

    echo "
    <tr class='align-middle'>

        <td>
            <span class='fw-bold text-primary'>
                {$d['KB']}
            </span>
        </td>

        <td>
            <div class='fw-semibold'>
                {$d['NB']}
            </div>
        </td>

        <td>
            <span class='badge bg-secondary'>
                {$d['B']}
            </span>
        </td>

        <td class='text-end fw-bold text-success'>
            Rp ".number_format($d['HJ2'],0,',','.')."
        </td>

        <td class='text-center'>
            <span class='badge bg-{$badge}'>
                ".number_format($stok)."
            </span>
        </td>

        <td class='text-center'>

            <a href='edit.php?KB={$d['KB']}'
               class='btn btn-warning btn-sm me-1'>
               ✏ Edit
            </a>

            <a href='hapus.php?KB={$d['KB']}'
               class='btn btn-danger btn-sm'
               onclick=\"return confirm('Yakin hapus data?')\">
               🗑 Hapus
            </a>

        </td>

    </tr>";
}
?>