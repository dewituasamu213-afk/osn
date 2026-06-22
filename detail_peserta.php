<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard_admin.php");
    exit;
}

$id = $_GET['id'];
$kembali = $_GET['from'] ?? 'dashboard_admin.php';

if (isset($_POST['terima'])) {
    mysqli_query($conn, "UPDATE pendaftaran SET status='terverifikasi' WHERE id='$id'");
    header("Location: detail_peserta.php?id=$id");
    exit;
}

if (isset($_POST['tolak'])) {
    mysqli_query($conn, "UPDATE pendaftaran SET status='ditolak' WHERE id='$id'");
    header("Location: detail_peserta.php?id=$id");
    exit;
}

$q = mysqli_query($conn, "
    SELECT 
        f.nisn,
        f.nama_lengkap,
        f.tempat_lahir,
        f.tanggal_lahir,
        f.jenis_kelamin,
        f.jenjang,
        f.nama_sekolah,
        f.kelas,
        f.bidang_olimpiade
    FROM pendaftaran p
    LEFT JOIN users u ON p.user_id = u.id
    LEFT JOIN formulir_pendaftaran f ON p.user_id = f.id_user
    WHERE p.id='$id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Data peserta tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Peserta</title>
<style>
body{
    font-family:Arial, sans-serif;
    background:#f7f9fc;
    padding:30px;
}
.box{
    max-width:850px;
    margin:auto;
    background:white;
    padding:28px;
    border-radius:16px;
    box-shadow:0 0 12px rgba(0,0,0,0.08);
}
h1{
    margin-bottom:20px;
}
.row{
    display:grid;
    grid-template-columns:220px 1fr;
    padding:12px 0;
    border-bottom:1px solid #e5e7eb;
}
.label{
    font-weight:bold;
    color:#374151;
}
.badge{
    padding:7px 14px;
    border-radius:20px;
    font-weight:bold;
}
.pending{
    background:#fff7e8;
    color:#f5a623;
}
.terverifikasi{
    background:#ecfdf3;
    color:#22b573;
}
.ditolak{
    background:#fff0f0;
    color:#ef4444;
}
.btn-area{
    margin-top:25px;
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
.accept{
    background:#22b573;
    color:white;
}
.reject{
    background:#ef4444;
    color:white;
}
.back{
    background:#e5e7eb;
    color:#111827;
}
</style>
</head>

<body>

<div class="box">
    <h1>Detail Peserta</h1>

    <div class="row">
        <div class="label">Nisn</div>
        <div><?php echo htmlspecialchars($data['nisn'] ?? '-'); ?></div>
    </div>

    <div class="row">
        <div class="label">Nama Lengkap</div>
        <div><?php echo htmlspecialchars($data['nama_lengkap'] ?? '-'); ?></div>
    </div>

    <div class="row">
        <div class="label">Tempat Lahir</div>
        <div><?php echo htmlspecialchars($data['tempat_lahir'] ?? '-'); ?></div>
    </div>

    <div class="row">
        <div class="label">Tanggal Lahir</div>
        <div><?php echo htmlspecialchars($data['tanggal_lahir'] ?? '-'); ?></div>
    </div>

    <div class="row">
        <div class="label">Jenis Kelamin</div>
        <div><?php echo htmlspecialchars($data['jenis_kelamin'] ?? '-'); ?></div>
    </div>

    <div class="row">
        <div class="label">Jenjang</div>
        <div><?php echo htmlspecialchars($data['Jenjang'] ?? '-'); ?></div>
    </div>

    <div class="row">
        <div class="label">Nama Sekolah</div>
        <div><?php echo htmlspecialchars($data['nama_sekolah'] ?? '-'); ?></div>
    </div>

    <div class="row">
        <div class="label">Kelas</div>
        <div><?php echo htmlspecialchars($data['kelas'] ?? '-'); ?></div>
    </div>

    <div class="row">
        <div class="label">Bidang Olimpiade</div>
        <div><?php echo date('d M Y', strtotime($data['bidang_olimpiade'])); ?></div>
    </div>

    <form method="POST" class="btn-area">
        <button type="submit" name="terima" class="accept">Terima</button>
        <button type="submit" name="tolak" class="reject">Tolak</button>
        <a href="<?php echo htmlspecialchars($kembali); ?>" class="back">Kembali</a>
    </form>
</div>

</body>
</html>