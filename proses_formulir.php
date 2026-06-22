<?php
include 'config.php';
session_start();

$id_user = $_SESSION['id'];

$nisn = $_POST['nisn'];
$nama_lengkap = $_POST['nama_lengkap'];
$tempat_lahir = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$jenjang = $_POST['jenjang'];
$nama_sekolah = $_POST['nama_sekolah'];
$kelas = $_POST['kelas'];
$bidang_olimpiade = $_POST['bidang_olimpiade'];

$sql = "INSERT INTO formulir_pendaftaran
(id_user, nisn, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, jenjang, nama_sekolah, kelas, bidang_olimpiade)
VALUES
('$id_user', '$nisn', '$nama_lengkap', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$jenjang', '$nama_sekolah', '$kelas', '$bidang_olimpiade')";

if(mysqli_query($conn, $sql)){

    $nomor_pendaftaran = "OLIM" . time();

    mysqli_query($conn, "INSERT INTO pendaftaran
    (user_id, lomba_id, nomor_pendaftaran, status)
    VALUES
    ('$id_user', '1', '$nomor_pendaftaran', 'pending')");

    mysqli_query($conn, "INSERT INTO notifikasi
    (user_id, pesan)
    VALUES
    ('$id_user', 'Formulir pendaftaran berhasil dikirim. Silakan upload dokumen yang diperlukan.')");

    echo "<script>
        alert('Data formulir berhasil disimpan');
        window.location='upload.php';
    </script>";

}else{
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}