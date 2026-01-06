<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk Untuk Login</title>

    <style>
        body{
            font-family:Arial, sans-serif;
            background:#faebd7;
        }
        .login-card{
            width:380px;
            margin:80px auto;
            background:#fff;
            padding:25px;
            border-radius:12px;
            box-shadow:0 4px 10px rgba(0,0,0,0.15);
        }
        h2{
            text-align:center;
            color:#d78195;
        }

        /* NOTIFIKASI */
        .notif{
            padding:14px 18px;
            border-radius:10px;
            margin-bottom:15px;
            display:flex;
            align-items:center;
            gap:10px;
            font-size:14px;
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

        label{
            font-weight:bold;
        }
        input{
            width:100%;
            padding:10px;
            margin:8px 0 15px;
            border-radius:6px;
            border:1px solid #ccc;
        }
        button{
            width:100%;
            padding:10px;
            background:#d78195;
            color:#fff;
            border:none;
            border-radius:6px;
            font-size:15px;
            cursor:pointer;
        }
        button:hover{
            background:#c76a84;
        }
    </style>
</head>

<body>
<h1 style="text-align:center;">BISNIS DIGITAL</h1>

<div style="background-color:#FC8EAC; padding:15px; text-align:center;">
    <a href="index.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Home</a> |
    <a href="produk.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Produk</a> |
    <a href="profil_perusahaan.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Profil Perusahaan</a> |
    <a href="alamat.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Lokasi</a> |
    <a href="index2.php" style="color:#FFD1DC; font-size:20px; text-decoration:none;">Login</a>
</div>
<div class="login-card">
    <h2>Login Admin</h2>

    <!-- NOTIFIKASI LOGIN / LOGOUT -->
    <?php if (isset($_SESSION['notif'])) { ?>
        <div class="notif <?= $_SESSION['notif_type']; ?>">
            <span class="icon">
                <?php
                if ($_SESSION['notif_type']=="success") echo "✅";
                elseif ($_SESSION['notif_type']=="danger") echo "❌";
                else echo "🚪";
                ?>
            </span>
            <?= $_SESSION['notif']; ?>
        </div>
    <?php
    unset($_SESSION['notif']);
    unset($_SESSION['notif_type']);
    } ?>

    <form method="post" action="cek_login.php">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit">LOGIN</button>
    </form>
</div>

<script>
/* AUTO HILANG NOTIF */
setTimeout(()=>{
    const n=document.querySelector('.notif');
    if(n){
        n.style.opacity="0";
        setTimeout(()=>n.remove(),500);
    }
},3000);
</script>

</body>
</html>
