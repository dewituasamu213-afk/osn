<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login_peserta.php");
    exit;
}

$id_user = $_SESSION['id'];

if (isset($_FILES['dokumen']) && $_FILES['dokumen']['error'] == 0) {

    $jenis_dokumen = $_POST['jenis_dokumen'];
    $nama_file = $_FILES['dokumen']['name'];
    $tmp_file = $_FILES['dokumen']['tmp_name'];

    $folder = "uploads/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $nama_baru = time() . "_" . $nama_file;
    $file_path = $nama_baru;

    // ambil id pendaftaran berdasarkan user login
    $qPendaftaran = mysqli_query($conn, "SELECT id FROM pendaftaran 
                                         WHERE user_id='$id_user' 
                                         ORDER BY id DESC LIMIT 1");

    if (mysqli_num_rows($qPendaftaran) == 0) {
        echo "<script>
            alert('Data pendaftaran belum ada. Isi formulir dulu.');
            window.location='formulir.php';
        </script>";
        exit;
    }

    $dataPendaftaran = mysqli_fetch_assoc($qPendaftaran);
    $pendaftaran_id = $dataPendaftaran['id'];

    if (move_uploaded_file($tmp_file, $folder . $nama_baru)) {

        // cek apakah dokumen jenis ini sudah pernah diupload
        $cek = mysqli_query($conn, "SELECT * FROM dokumen_peserta 
                                    WHERE pendaftaran_id='$pendaftaran_id' 
                                    AND jenis_dokumen='$jenis_dokumen'");

        if (mysqli_num_rows($cek) > 0) {
            $data_lama = mysqli_fetch_assoc($cek);

            if (file_exists($folder . $data_lama['file_path'])) {
                unlink($folder . $data_lama['file_path']);
            }

            mysqli_query($conn, "UPDATE dokumen_peserta 
                                 SET file_path='$file_path',
                                     status='pending'
                                 WHERE pendaftaran_id='$pendaftaran_id' 
                                 AND jenis_dokumen='$jenis_dokumen'");
        } else {
            mysqli_query($conn, "INSERT INTO dokumen_peserta
            (pendaftaran_id, jenis_dokumen, file_path, status)
            VALUES
            ('$pendaftaran_id', '$jenis_dokumen', '$file_path', 'pending')");
        }

            mysqli_query($conn, "INSERT INTO notifikasi (user_id, pesan)
            VALUES ('$id_user', 'Dokumen berhasil diupload dan sedang menunggu verifikasi.')");

        mysqli_query($conn, "INSERT INTO notifikasi
        (user_id, pesan)
        VALUES
        ('$id_user', 'Dokumen berhasil diupload dan sedang menunggu verifikasi.')");
        echo "<script>
            alert('Dokumen berhasil diupload');
            window.location='upload.php';
        </script>";

    } else {
        echo "Upload gagal.";
    }

} else {
    echo "Tidak ada file yang dipilih.";
}
?>