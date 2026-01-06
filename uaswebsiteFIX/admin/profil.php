<?php
// ikut layout admin
include "layout.php";
?>

<h2>About Me</h2>

<div style="
    background:#fff;
    padding:25px;
    border-radius:12px;
    max-width:900px;
    margin:auto;
    line-height:1.8;
">

    <!-- Logo -->
    <div style="text-align:center;">
        <img src="../assets/img/logo.jpeg"
             width="250"
             alt="Logo S'bags"
             style="margin-bottom:20px;">
    </div>

    <!-- Deskripsi Usaha -->
    <p>
        <strong>S'bags</strong> adalah usaha yang saya dirikan dengan bantuan keluarga saya.
        Tanpa dukungan dan kepercayaan dari mereka, S'bags tentu tidak akan berkembang
        seperti sekarang.
    </p>

    <p>
        Saya adalah <strong>Salmana Shahiba Prasetyo</strong>, mahasiswi semester 3
        (menuju semester 4) Universitas Ma'soem, Program Studi
        <strong>Bisnis Digital</strong>.
        Program studi ini saya pilih karena sangat relevan dengan bisnis yang sedang
        saya jalankan, khususnya dalam pengelolaan dan pengembangan bisnis berbasis digital.
    </p>

    <p>
        Melalui perkuliahan ini, saya berharap dapat mengembangkan kemampuan di bidang
        teknologi dan bisnis digital. Beberapa ilmu yang saya pelajari telah saya terapkan,
        salah satunya melalui pembuatan website ini agar pelanggan dapat melakukan pembelian
        tidak hanya melalui e-commerce, tetapi juga melalui website resmi S'bags.
    </p>

    <!-- Foto Pemilik -->
    <div style="text-align:center;margin-top:30px;">
        <img src="../assets/img/foto.jpg"
             width="250"
             alt="Foto Pemilik"
             style="border-radius:12px;">
    </div>

    <!-- Data Diri -->
    <div style="
        margin-top:20px;
        max-width:500px;
        margin-left:auto;
        margin-right:auto;
        background:#f9f9f9;
        padding:20px;
        border-radius:10px;
    ">
        <h3 style="text-align:center;margin-bottom:15px;">Data Diri</h3>

        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <td style="font-weight:bold; width:35%;">Nama</td>
                <td>: Salmana Shahiba Prasetyo</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">NIM</td>
                <td>: 242511007</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">Program Studi</td>
                <td>: Bisnis Digital</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">Kelas</td>
                <td>: A / 3R</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">Fakultas</td>
                <td>: Fakultas Komputer</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">Universitas</td>
                <td>: Universitas Ma'soem</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">Mata Kuliah</td>
                <td>: Pemrograman Web</td>
            </tr>
        </table>
    </div>

</div>

</div><!-- end content -->
</div><!-- end wrapper -->

<!-- Footer -->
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
