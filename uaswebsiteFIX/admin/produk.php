<?php
include "../config/koneksi.php";
include "layout.php";

/* =========================
   SIMPAN DATA
   ========================= */
if (isset($_POST['simpan'])) {

    $nama      = $_POST['nama'];
    $harga     = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambar    = $_FILES['gambar']['name'];

    move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/".$gambar);

    mysqli_query($koneksi,
        "INSERT INTO produk (nama_produk, harga, deskripsi, gambar)
         VALUES ('$nama','$harga','$deskripsi','$gambar')"
    );

    $_SESSION['notif'] = "Produk berhasil ditambahkan!";
    $_SESSION['notif_type'] = "success";

    header("Location: produk.php");
    exit;
}

/* =========================
   HAPUS DATA
   ========================= */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk='$id'");

    $_SESSION['notif'] = "Produk berhasil dihapus!";
    $_SESSION['notif_type'] = "danger";

    header("Location: produk.php");
    exit;
}

/* =========================
   EDIT DATA (AMBIL)
   ========================= */
$edit = false;
$dataEdit = [];

if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $q = mysqli_query($koneksi,
        "SELECT * FROM produk WHERE id_produk='$id'"
    );
    $dataEdit = mysqli_fetch_assoc($q);
}

/* =========================
   UPDATE DATA
   ========================= */
if (isset($_POST['update'])) {

    $id        = $_POST['id_produk'];
    $nama      = $_POST['nama'];
    $harga     = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/".$gambar);

        mysqli_query($koneksi,
            "UPDATE produk SET
             nama_produk='$nama',
             harga='$harga',
             deskripsi='$deskripsi',
             gambar='$gambar'
             WHERE id_produk='$id'"
        );
    } else {
        mysqli_query($koneksi,
            "UPDATE produk SET
             nama_produk='$nama',
             harga='$harga',
             deskripsi='$deskripsi'
             WHERE id_produk='$id'"
        );
    }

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
<title>Manajemen Produk</title>

<style>
.container{
    max-width:1100px;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
}
h2{color:#d78195}

/* NOTIF */
.notif{
    padding:15px 20px;
    border-radius:10px;
    margin:15px 0;
    display:flex;
    align-items:center;
    gap:10px;
    animation: slideFade .6s ease;
}
.notif .icon{font-size:22px}
.success{background:#d4edda;color:#155724;border-left:6px solid #28a745}
.info{background:#d1ecf1;color:#0c5460;border-left:6px solid #17a2b8}
.danger{background:#f8d7da;color:#721c24;border-left:6px solid #dc3545}

@keyframes slideFade{
    from{opacity:0;transform:translateY(-20px)}
    to{opacity:1;transform:translateY(0)}
}

/* FORM */
.form-group{margin-bottom:15px}
label{font-weight:bold}
input,textarea{
    width:100%;
    padding:10px;
    border-radius:6px;
    border:1px solid #ccc
}
.btn{
    padding:8px 14px;
    border-radius:6px;
    text-decoration:none;
    color:#fff;
}
.btn-primary{background:#d78195}
.btn-warning{background:#f0ad4e}
.btn-danger{background:#d9534f}
.btn-secondary{background:#777}

/* TABLE */
table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse
}
th{
    background:#faebd7
}
th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center
}
</style>
</head>

<body>
<div class="container">

<h2>Manajemen Produk</h2>

<!-- NOTIFIKASI -->
<?php if (isset($_SESSION['notif'])) { ?>
<div class="notif <?= $_SESSION['notif_type']; ?>">
    <span class="icon">
        <?php
        if($_SESSION['notif_type']=="success") echo "🎉";
        elseif($_SESSION['notif_type']=="info") echo "✅";
        else echo "🗑️";
        ?>
    </span>
    <?= $_SESSION['notif']; ?>
</div>
<?php
unset($_SESSION['notif']);
unset($_SESSION['notif_type']);
} ?>

<!-- FORM -->
<form method="post" enctype="multipart/form-data">

<?php if($edit){ ?>
<input type="hidden" name="id_produk" value="<?= $dataEdit['id_produk']; ?>">
<?php } ?>

<div class="form-group">
<label>Nama Produk</label>
<input type="text" name="nama" required
value="<?= $edit ? $dataEdit['nama_produk'] : '' ?>">
</div>

<div class="form-group">
<label>Harga</label>
<input type="number" name="harga" required
value="<?= $edit ? $dataEdit['harga'] : '' ?>">
</div>

<div class="form-group">
<label>Deskripsi</label>
<textarea name="deskripsi" required><?= $edit ? $dataEdit['deskripsi'] : '' ?></textarea>
</div>

<div class="form-group">
<label>Gambar</label>
<input type="file" name="gambar" <?= !$edit ? 'required' : '' ?>>
</div>

<?php if($edit){ ?>
<button class="btn btn-warning" name="update">Update</button>
<a href="produk.php" class="btn btn-secondary">Batal</a>
<?php } else { ?>
<button class="btn btn-primary" name="simpan">Simpan</button>
<?php } ?>

</form>

<table>
<tr>
<th>No</th><th>Nama</th><th>Harga</th><th>Gambar</th><th>Aksi</th>
</tr>

<?php
$no=1;
$data=mysqli_query($koneksi,"SELECT * FROM produk");
while($d=mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama_produk'] ?></td>
<td>Rp <?= number_format($d['harga']) ?></td>
<td><img src="../assets/img/<?= $d['gambar'] ?>" width="70"></td>
<td>
<a class="btn btn-warning" href="?edit=<?= $d['id_produk'] ?>">Edit</a>
<a class="btn btn-danger"
   href="?hapus=<?= $d['id_produk'] ?>"
   onclick="return confirm('Hapus produk ini?')">Hapus</a>
</td>
</tr>
<?php } ?>
</table>

</div>

<script>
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
