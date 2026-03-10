<?php
include "koneksi.php";

function bintang($rating)
{
    $rating = floatval($rating);
    $rating = ($rating / 10) * 5;

    if($rating < 0) $rating = 0;
    if($rating > 5) $rating = 5;

    $full  = floor($rating); 
    $half  = ($rating - $full) >= 0.5 ? 1 : 0; 
    $empty = 5 - ($full + $half); 

    if($empty < 0) $empty = 0;

    $star  = str_repeat('⭐', $full);
    if ($half) $star .= '⭐';
    $star .= str_repeat('☆', $empty);

    return $star;
}

function formatTanggal($tanggal){
    if(!$tanggal) return "-";
    return date("d M Y", strtotime($tanggal));
}

$keyword = isset($_GET['cari']) ? $_GET['cari'] : "";

if($keyword != ""){
    $result = $koneksi->query("SELECT * FROM anime 
        WHERE judul LIKE '%$keyword%' 
        OR genre LIKE '%$keyword%'
        ORDER BY id DESC");
} else {
    $result = $koneksi->query("SELECT * FROM anime ORDER BY id DESC");
}

if ($result === false) {
    die("Query gagal: " . $koneksi->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Anime List</title>

    <link rel="stylesheet" href="style/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
        body{
            background: #f3f6f6ff;
        }
        .anime-card:hover{
            transform: scale(1.02);
            transition: 0.3s;
        }
        .search-mini{
            max-width: 250px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">
  <a class="navbar-brand fw-bold" href="#">
    <img src="assets/icon.jpg" width="35"> AnimeList
  </a>

  <div class="ms-auto">
    <form method="GET" class="d-flex search-mini">
      <input 
        class="form-control form-control-sm me-2" 
        name="cari" 
        type="text" 
        placeholder="Cari anime..." 
        value="<?= $keyword ?>">
      <button class="btn btn-sm btn-dark">
        <i class="bi bi-search"></i>
      </button>
    </form>
  </div>
</nav>

<div class="container py-4 text-center">
    <h2 class="fw-bold">🎬 Daftar Anime</h2>
    <p class="text-muted small">Temukan anime favoritmu di sini</p>
</div>

<div class="container mb-5">
    <div class="row">

        <?php if($result->num_rows > 0) : ?>
        <?php while($row = $result->fetch_assoc()) : ?>

        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm anime-card">

                <img src="assets/img/<?= $row['gambar']; ?>"
                     onerror="this.src='assets/img/no-image.jpg'"
                     class="card-img-top"
                     height="250"
                     style="object-fit:cover;">

                <div class="card-body">
                    <h6 class="fw-bold"><?= $row['judul']; ?></h6>
                    <small class="text-muted"><?= $row['genre']; ?></small>

                    <div class="mt-1">
                        <small class="text-warning">
                            <?= bintang($row['rating']); ?>
                            (<?= $row['rating']; ?>/10)
                        </small>
                    </div>

                    <div class="mt-1">
                        <small class="text-muted">
                            <i class="bi bi-calendar-event"></i>
                            <?= formatTanggal($row['tanggal_rilis']); ?>
                        </small>
                    </div>

                    <p class="small mt-2">
                        <?= substr($row['deskripsi'],0,70); ?>...
                    </p>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-primary">
                            <?= $row['episode']; ?> Ep
                        </span>

                        <a href="detail.php?id=<?= $row['id']; ?>" 
                           class="btn btn-sm btn-outline-dark">
                            Detail
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <?php endwhile; ?>
        <?php else: ?>

        <div class="text-center text-muted py-5">
            Anime tidak ditemukan
        </div>

        <?php endif; ?>

    </div>
</div>

<div class="text-center py-4 bg-white shadow-sm">
    <a href="admin/login.php" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-person-lock"></i> Login Admin
    </a>
</div>

<script src="script/bootstrap.bundle.min.js"></script>
</body>
</html>
