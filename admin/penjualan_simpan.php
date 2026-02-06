<?php
include '../koneksi.php';

$tgl_jual = $_POST['tgl_jual'];
$user_id  = $_POST['user_id'];

$id_barang = $_POST['id_barang'];
$jumlah    = $_POST['jumlah'];

$total_harga = 0;

/* LOOP BARANG */
for($i=0; $i<count($id_barang); $i++){

    if($id_barang[$i] != ""){

        $q = mysqli_query($koneksi,"
            SELECT harga_jual, stok 
            FROM barang 
            WHERE id_barang='$id_barang[$i]'
        ");
        $b = mysqli_fetch_assoc($q);

        $harga = $b['harga_jual'];
        $stok  = $b['stok'];

        // CEK STOK
        if($jumlah[$i] > $stok){
            die("Stok barang tidak cukup!");
        }

        $subtotal = $harga * $jumlah[$i];
        $total_harga += $subtotal;

        // KURANGI STOK
        mysqli_query($koneksi,"
            UPDATE barang 
            SET stok = stok - $jumlah[$i]
            WHERE id_barang='$id_barang[$i]'
        ");
    }
}

/* SIMPAN PENJUALAN */
mysqli_query($koneksi,"
    INSERT INTO penjualan (tgl_jual, user_id, total_harga)
    VALUES ('$tgl_jual','$user_id','$total_harga')
");

header("location:penjualan.php");
?>