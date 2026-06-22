<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login_peserta.php");
    exit;
}

$id_user = $_SESSION['id'];
$jenis = $_GET['jenis'];

// ambil id pendaftaran user
$qPendaftaran = mysqli_query($conn, "SELECT id FROM pendaftaran 
                                     WHERE user_id='$id_user' 
                                     ORDER BY id DESC LIMIT 1");

if (mysqli_num_rows($qPendaftaran) == 0) {
    header("Location: upload.php");
    exit;
}

$dataPendaftaran = mysqli_fetch_assoc($qPendaftaran);
$pendaftaran_id = $dataPendaftaran['id'];

// ambil dokumen yang mau dihapus
$qDokumen = mysqli_query($conn, "SELECT * FROM dokumen_peserta 
                                 WHERE pendaftaran_id='$pendaftaran_id' 
                                 AND jenis_dokumen='$jenis'");

if (mysqli_num_rows($qDokumen) > 0) {
    $dokumen = mysqli_fetch_assoc($qDokumen);

    if (file_exists("uploads/" . $dokumen['file_path'])) {
        unlink("uploads/" . $dokumen['file_path']);
    }

    mysqli_query($conn, "DELETE FROM dokumen_peserta 
                     WHERE pendaftaran_id='$pendaftaran_id' 
                     AND jenis_dokumen='$jenis'");

    mysqli_query($conn, "INSERT INTO notifikasi
    (user_id, pesan)
    VALUES
    ('$id_user', 'Dokumen berhasil dihapus. Silakan upload dokumen baru jika diperlukan.')");
}

header("Location: upload.php");
exit;
?>