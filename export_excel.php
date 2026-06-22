<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit;
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_peserta.xls");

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

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama Peserta</th>
        <th>NISN</th>
        <th>Jenjang</th>
        <th>Bidang Olimpiade</th>
        <th>Nomor Pendaftaran</th>
        <th>Tanggal Daftar</th>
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