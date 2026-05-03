<?php
include '../koneksi.php';

// PROSES TAMBAH
if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];

    mysqli_query($conn,"INSERT INTO books VALUES(
        NULL,
        '$judul',
        '$penulis',
        '$kategori',
        '',
        'tersedia',
        '$stok'
    )");

    header("location:buku.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{margin:0;background:#f4f6f9;font-family:'Segoe UI';}
.wrapper{display:flex;}
.sidebar{width:240px;height:100vh;background:white;padding:20px;border-right:1px solid #eee;}
.logo{font-weight:700;font-size:20px;color:#2563eb;margin-bottom:30px;}
.menu a{display:block;padding:12px;border-radius:8px;text-decoration:none;color:#555;margin-bottom:8px;}
.menu a.active,.menu a:hover{background:#2563eb;color:white;}
.content{flex:1;padding:30px;}
.card-box{background:white;padding:20px;border-radius:12px;margin-bottom:20px;}
</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">📚 Admin</div>
    <div class="menu">
        <a href="index.php">Dashboard</a>
        <a href="buku.php" class="active">Data Buku</a>
        <a href="kategori.php">Kategori</a>
        <a href="peminjaman.php">Peminjaman</a>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

<h4>Data Buku</h4>

<!-- FORM TAMBAH -->
<div class="card-box">
<form method="POST">
    <div class="row">
        <div class="col">
            <input type="text" name="judul" class="form-control" placeholder="Judul Buku" required>
        </div>
        <div class="col">
            <input type="text" name="penulis" class="form-control" placeholder="Penulis" required>
        </div>
        <div class="col">
            <input type="text" name="kategori" class="form-control" placeholder="Kategori">
        </div>
        <div class="col">
            <input type="number" name="stok" class="form-control" placeholder="Stok" required>
        </div>
        <div class="col">
            <button type="submit" name="simpan" class="btn btn-primary">Tambah</button>
        </div>
    </div>
</form>
</div>

<!-- TABEL -->
<table class="table table-bordered bg-white">
<thead>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

<?php
$no=1;
$data = mysqli_query($conn,"SELECT * FROM books");

while($d = mysqli_fetch_array($data)){
?>

<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['judul'] ?></td>
    <td><?= $d['penulis'] ?></td>
    <td><?= $d['kategori'] ?></td>
    <td><?= $d['stok'] ?></td>

    <td>
        <?php if($d['stok'] > 0){ ?>
            <span class="badge bg-success">Tersedia</span>
        <?php } else { ?>
            <span class="badge bg-danger">Habis</span>
        <?php } ?>
    </td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</body>
</html>