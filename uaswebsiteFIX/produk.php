<?php
include "config/koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Produk</title>
</head>

<body bgcolor="#faebd7">

<h1 style="text-align:center;">S'BAGS</h1>

<div style="background-color:#FC8EAC; padding:15px; text-align:center;">
    <a href="index.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Home</a> |
    <a href="produk.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Produk</a> |
    <a href="profil_perusahaan.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Profil Perusahaan</a> |
    <a href="alamat.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Lokasi</a> |
    <a href="index2.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Login</a>
</div>

<!-- AUDIO AUTOPLAY -->
<audio autoplay loop>
    <source src="assets/audio/musik.mp4" type="audio/mpeg">
</audio>

<h1 align="center">Koleksi Tas S'bags</h1>

<center>
<?php
$data = mysqli_query($koneksi, "SELECT * FROM produk");
while ($p = mysqli_fetch_assoc($data)) {
?>
    <div style="border:1px solid #ccc; width:300px; margin:15px; padding:10px; display:inline-block;">
        <img src="assets/img/<?php echo $p['gambar']; ?>" width="250"><br>
        <b><?php echo $p['nama_produk']; ?></b><br>
        Rp <?php echo number_format($p['harga']); ?><br>
        <small><?php echo $p['deskripsi']; ?></small>

       <form method="post" action="simpan_pesanan.php">
    <input type="hidden" name="id_produk" value="<?php echo $p['id_produk']; ?>">
    <input type="hidden" name="harga" value="<?php echo $p['harga']; ?>">

    <br>
    <label>Nama Pemesan</label><br>
    <input type="text" name="nama_pemesan" required><br><br>

    <label>Jumlah Pesanan</label><br>
    <input type="number" name="jumlah_pesanan" min="1" required><br><br>

    <button type="submit">Pesan</button>
</form>

    </div>
<?php } ?>
</center>

</body>
</html>
