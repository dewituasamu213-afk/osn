<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login_peserta.php");
    exit;
}

$id_user = $_SESSION['id'];

$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$email = $_POST['email'];

$queryUser = mysqli_query($conn, "SELECT * FROM users WHERE id='$id_user'");
$user = mysqli_fetch_assoc($queryUser);

$foto_lama = $user['foto_profil'];

$foto_baru = $foto_lama;

if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {

    $folder = "uploads/profil/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $nama_file = $_FILES['foto_profil']['name'];
    $tmp_file = $_FILES['foto_profil']['tmp_name'];

    $ext = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_baru = "profil_" . time() . "." . $ext;

    if (move_uploaded_file($tmp_file, $folder . $nama_baru)) {

        if (!empty($foto_lama) && file_exists($folder . $foto_lama)) {
            unlink($folder . $foto_lama);
        }

        $foto_baru = $nama_baru;
    }
}

$update = mysqli_query($conn, "UPDATE users SET
    nama_lengkap='$nama_lengkap',
    username='$username',
    email='$email',
    foto_profil='$foto_baru'
    WHERE id='$id_user'
");

if ($update) {
    echo "<script>
        alert('Profil berhasil diperbarui');
        window.location='profil.php';
    </script>";
} else {
    echo "Gagal memperbarui profil: " . mysqli_error($conn);
}
?>