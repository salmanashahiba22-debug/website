<?php
include "layout.php";
include "../config/koneksi.php";
?>

<h2>Dashboard</h2>

<?php
$jml_produk = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM produk"));
?>

<div style="display:flex;gap:20px;margin-top:20px">
    <div style="background:#fff;padding:20px;border-radius:10px">
        <h3>Total Produk</h3>
        <p style="font-size:28px;color:#d78195"><?php echo $jml_produk; ?></p>
    </div>
</div>

</div><!-- content -->
</div><!-- wrapper -->

<div class="footer">© <?php echo date("Y"); ?> S'bags</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('hide');
}
</script>
</body>
</html>
