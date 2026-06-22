<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit;
}

if (!isset($_GET['id']) || !isset($_GET['aksi'])) {
    header("Location: verifikasi_peserta.php");
    exit;
}

$id = intval($_GET['id']);
$aksi = $_GET['aksi'];

if ($aksi == "terima") {
    $status = "terverifikasi";
    $pesan = "Pendaftaran Anda telah diterima dan terverifikasi.";
} elseif ($aksi == "tolak") {
    $status = "ditolak";
    $pesan = "Pendaftaran Anda ditolak. Silakan periksa kembali data pendaftaran.";
} else {
    header("Location: verifikasi_peserta.php");
    exit;
}

$q = mysqli_query($conn, "SELECT user_id FROM pendaftaran WHERE id='$id' LIMIT 1");

if (!$q || mysqli_num_rows($q) == 0) {
    header("Location: verifikasi_peserta.php");
    exit;
}

$data = mysqli_fetch_assoc($q);
$user_id = $data['user_id'];

mysqli_query($conn, "UPDATE pendaftaran SET status='$status' WHERE id='$id' LIMIT 1");

mysqli_query($conn, "INSERT INTO notifikasi (user_id, pesan)
VALUES ('$user_id', '$pesan')");

header("Location: verifikasi_peserta.php?id=$id");
exit;
?>