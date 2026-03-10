<?php
include "koneksi.php";

if(!isset($_GET['id'])){
    echo "ID tidak ditemukan";
    exit;
}

$id = (int)$_GET['id'];

$stmt = $koneksi->prepare("SELECT * FROM anime WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if(!$data){
    echo "Data tidak ditemukan";
    exit;
}

function bintang($rating) {

    $rating = floatval($rating);
    $rating = ($rating / 10) * 5;

    if($rating < 0) $rating = 0;
    if($rating > 5) $rating = 5;

    $full  = floor($rating);
    $half  = ($rating - $full) >= 0.5 ? 1 : 0;
    $empty = 5 - ($full + $half);

    if($empty < 0) $empty = 0;

    $star = str_repeat('⭐', $full);
    if($half) $star .= '⭐';
    $star .= str_repeat('☆', $empty);

    return $star;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $data['judul'] ?></title>
    <link rel="stylesheet" href="style/bootstrap.min.css">

    <style>
        body {
            background: #f3f4f6;
        }
        .anime-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <a href="anime.php" class="btn btn-sm btn-secondary mb-4">
        ← Kembali
    </a>

    <div class="row anime-card shadow-sm">

        <div class="col-md-4">
            <img src="assets/img/<?= $data['gambar'] ?>" 
                 class="img-fluid rounded shadow"
                 onerror="this.src='assets/img/no-image.jpg'">
        </div>

        <div class="col-md-8">
            <h2 class="fw-bold"><?= $data['judul'] ?></h2>
            <p class="text-warning fs-5">
                <?= bintang($data['rating']); ?>
                <span class="text-dark small">
                    (<?= $data['rating']; ?> / 10)
                </span>
            </p>

            <p><b>Genre :</b> <?= $data['genre'] ?></p>
            <p><b>Episode :</b> <?= $data['episode'] ?></p>

            <?php if(isset($data['status'])) : ?>
                <p><b>Status :</b> <?= $data['status'] ?></p>
            <?php endif; ?>

            <?php if(isset($data['tahun_rilis'])) : ?>
                <p><b>Tahun Rilis :</b> <?= $data['tahun_rilis'] ?></p>
            <?php endif; ?>

            <hr>

            <h5 class="fw-bold">Sinopsis</h5>
            <p><?= nl2br($data['deskripsi']) ?></p>

        </div>

    </div>

</div>

</body>
</html>
