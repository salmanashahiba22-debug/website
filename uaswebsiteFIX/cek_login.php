<?php
session_start();
include 'config/koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM admin WHERE username='$username' LIMIT 1"
);
$data = mysqli_fetch_assoc($query);

/* =========================
   LOGIN BERHASIL
   ========================= */
if ($data && $password === $data['password']) {

    $_SESSION['username'] = $data['username'];
    $_SESSION['status']   = "login";

    // LANGSUNG REDIRECT TANPA NOTIFIKASI
    header("Location: admin/home.php");
    exit;

/* =========================
   LOGIN GAGAL
   ========================= */
} else {

    // LANGSUNG KEMBALI KE LOGIN TANPA NOTIFIKASI
    header("Location: index.php");
    exit;
}
