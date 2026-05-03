<?php include 'koneksi.php'; ?>

<?php
$kategori = $_GET['kategori'];
$data = mysqli_query($conn,"SELECT * FROM books WHERE kategori='$kategori'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kategori <?= $kategori ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f1f5f9;
            font-family:'Poppins',sans-serif;
        }

        .header{
            background:linear-gradient(135deg,#2563eb,#60a5fa);
            color:white;
            padding:50px;
            border-radius:25px;
            text-align:center;
        }

        .card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-8px);
            box-shadow:0 20px 40px rgba(0,0,0,0.1);
        }

        .card img{
            width:100%;
            aspect-ratio:3/4;
            object-fit:cover;
        }

        .empty{
            text-align:center;
            color:#888;
            margin-top:50px;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header">
        <h2>📚 Kategori <?= $kategori ?></h2>
        <p>Kumpulan buku dalam kategori ini</p>
    </div>

</div>

<!-- LIST BUKU -->
<div class="container mt-5 pb-5">
    <div class="row">

    <?php if(mysqli_num_rows($data) == 0){ ?>
        <div class="empty">😢 Belum ada buku di kategori ini</div>
    <?php } ?>

    <?php while($d = mysqli_fetch_array($data)){ 
        $img = !empty($d['gambar']) ? $d['gambar'] : 'default.jpg';
    ?>

        <div class="col-md-3 col-6 mb-4">
            <a href="detail.php?id=<?= $d['id'] ?>">
                <div class="card">
                    <img src="assets/img/<?= $img ?>">
                    <div class="p-3">
                        <h6><?= $d['judul'] ?></h6>
                        <small class="text-muted"><?= $d['penulis'] ?></small>
                    </div>
                </div>
            </a>
        </div>

    <?php } ?>

    </div>
</div>

</body>
</html>