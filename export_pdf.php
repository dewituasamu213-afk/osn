<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit;
}

$query = mysqli_query($conn, "
SELECT 
    f.nama_lengkap,
    f.nisn,
    f.jenjang,
    f.bidang_olimpiade,
    p.nomor_pendaftaran,
    p.tanggal_daftar,
    p.status
FROM pendaftaran p
LEFT JOIN formulir_pendaftaran f ON p.user_id = f.id_user
ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan PDF</title>
<style>
body{font-family:Arial;padding:30px;}
h2{text-align:center;}
table{width:100%;border-collapse:collapse;margin-top:25px;}
th,td{border:1px solid #333;padding:8px;font-size:13px;}
th{background:#eee;}
.btn-print{margin-bottom:20px;padding:10px 18px;background:#0057e7;color:white;border:none;border-radius:6px;cursor:pointer;}
@media print{
    .btn-print{display:none;}
}
</style>
</head>
<body>

<button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>

<h2>Laporan Data Peserta Olimpiade</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Peserta</th>
        <th>NISN</th>
        <th>Jenjang</th>
        <th>Bidang</th>
        <th>No. Pendaftaran</th>
        <th>Tanggal</th>
        <th>Status</th>
    </tr>

    <?php $no = 1; while($row = mysqli_fetch_assoc($query)){ ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['nama_lengkap']; ?></td>
        <td><?php echo $row['nisn']; ?></td>
        <td><?php echo $row['jenjang']; ?></td>
        <td><?php echo $row['bidang_olimpiade']; ?></td>
        <td><?php echo $row['nomor_pendaftaran']; ?></td>
        <td><?php echo $row['tanggal_daftar']; ?></td>
        <td><?php echo $row['status']; ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>