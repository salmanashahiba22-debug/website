<?php
// ikut layout admin (header + sidebar)
include "layout.php";
?>

<h2>Galeri Produk S'bags</h2>

<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
    margin-top:20px;
">

<?php
$galeri = [
    // tipe, file, judul, deskripsi
    ["img", "hand bag 1.jpeg", "CLAURA S'BAGS", "Tas simple cocok untuk acara formal, dan segala aktivitas."],
    ["img", "shoulder bag 1.jpeg", "LUNA S'BAGS", "Tas modern dengan desain minimalis."],
    ["img", "slingbag 1.jpeg", "MODERN S'BAGS", "Tas yang kecil, tetapi cukupuntuk membawa barang-barangmu."],
    ["img", "shoulder bag 2.jpeg", "BELLA S'BAGS", "Tas bahu untuk menemani hari-harimu."],
    ["img", "shoulder bag 3.jpeg", "AMA S'BAGS", "Tas ekslusif dengan bahan premium dan nyaman dipakai, sehingga tidak menyakiti bahu."],
    ["img", "slingbag 2.jpeg", "CHICC S'BAGS", "Tas praktis dengan desainnya yang stylish dan fungsional."],
    ["img", "slingbag 3.jpeg", "PUTS S'BAGS", "Tas kecil dengan tali panjang yang diselempangkan, praktis dan ringan."],

    // VIDEO
    ["video", "vid katalog.mp4", "Video Promosi S'bags", "Video promosi koleksi tas S'bags terbaru."]
];

foreach ($galeri as $g) {
?>
    <div style="
        background:#fff;
        border-radius:12px;
        padding:15px;
        box-shadow:0 4px 8px rgba(0,0,0,0.1);
        text-align:center;
    ">

        <?php if ($g[0] === "img") { ?>
            <img src="../assets/img/<?php echo $g[1]; ?>"
                 style="width:100%; height:200px; object-fit:cover; border-radius:10px;">
        <?php } else { ?>
            <video controls
                   style="width:100%; height:200px; object-fit:cover; border-radius:10px;">
                <source src="../assets/video/<?php echo $g[1]; ?>" type="video/mp4">
                Browser Anda tidak mendukung video.
            </video>
        <?php } ?>

        <h4 style="margin:10px 0 5px;"><?php echo $g[2]; ?></h4>
        <p style="font-size:14px;color:#555;"><?php echo $g[3]; ?></p>
    </div>
<?php } ?>

</div>

</div><!-- end content -->
</div><!-- end wrapper -->

<div class="footer">
    © <?php echo date("Y"); ?> S'bags
</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('hide');
}
</script>
</body>
</html>
