<?php
include "../config/koneksi.php";
?>

<h2>Data Pesanan Customer</h2>

<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Produk</th>
    <th>Nama Pemesan</th>
    <th>Jumlah</th>
    <th>Total</th>
    <th>Tanggal</th>
</tr>

<?php
$no=1;
$data = mysqli_query($koneksi,
    "SELECT pesanan.*, produk.nama_produk
     FROM pesanan
     JOIN produk ON pesanan.id_produk = produk.id"
);
while ($p = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $p['nama_produk'] ?></td>
    <td><?= $p['nama_pemesan'] ?></td>
    <td><?= $p['jumlah'] ?></td>
    <td><?= number_format($p['total_harga']) ?></td>
    <td><?= $p['tanggal'] ?></td>
</tr>
<?php } ?>
</table>
