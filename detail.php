<?php include 'koneksi.php'; ?>

<?php
$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM books WHERE id='$id'");
$d = mysqli_fetch_array($data);

$img = !empty($d['gambar']) ? $d['gambar'] : 'default.jpg';
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $d['judul'] ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f1f5f9;
            font-family:'Poppins',sans-serif;
        }

        .container-box{
            background:white;
            border-radius:30px;
            padding:30px;
            box-shadow:0 20px 40px rgba(0,0,0,0.08);
        }

        .book-img{
            width:100%;
            height:380px;
            object-fit:cover;
            border-radius:25px;
            transition:0.4s;
        }

        .book-img:hover{
            transform:scale(1.05);
        }

        .title{
            font-weight:700;
        }

        .author{
            color:#777;
        }

        .status{
            display:inline-block;
            padding:6px 14px;
            border-radius:20px;
            font-size:13px;
        }

        .status.available{
            background:#dcfce7;
            color:#16a34a;
        }

        .status.borrowed{
            background:#fee2e2;
            color:#dc2626;
        }

        .desc{
            color:#555;
            line-height:1.7;
        }

        .btn-main{
            border-radius:30px;
            padding:12px 25px;
            font-weight:500;
        }

        .btn-fav{
            border-radius:30px;
        }

        .back{
            text-decoration:none;
            color:#2563eb;
            font-weight:500;
        }

        .back:hover{
            text-decoration:underline;
        }

        .info-box{
            background:#f8fafc;
            padding:15px;
            border-radius:15px;
            margin-top:15px;
        }
    </style>
</head>

<body>

<div class="container mt-4 mb-5">

    <!-- BACK -->
    <a href="index.php" class="back">← Kembali</a>

    <div class="container-box mt-3">
        <div class="row g-4">

            <!-- GAMBAR -->
            <div class="col-md-4">
                <img src="assets/img/<?= $img ?>" class="book-img">
            </div>

            <!-- DETAIL -->
            <div class="col-md-8">

                <h2 class="title"><?= $d['judul'] ?></h2>
                <p class="author">✍️ <?= $d['penulis'] ?></p>

                <!-- STATUS -->
                <?php if($d['status']=='tersedia'){ ?>
                    <span class="status available">✅ Tersedia</span>
                <?php } else { ?>
                    <span class="status borrowed">❌ Sedang Dipinjam</span>
                <?php } ?>

                <!-- INFO -->
                <div class="info-box">
                    <small>Status buku diperbarui secara real-time</small>
                </div>

                <hr>

                <!-- DESKRIPSI -->
                <p class="desc">
                    Buku ini tersedia dalam perpustakaan digital.
                    Kamu bisa meminjam buku ini jika statusnya tersedia.
                </p>

                <!-- AKSI -->
                <div class="mt-4 d-flex gap-2 flex-wrap">

                    <?php if($d['status']=='tersedia'){ ?>
                        <a href="pinjam.php?id=<?= $d['id'] ?>" class="btn btn-primary btn-main">
                            📖 Pinjam Sekarang
                        </a>
                    <?php } else { ?>
                        <button class="btn btn-secondary btn-main" disabled>
                            ❌ Tidak Bisa Dipinjam
                        </button>
                    <?php } ?>

                    <button class="btn btn-outline-danger btn-fav">
                        ❤️ Favorit
                    </button>

                </div>

            </div>

        </div>
    </div>
</div>

<!-- ANIMASI -->
<script>
let box = document.querySelector('.container-box');
box.style.opacity = 0;
box.style.transform = "translateY(30px)";

setTimeout(()=>{
    box.style.transition = "0.5s";
    box.style.opacity = 1;
    box.style.transform = "translateY(0)";
},200);
</script>

</body>
</html>