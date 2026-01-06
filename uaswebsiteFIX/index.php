<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Website Bisnis Digital</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        body{
            background-color:#faebd7;
            margin:0;
            font-family: Arial, sans-serif;
        }
    
        /* NOTIFIKASI */
        .notif{
            max-width:500px;
            margin:20px auto;
            padding:14px 18px;
            border-radius:10px;
            display:flex;
            align-items:center;
            gap:10px;
            font-size:15px;
            animation: slideFade .6s ease;
        }
        .notif .icon{font-size:22px}

        .success{
            background:#d4edda;
            color:#155724;
            border-left:6px solid #28a745;
        }
        .danger{
            background:#f8d7da;
            color:#721c24;
            border-left:6px solid #dc3545;
        }
        .info{
            background:#d1ecf1;
            color:#0c5460;
            border-left:6px solid #17a2b8;
        }

        @keyframes slideFade{
            from{opacity:0;transform:translateY(-20px)}
            to{opacity:1;transform:translateY(0)}
        }
    </style>
</head>

<body>

<h1 style="text-align:center;">S'BAGS</h1>

<!-- ================= NOTIFIKASI LOGIN / LOGOUT ================= -->
<?php if (isset($_SESSION['notif'])): ?>
    <div class="notif <?= $_SESSION['notif_type']; ?>">
        <span class="icon">
            <?php
                if ($_SESSION['notif_type'] === "success") echo "✅";
                elseif ($_SESSION['notif_type'] === "danger") echo "❌";
                else echo "🚪";
            ?>
        </span>
        <?= $_SESSION['notif']; ?>
    </div>
<?php
    unset($_SESSION['notif'], $_SESSION['notif_type']);
endif;
?>

<div style="background-color:#FC8EAC; padding:15px; text-align:center;">
    <a href="index.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Home</a> |
    <a href="produk.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Produk</a> |
    <a href="profil_perusahaan.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Profil Perusahaan</a> |
    <a href="alamat.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Lokasi</a> |
    <a href="index2.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Login</a>
</div>

<br>

<!-- AUDIO AUTOPLAY -->
<audio autoplay loop>
    <source src="assets/audio/musik.mp4" type="audio/mpeg">
</audio>

<div style="text-align:center;">
    <img src="assets/img/logo.jpeg" width="35%" height="auto" alt="Logo">
</div>

<br><pre>
<div style="text-align:center;">
<img src="assets/img/katalog.png" width="30%" height="auto">        <img src="assets/img/katalog 2.png" width="30%" height="auto">


<img src="assets/img/produk sbags.png" width="30%" height="auto"
</div></pre>

<script>
    /* AUTO HILANG NOTIFIKASI */
    setTimeout(() => {
        const n = document.querySelector('.notif');
        if (n) {
            n.style.opacity = "0";
            setTimeout(() => n.remove(), 500);
        }
    }, 3000);
</script>

</body>
</html>
