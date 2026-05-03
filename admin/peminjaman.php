<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

.wrapper{display:flex;}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:white;
    padding:20px;
    border-right:1px solid #eee;
}

.logo{
    font-weight:700;
    font-size:20px;
    color:#2563eb;
    margin-bottom:30px;
}

.menu a{
    display:block;
    padding:12px;
    border-radius:8px;
    text-decoration:none;
    color:#555;
    margin-bottom:8px;
}

.menu a.active,
.menu a:hover{
    background:#2563eb;
    color:white;
}

/* CONTENT */
.content{
    flex:1;
    padding:30px;
}

.title{
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
}

/* TABLE */
.table{
    background:white;
    border-radius:12px;
    overflow:hidden;
}
</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">📚 Admin Panel</div>

    <div class="menu">
        <a href="index.php">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="kategori.php">Kategori</a>
        <a href="peminjaman.php" class="active">Peminjaman</a>
        <a href="logout.php">Keluar</a>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

<div class="title">Data Peminjaman</div>

<table class="table table-bordered table-hover">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Judul Buku</th>
    <th>Nama Peminjam</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
$data = mysqli_query($conn,"
    SELECT p.*, b.judul 
    FROM peminjaman p
    JOIN books b ON p.id_buku = b.id
    ORDER BY p.id DESC
");

while($d = mysqli_fetch_array($data)){
?>

<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['judul'] ?></td>
    <td><?= $d['nama_peminjam'] ?></td>
    <td><?= $d['tanggal_pinjam'] ?></td>

    <td>
        <?php if($d['status']=='kembali'){ ?>
            <span class="badge bg-success">Dikembalikan</span>
        <?php } else { ?>
            <span class="badge bg-danger">Dipinjam</span>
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