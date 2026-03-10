<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

if (!$koneksi) {
    die("Koneksi database gagal!");
}

if (isset($_POST['simpan'])) {

    $judul          = $_POST['judul'];
    $genre          = $_POST['genre'];
    $episode        = $_POST['episode'];
    $rating         = $_POST['rating'];
    $tanggal_rilis  = $_POST['tanggal_rilis'];
    $deskripsi       = $_POST['deskripsi'];

    $gambar = time()."_".$_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    if (move_uploaded_file($tmp, "../assets/img/" . $gambar)) {

        mysqli_query($koneksi, "INSERT INTO anime
        (judul, genre, episode, rating, tanggal_rilis, deskripsi, gambar)
        VALUES
        ('$judul','$genre','$episode','$rating','$tanggal_rilis','$deskripsi','$gambar')");

        header("Location: dashboard.php");
        exit;
    }
}

if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    $ambil = mysqli_query($koneksi, "SELECT gambar FROM anime WHERE id='$id'");
    $data  = mysqli_fetch_assoc($ambil);

    if (file_exists("../assets/img/" . $data['gambar'])) {
        unlink("../assets/img/" . $data['gambar']);
    }

    mysqli_query($koneksi, "DELETE FROM anime WHERE id='$id'");
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['edit'])) {

    $id             = $_POST['id'];
    $judul          = $_POST['judul'];
    $genre          = $_POST['genre'];
    $episode        = $_POST['episode'];
    $rating         = $_POST['rating'];
    $tanggal_rilis  = $_POST['tanggal_rilis'];
    $deskripsi      = $_POST['deskripsi'];

    if ($_FILES['gambar']['name'] != "") {

        $gambar = time() . "_" . $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "../assets/img/" . $gambar);

        mysqli_query($koneksi, "UPDATE anime SET 
        judul='$judul',
        genre='$genre',
        episode='$episode',
        rating='$rating',
        tanggal_rilis='$tanggal_rilis',
        deskripsi='$deskripsi',
        gambar='$gambar'
        WHERE id='$id'");

    } else {

        mysqli_query($koneksi, "UPDATE anime SET 
        judul='$judul',
        genre='$genre',
        episode='$episode',
        rating='$rating',
        tanggal_rilis='$tanggal_rilis',
        deskripsi='$deskripsi'
        WHERE id='$id'");
    }

    header("Location: dashboard.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM anime ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../style/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4 shadow">
    <span class="navbar-brand fw-bold">⚙️ Admin Dashboard - Anime List</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container py-5">

<div class="card shadow-lg p-4 mb-5">
    <h4 class="mb-3">➕ Tambah Anime Baru</h4>

    <form method="post" enctype="multipart/form-data">
        <div class="row">

            <div class="col-md-6 mb-2">
                <input type="text" name="judul" class="form-control" placeholder="Judul Anime" required>
            </div>

            <div class="col-md-6 mb-2">
                <input type="text" name="genre" class="form-control" placeholder="Genre" required>
            </div>

            <div class="col-md-4 mb-2">
                <input type="number" name="episode" class="form-control" placeholder="Episode" required>
            </div>

            <div class="col-md-4 mb-2">
                <input type="number" name="rating" step="0.1" min="0" max="10" class="form-control" placeholder="Rating (0-10)" required>
            </div>

            <div class="col-md-4 mb-2">
                <input type="date" name="tanggal_rilis" class="form-control" required>
            </div>

            <div class="col-md-6 mb-2">
                <input type="file" name="gambar" class="form-control" required>
            </div>

            <div class="col-12 mb-3">
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi" required></textarea>
            </div>

        </div>

        <button name="simpan" class="btn btn-success px-4">Tambah Anime</button>
    </form>
</div>

<div class="card shadow-lg p-4">
    <h4 class="mb-3">📂 Data Anime</h4>

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <tr class="table-dark">
                <th>No</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Genre</th>
                <th>Episode</th>
                <th>Rating</th>
                <th>Tanggal Rilis</th>
                <th>Aksi</th>
            </tr>

            <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><img src="../assets/img/<?= $row['gambar']; ?>" width="60"></td>
                <td><?= $row['judul']; ?></td>
                <td><?= $row['genre']; ?></td>
                <td><?= $row['episode']; ?></td>
                <td><b><?= $row['rating']; ?>/10</b></td>
                <td><?= date('d M Y', strtotime($row['tanggal_rilis'])); ?></td>
                <td>
                    <button class="btn btn-warning btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#edit<?= $row['id']; ?>">
                        Edit
                    </button>

                    <a href="?hapus=<?= $row['id'];?>"
                       onclick="return confirm('Hapus data ini?')"
                       class="btn btn-danger btn-sm">
                       Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</div>

<?php
$data2 = mysqli_query($koneksi,"SELECT * FROM anime ORDER BY id DESC");
while($row = mysqli_fetch_assoc($data2)):
?>

<div class="modal fade" id="edit<?= $row['id']; ?>">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Edit Anime</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="post" enctype="multipart/form-data">
      <div class="modal-body">

        <input type="hidden" name="id" value="<?= $row['id']; ?>">

        <input type="text" name="judul" value="<?= $row['judul']; ?>" class="form-control mb-2">

        <input type="text" name="genre" value="<?= $row['genre']; ?>" class="form-control mb-2">

        <input type="number" name="episode" value="<?= $row['episode']; ?>" class="form-control mb-2">

        <input type="number" name="rating" step="0.1" min="0" max="10"
               value="<?= $row['rating']; ?>"
               class="form-control mb-2">

        <input type="date" name="tanggal_rilis"
               value="<?= $row['tanggal_rilis']; ?>"
               class="form-control mb-2">

        <textarea name="deskripsi" class="form-control mb-2"><?= $row['deskripsi']; ?></textarea>

        <label>Gambar baru (opsional)</label>
        <input type="file" name="gambar" class="form-control">

      </div>

      <div class="modal-footer">
        <button type="submit" name="edit" class="btn btn-success">
            Simpan Perubahan
        </button>
      </div>
      </form>

    </div>
  </div>
</div>
<?php endwhile; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
