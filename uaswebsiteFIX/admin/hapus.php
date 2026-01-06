<?php
include "../../config/koneksi.php";

$id_produk = $_GET['id_produk'];

/* JIKA USER MENEKAN TOMBOL HAPUS */
if (isset($_POST['hapus'])) {

    mysqli_query(
        $koneksi,
        "DELETE FROM produk WHERE id_produk='$id_produk'"
    );

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #faebd7;
        }

        .card {
            width: 420px;
            margin: 100px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            text-align: center;
        }

        .card h2 {
            color: #f44336;
            margin-bottom: 10px;
        }

        .card p {
            color: #555;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-danger {
            background-color: #f44336;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #d32f2f;
        }

        .btn-cancel {
            background-color: #ccc;
            color: #333;
            margin-left: 10px;
        }

        .btn-cancel:hover {
            background-color: #b0b0b0;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Hapus Produk</h2>
    <p>Apakah Anda yakin ingin menghapus produk ini?</p>

    <form method="post" style="display:inline;">
        <button type="submit" name="hapus" class="btn btn-danger">
            Ya, Hapus
        </button>
    </form>

    <a href="index.php">
        <button class="btn btn-cancel">
            Batal
        </button>
    </a>
</div>

</body>
</html>
