<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include '../koneksi.php';

// AUTO TAMBAH KOLOM GAMBAR (biar ga perlu phpMyAdmin)
$cek = mysqli_query($conn, "SHOW COLUMNS FROM books LIKE 'gambar'");
if(mysqli_num_rows($cek) == 0){
    mysqli_query($conn, "ALTER TABLE books ADD gambar VARCHAR(255) NOT NULL DEFAULT 'default.jpg'");
}

// ambil id
$id = $_GET['id'];

// ambil data
$data = mysqli_query($conn, "SELECT * FROM books WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(!$d){
    echo "Data tidak ditemukan!";
    exit;
}

// proses update
if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $status = $_POST['status'];

    // upload gambar
    if(!empty($_FILES['gambar']['name'])){
        $folder = "../assets/img/";

        // bikin folder kalau belum ada
        if(!is_dir($folder)){
            mkdir($folder, 0777, true);
        }

        $gambar = time().'_'.str_replace(' ', '_', $_FILES['gambar']['name']);
        $tmp = $_FILES['gambar']['tmp_name'];

        if(move_uploaded_file($tmp, $folder.$gambar)){
            mysqli_query($conn, "UPDATE books SET 
                judul='$judul',
                penulis='$penulis',
                status='$status',
                gambar='$gambar'
                WHERE id='$id'
            ");
        } else {
            echo "<script>alert('Upload gagal!');</script>";
        }

    } else {
        // tanpa ganti gambar
        mysqli_query($conn, "UPDATE books SET 
            judul='$judul',
            penulis='$penulis',
            status='$status'
            WHERE id='$id'
        ");
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#f5f7fb;
        }

        .navbar-custom{
            background:white;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
        }

        .logo{
            font-weight:600;
            color:#4A90E2;
            font-size:20px;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 10px 20px rgba(0,0,0,0.05);
        }

        .btn-primary{
            background:#4A90E2;
            border:none;
        }

        .btn-primary:hover{
            background:#357ABD;
        }

        .preview{
            width:120px;
            border-radius:10px;
            margin-bottom:10px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4">
    <div class="container-fluid">
        <div class="logo">📚 Perpus Digital</div>
    </div>
</nav>

<div class="container mt-5">

    <div class="card p-4">
        <h5 class="mb-4">✏️ Edit Buku</h5>

        <!-- WAJIB enctype -->
        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" value="<?= $d['judul']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control" value="<?= $d['penulis']; ?>" required>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="tersedia" <?= $d['status']=='tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                    <option value="dipinjam" <?= $d['status']=='dipinjam' ? 'selected' : ''; ?>>Dipinjam</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Gambar Sekarang</label><br>
                <?php
                $img = !empty($d['gambar']) ? $d['gambar'] : 'default.jpg';
                ?>
                <img src="../assets/img/<?= $img; ?>" class="preview">
            </div>

            <div class="mb-3">
                <label>Ganti Gambar</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            <button name="update" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>

</div>

</body>
</html>