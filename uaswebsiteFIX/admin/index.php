<?php
include "../layout.php";
include "../../config/koneksi.php";
?>

<h2>Manajemen Produk</h2>

<a href="tambah.php"
   style="display:inline-block;background:#d78195;color:#fff;
          padding:10px 15px;border-radius:8px;text-decoration:none">
+ Tambah Produk</a>

<table style="width:100%;margin-top:15px;background:#fff;
              border-collapse:collapse;border-radius:10px;overflow:hidden">
<tr style="background:#faebd7">
  <th>No</th><th>Nama</th><th>Harga</th><th>Gambar</th><th>Aksi</th>
</tr>

<?php
$no=1;
$q=mysqli_query($koneksi,"SELECT * FROM produk");
while($d=mysqli_fetch_assoc($q)){
?>
<tr style="text-align:center">
  <td><?php echo $no++; ?></td>
  <td><?php echo $d['nama_produk']; ?></td>
  <td>Rp <?php echo number_format($d['harga']); ?></td>
  <td><img src="../../assets/img/<?php echo $d['gambar']; ?>" width="60"></td>
  <td>
    <a href="edit.php?id_produk=<?php echo $d['id_produk']; ?>">Edit</a> |
    <a href="hapus.php?id_produk=<?php echo $d['id_produk']; ?>"
       onclick="return confirm('Hapus?')">Hapus</a>
  </td>
</tr>
<?php } ?>
</table>

</div></div>
<div class="footer">© <?php echo date("Y"); ?> S'bags</div>
<script>
function toggleSidebar(){
  document.getElementById('sidebar').classList.toggle('hide');
}
</script>
</body></html>
