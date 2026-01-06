<?php
session_start();
include "../config/koneksi.php";

/* VALIDASI ID */
if (!isset($_GET['id_produk'])) {
    header("Location: produk.php");
    exit;
}

$id_produk = $_GET['id_produk'];

/* AMBIL DATA PRODUK */
$data = mysqli_query(
    $koneksi,
    "SELECT * FROM produk WHERE id_produk='$id_produk'"
);
$d = mysqli_fetch_assoc($data);

if (!$d) {
    header("Location: produk.php");
    exit;
}

/* =========================
   UPDATE DATA (EDIT)
   ========================= */
if (isset($_POST['update'])) {

    $nama      = $_POST['nama'];
    $harga     = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    if (!empty($_FILES['gambar']['name'])) {

        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../assets/img/" . $gambar
        );

        mysqli_query(
            $koneksi,
            "UPDATE produk SET
             nama_produk='$nama',
             harga='$harga',
             deskripsi='$deskripsi',
             gambar='$gambar'
             WHERE id_produk='$id_produk'"
        );

    } else {

        mysqli_query(
            $koneksi,
            "UPDATE produk SET
             nama_produk='$nama',
             harga='$harga',
             deskripsi='$deskripsi'
             WHERE id_produk='$id_produk'"
        );
    }

    /* NOTIFIKASI EDIT BERHASIL */
    $_SESSION['notif'] = "Produk berhasil diperbarui!";
    $_SESSION['notif_type'] = "info";

    header("Location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>

<style>
body{
    font-family:Arial, sans-serif;
    background:#faebd7;
}
.card{
    width:450px;
    margin:50px auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
}
.card h2{
    text-align:center;
    color:#d78195;
}
label{
    font-weight:bold;
}
input, textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
}
textarea{
    resize:none;
    height:80px;
}
.preview{
    text-align:center;
    margin-bottom:15px;
}
.preview img{
    width:120px;
    border-radius:8px;
    border:1px solid #ddd;
}
.btn{
    width:100%;
    padding:10px;
    background:#4CAF50;
    border:none;
    color:#fff;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
}
.btn:hover{
    background:#43a047;
}
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#555;
}
.back:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="card">
    <h2>Edit Produk</h2>

    <!-- PREVIEW GAMBAR -->
    <div class="preview">
        <img src="../assets/img/<?php echo $d['gambar']; ?>">
    </div>

    <form method="post" enctype="multipart/form-data">

        <label>Nama Produk</label>
        <input type="text" name="nama"
               value="<?php echo $d['nama_produk']; ?>" required>

        <label>Harga</label>
        <input type="number" name="harga"
               value="<?php echo $d['harga']; ?>" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required><?php echo $d['deskripsi']; ?></textarea>

        <label>Ganti Gambar (opsional)</label>
        <input type="file" name="gambar">

        <button type="submit" name="update" class="btn">
            Update Produk
        </button>
    </form>

    <a href="produk.php" class="back">← Kembali ke Data Produk</a>
</div>

</body>
</html>
