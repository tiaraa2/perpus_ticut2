<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Koleksi Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{background:#f6f8fb;font-family:'Segoe UI',sans-serif;}

        .navbar{
    background:white;
    padding:15px 60px; /* ini yang bikin sama */
    box-shadow:0 6px 25px rgba(0,0,0,0.05);
        }

        .logo{
            font-weight:700;
            font-size:24px; /* tadinya 20px */
            color:#2563eb;
            text-decoration:none;
        }

            .nav-link{
            color:#555 !important;
            font-size:16px; /* tadinya 14px */
            text-decoration:none;
        }

        .nav-menu{
            display:flex;
            gap:30px; /* biar lebih lega */
        }

            .nav-link.active{
            color:#2563eb !important;
            font-weight:600;
        }

        .search-wrapper{
            display:flex;
            justify-content:center;
            margin-top:20px;
        }

        .search-box{
            display:flex;
            align-items:center;
            background:white;
            border-radius:50px;
            padding:12px 18px;
            width:70%;
        }

        .search-box input{
            border:none;
            flex:1;
            outline:none;
        }

        .btn-search{
            background:#2563eb;
            color:white;
            border:none;
            border-radius:50px;
            padding:7px 18px;
        }

        .sidebar{
            background:white;
            padding:20px;
            border-radius:18px;
        }

        .filter-item{
            display:flex;
            align-items:center;
            gap:10px;
            padding:6px 0;
            text-decoration:none;
        }

        .check-box{
            width:16px;
            height:16px;
            border:2px solid #ccc;
            border-radius:4px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:11px;
        }

        .active .check-box{
            background:#2563eb;
            color:white;
            border-color:#2563eb;
        }

        .active span{
            color:#2563eb;
            font-weight:600;
        }

        .top-bar{
            background:white;
            padding:12px 18px;
            border-radius:12px;
            margin-bottom:15px;
        }

        .book-card{
            background:white;
            border-radius:14px;
            border:1px solid #eee;
        }

        .book-img{
            width:100%;
            height:240px;
            object-fit:cover;
        }

        .book-body{padding:10px;}

        .badge{
            font-size:10px;
            padding:3px 8px;
            border-radius:50px;
        }

        .badge-success{background:#dcfce7;color:#166534;}
        .badge-danger{background:#fee2e2;color:#991b1b;}
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- LOGO (LOGIN ADMIN HIDDEN) -->
        <a href="#" class="logo" ondblclick="window.location='admin/login.php'">
            📚 Perpus Digital
        </a>

        <div class="nav-menu">
            <a href="index.php" class="nav-link">Beranda</a>
            <a href="koleksi.php" class="nav-link active">Koleksi</a>
            <a href="kategori.php" class="nav-link">Kategori</a>
        </div>

    </div>
</nav>

<!-- SEARCH -->
<div class="search-wrapper">
    <form method="GET" class="search-box">
        <input type="text" name="cari" placeholder="Cari buku..." value="<?= $_GET['cari'] ?? '' ?>">
        <button class="btn-search">Cari</button>
    </form>
</div>

<div class="container mt-4">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-3">

<?php
$kategoriAktif = $_GET['kategori'] ?? '';
$statusAktif = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'terbaru';
?>

<div class="sidebar">

<b>Kategori</b>

<a href="koleksi.php" class="filter-item <?= ($kategoriAktif=='')?'active':'' ?>">
    <div class="check-box"><?= ($kategoriAktif=='')?'✔':'' ?></div>
    <span>Semua Kategori</span>
</a>

<?php
$kat = mysqli_query($conn,"SELECT DISTINCT kategori FROM books WHERE kategori IS NOT NULL AND kategori!=''");
while($k = mysqli_fetch_array($kat)){
?>
<a href="?kategori=<?= $k['kategori'] ?>" class="filter-item <?= ($kategoriAktif==$k['kategori'])?'active':'' ?>">
    <div class="check-box"><?= ($kategoriAktif==$k['kategori'])?'✔':'' ?></div>
    <span><?= $k['kategori'] ?></span>
</a>
<?php } ?>

<a href="?kategori=lainnya" class="filter-item <?= ($kategoriAktif=='lainnya')?'active':'' ?>">
    <div class="check-box"><?= ($kategoriAktif=='lainnya')?'✔':'' ?></div>
    <span>Lainnya</span>
</a>

<hr>

<b>Status</b>

<a href="?status=tersedia" class="filter-item <?= ($statusAktif=='tersedia')?'active':'' ?>">
    <div class="check-box"><?= ($statusAktif=='tersedia')?'✔':'' ?></div>
    <span>Tersedia</span>
</a>

<a href="?status=dipinjam" class="filter-item <?= ($statusAktif=='dipinjam')?'active':'' ?>">
    <div class="check-box"><?= ($statusAktif=='dipinjam')?'✔':'' ?></div>
    <span>Dipinjam</span>
</a>

</div>
</div>

<!-- CONTENT -->
<div class="col-md-9">

<?php
$cari = $_GET['cari'] ?? '';

$query = "SELECT * FROM books WHERE 1=1";

if($cari){
    $query .= " AND judul LIKE '%$cari%'";
}

if($kategoriAktif){
    if($kategoriAktif=='lainnya'){
        $query .= " AND (kategori IS NULL OR kategori='')";
    } else {
        $query .= " AND kategori='$kategoriAktif'";
    }
}

if($statusAktif){
    $query .= " AND status='$statusAktif'";
}

if($sort=='terbaru'){
    $query .= " ORDER BY id DESC";
}else{
    $query .= " ORDER BY id ASC";
}

$result = mysqli_query($conn,$query);
$jumlah = mysqli_num_rows($result);
?>

<!-- TOP -->
<div class="top-bar d-flex justify-content-between">

<div>
<b>Koleksi Buku</b><br>
<small>Menampilkan <?= $jumlah ?> buku</small>
</div>

<form method="GET">
<input type="hidden" name="cari" value="<?= $cari ?>">
<input type="hidden" name="kategori" value="<?= $kategoriAktif ?>">
<input type="hidden" name="status" value="<?= $statusAktif ?>">

<select name="sort" onchange="this.form.submit()" class="form-select">
<option value="terbaru" <?= ($sort=='terbaru')?'selected':'' ?>>Terbaru</option>
<option value="lama" <?= ($sort=='lama')?'selected':'' ?>>Terlama</option>
</select>
</form>

</div>

<!-- LIST -->
<div class="row g-3">

<?php while($d = mysqli_fetch_array($result)){ ?>

<div class="col-lg-3 col-md-4 col-6">
<div class="book-card">

<img src="assets/img/<?= $d['gambar'] ?>" class="book-img">

<div class="book-body">
<b><?= $d['judul'] ?></b><br>
<small><?= $d['penulis'] ?></small><br>

<?php if($d['status']=='tersedia'){ ?>
<span class="badge badge-success">Tersedia</span>
<?php } else { ?>
<span class="badge badge-danger">Dipinjam</span>
<?php } ?>

</div>

</div>
</div>

<?php } ?>

</div>

</div>
</div>
</div>

</body>
</html>