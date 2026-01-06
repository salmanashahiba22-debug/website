<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin S'bags</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f4f4;
}

/* HEADER DENGAN GIF */
.header{
    display:flex;
    align-items:center;
    gap:14px;
    padding:16px 24px;
    box-shadow:0 2px 6px rgba(0,0,0,.15);

    /* PATH ABSOLUT (PALING AMAN) */
    background-image:url("../assets/giff.gif");
    background-size:cover;
    background-position:center;
}

/* tombol sidebar */
.toggle{
    font-size:22px;
    cursor:pointer;
    color:#fff;
}

/* teks admin di atas gif */
.header-card{
    background:rgba(255,255,255,0.85);
    padding:8px 18px;
    border-radius:10px;
    font-weight:bold;
    color:#d78195;
}

/* layout */
.wrapper{
    display:flex;
    min-height:calc(100vh - 96px);
}
.sidebar{
    width:220px;
    background:#d78195;
    color:#fff;
    padding:20px;
    transition:.3s;
}
.sidebar.hide{
    width:0;
    padding:0;
    overflow:hidden;
}
.sidebar a{
    display:block;
    background:#faebd7;
    color:#333;
    padding:10px;
    border-radius:6px;
    margin-bottom:10px;
    text-decoration:none;
}
.sidebar a:hover{
    background:#fff;
}
.content{
    flex:1;
    padding:30px;
}
.footer{
    background:#d78195;
    color:#fff;
    text-align:center;
    padding:10px;
}
</style>
</head>
<body>

<div class="header">
    <span class="toggle" onclick="toggleSidebar()">☰</span>
    <div class="header-card">Admin S'bags</div>
</div>

<div class="wrapper">
    <div class="sidebar" id="sidebar">
        <a href="home.php">Dashboard</a>
        <a href="produk.php">Manajemen Produk</a>
        <a href="galeri.php">Galeri</a>
        <a href="profil.php">Profil</a>
        <a href="kontak.php">Kontak</a>
        <a href="../logout.php" onclick="return confirm('Logout?')">Logout</a>
    </div>

    <div class="content">
