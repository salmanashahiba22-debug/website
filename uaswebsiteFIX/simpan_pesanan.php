<?php
include "config/koneksi.php";

$id_produk = $_POST['id_produk'];
$nama      = $_POST['nama'];
$jumlah    = $_POST['jumlah'];
$harga     = $_POST['harga'];

$total = $jumlah * $harga;

mysqli_query($koneksi,
    "INSERT INTO pesanan (id_produk, nama_pemesan, jumlah, total_harga)
     VALUES ('$id_produk','$nama','$jumlah','$total')"
);

echo "<script>alert('Pesanan berhasil disimpan');window.location='produk.php';</script>";
?>
