<?php
include "../../config/koneksi.php";

if (isset($_POST['simpan'])) {

    $nama      = $_POST['nama'];
    $harga     = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambar    = $_FILES['gambar']['name'];

    move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        "../../assets/img/" . $gambar
    );

    mysqli_query(
        $koneksi,
        "INSERT INTO produk (nama_produk, harga, deskripsi, gambar)
         VALUES ('$nama','$harga','$deskripsi','$gambar')"
    );

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>

    <!-- STYLE INTERNAL (AMAN UNTUK UAS) -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #faebd7;
        }

        .card {
            width: 450px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .card h2 {
            text-align: center;
            color: #d78195;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input[type=text],
        input[type=number],
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            resize: none;
            height: 80px;
        }

        input[type=file] {
            margin-bottom: 15px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background-color: #d78195;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #c56f82;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #555;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Tambah Produk</h2>

    <form method="post" enctype="multipart/form-data">

        <label>Nama Produk</label>
        <input type="text" name="nama" placeholder="Masukkan nama produk" required>

        <label>Harga</label>
        <input type="number" name="harga" placeholder="Masukkan harga" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" placeholder="Masukkan deskripsi produk" required></textarea>

        <label>Gambar Produk</label>
        <input type="file" name="gambar" required>

        <button type="submit" name="simpan" class="btn">
            Simpan Produk
        </button>
    </form>

    <a href="index.php" class="back">← Kembali ke Data Produk</a>
</div>

</body>
</html>
