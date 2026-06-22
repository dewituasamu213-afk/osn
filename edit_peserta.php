<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: kelola_peserta.php");
    exit;
}

$id = $_GET['id'];
$kembali = $_GET['from'] ?? 'kelola_peserta.php';

$q = mysqli_query($conn, "
    SELECT 
        p.id AS pendaftaran_id,
        p.status,
        p.tanggal_daftar,
        p.nomor_pendaftaran,

        f.id AS formulir_id,
        f.nisn,
        f.nama_lengkap,
        f.tempat_lahir,
        f.tanggal_lahir,
        f.jenis_kelamin,
        f.jenjang,
        f.nama_sekolah,
        f.kelas,
        f.bidang_olimpiade,

        u.email,
        u.no_hp
    FROM pendaftaran p
    LEFT JOIN formulir_pendaftaran f ON p.user_id = f.id_user
    LEFT JOIN users u ON p.user_id = u.id
    WHERE p.id='$id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Data peserta tidak ditemukan.";
    exit;
}

if (isset($_POST['simpan'])) {

    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $jenjang = mysqli_real_escape_string($conn, $_POST['jenjang']);
    $nama_sekolah = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $bidang_olimpiade = mysqli_real_escape_string($conn, $_POST['bidang_olimpiade']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn, "
        UPDATE formulir_pendaftaran SET
            nisn='$nisn',
            nama_lengkap='$nama_lengkap',
            tempat_lahir='$tempat_lahir',
            tanggal_lahir='$tanggal_lahir',
            jenis_kelamin='$jenis_kelamin',
            jenjang='$jenjang',
            nama_sekolah='$nama_sekolah',
            kelas='$kelas',
            bidang_olimpiade='$bidang_olimpiade'
        WHERE id='{$data['formulir_id']}'
    ");

    mysqli_query($conn, "
        UPDATE pendaftaran SET
            status='$status'
        WHERE id='$id'
    ");

    header("Location: kelola_peserta.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Peserta</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f7f9fc;
    padding:30px;
}

.box{
    max-width:900px;
    margin:auto;
    background:white;
    padding:28px;
    border-radius:16px;
    box-shadow:0 0 12px rgba(0,0,0,0.08);
}

h1{
    margin-bottom:25px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

label{
    margin-bottom:7px;
    font-weight:bold;
    color:#374151;
}

input, select{
    height:45px;
    padding:0 12px;
    border:1px solid #d1d5db;
    border-radius:9px;
    font-size:15px;
}

.btn-area{
    margin-top:28px;
    display:flex;
    gap:12px;
}

button, .back{
    border:none;
    padding:12px 18px;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    text-decoration:none;
}

button{
    background:#7c3aed;
    color:white;
}

.back{
    background:#e5e7eb;
    color:#111827;
}

@media(max-width:700px){
    .form-grid{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<div class="box">
    <h1>Edit Peserta</h1>

    <form method="POST">

        <div class="form-grid">

            <div class="form-group">
                <label>NISN</label>
                <input type="text" name="nisn" value="<?php echo htmlspecialchars($data['nisn'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($data['nama_lengkap'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="<?php echo htmlspecialchars($data['tempat_lahir'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="<?php echo htmlspecialchars($data['tanggal_lahir'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin">
                    <option value="">Pilih</option>
                    <option value="Laki-laki" <?php if(($data['jenis_kelamin'] ?? '') == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                    <option value="Perempuan" <?php if(($data['jenis_kelamin'] ?? '') == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Jenjang</label>
                <select name="jenjang">
                    <option value="">Pilih Jenjang</option>
                    <option value="SD" <?php if(($data['jenjang'] ?? '') == 'SD') echo 'selected'; ?>>SD</option>
                    <option value="SMP" <?php if(($data['jenjang'] ?? '') == 'SMP') echo 'selected'; ?>>SMP</option>
                    <option value="SMA" <?php if(($data['jenjang'] ?? '') == 'SMA') echo 'selected'; ?>>SMA</option>
                    <option value="SMK" <?php if(($data['jenjang'] ?? '') == 'SMK') echo 'selected'; ?>>SMK</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Sekolah</label>
                <input type="text" name="nama_sekolah" value="<?php echo htmlspecialchars($data['nama_sekolah'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label>Bidang Olimpiade</label>
                <select name="bidang_olimpiade">
                    <option value="">Pilih Bidang</option>
                    <option value="Matematika" <?php if(($data['bidang_olimpiade'] ?? '') == 'Matematika') echo 'selected'; ?>>Matematika</option>
                    <option value="Biologi" <?php if(($data['bidang_olimpiade'] ?? '') == 'Biologi') echo 'selected'; ?>>Biologi</option>
                    <option value="Fisika" <?php if(($data['bidang_olimpiade'] ?? '') == 'Fisika') echo 'selected'; ?>>Fisika</option>
                    <option value="Kimia" <?php if(($data['bidang_olimpiade'] ?? '') == 'Kimia') echo 'selected'; ?>>Kimia</option>
                    <option value="Informatika" <?php if(($data['bidang_olimpiade'] ?? '') == 'Informatika') echo 'selected'; ?>>Informatika</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status Pendaftaran</label>
                <select name="status">
                    <option value="pending" <?php if(($data['status'] ?? '') == 'pending') echo 'selected'; ?>>Pending</option>
                    <option value="terverifikasi" <?php if(($data['status'] ?? '') == 'terverifikasi') echo 'selected'; ?>>Terverifikasi</option>
                    <option value="ditolak" <?php if(($data['status'] ?? '') == 'ditolak') echo 'selected'; ?>>Ditolak</option>
                </select>
            </div>

        </div>

        <div class="btn-area">
            <button type="submit" name="simpan">Simpan Perubahan</button>

            <a href="<?php echo htmlspecialchars($kembali); ?>" class="back">
                Kembali
            </a>
        </div>

    </form>
</div>

</body>
</html>