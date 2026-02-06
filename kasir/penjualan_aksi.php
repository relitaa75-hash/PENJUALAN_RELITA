<?php
include '../koneksi.php';
session_start();

$user_id  = $_SESSION['user_id'];
$tgl_jual = $_POST['tgl_jual'];

$id_barang = $_POST['id_barang'];
$jumlah    = $_POST['jumlah'];

$total_harga = 0;

// 🔹 HITUNG TOTAL HARGA
for ($i = 0; $i < count($id_barang); $i++) {
    if ($id_barang[$i] != "" && $jumlah[$i] > 0) {

        $q = mysqli_query($koneksi,
            "SELECT harga_jual FROM barang WHERE id_barang='$id_barang[$i]'"
        );
        $b = mysqli_fetch_assoc($q);

        $subtotal = $b['harga_jual'] * $jumlah[$i];
        $total_harga += $subtotal;
    }
}

// 🔹 SIMPAN KE TABEL PENJUALAN
mysqli_query($koneksi,"
    INSERT INTO penjualan (tgl_jual, total_harga, user_id)
    VALUES ('$tgl_jual', '$total_harga', '$user_id')
");

// 🔹 KURANGI STOK BARANG
for ($i = 0; $i < count($id_barang); $i++) {
    if ($id_barang[$i] != "" && $jumlah[$i] > 0) {

        mysqli_query($koneksi,"
            UPDATE barang 
            SET stok = stok - $jumlah[$i]
            WHERE id_barang = '$id_barang[$i]'
        ");
    }
}

header("location:penjualan.php");