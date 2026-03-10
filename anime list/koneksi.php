<?php
// koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "animelist";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}
?>
