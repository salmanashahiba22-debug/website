<?php
include '../auth.php';
include '../header.php';
?>

<style>
    .admin-wrapper{
        min-height:70vh;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .admin-card{
        background:#ffffff;
        padding:30px 40px;
        border-radius:12px;
        box-shadow:0 8px 20px rgba(0,0,0,0.1);
        max-width:420px;
        width:100%;
        text-align:center;
    }

    .admin-card h2{
        margin-bottom:15px;
        color:#333;
    }

    .admin-card p{
        color:#555;
        font-size:15px;
        line-height:1.6;
    }

    .admin-card strong{
        color:#FC8EAC;
    }

    .admin-actions{
        margin-top:25px;
    }

    .admin-actions a{
        display:inline-block;
        margin:5px;
        padding:10px 18px;
        border-radius:25px;
        text-decoration:none;
        font-size:14px;
        transition:.3s;
    }

    .btn-next{
        background:#FC8EAC;
        color:#fff;
    }

    .btn-next:hover{
        background:#f7729b;
    }

    .btn-logout{
        background:#dc3545;
        color:#fff;
    }

    .btn-logout:hover{
        background:#b52a37;
    }
</style>

<div class="admin-wrapper">
    <div class="admin-card">
        <h2>Halaman Admin</h2>

        <p>
            Selamat datang,<br>
            <strong><?php echo $_SESSION['username']; ?></strong><br>
            Anda berhasil login ke sistem.
        </p>

        <div class="admin-actions">
            <a href="index3.php" class="btn-next">Next Page</a>
            <a href="../logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
