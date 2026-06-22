<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit;
}

$id_admin = $_SESSION['id'];

$query = mysqli_query($conn, "
    SELECT * FROM users
    WHERE id='$id_admin'
");

$admin = mysqli_fetch_assoc($query);
$kembali = $_GET['from'] ?? 'dashboard_admin.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Admin</title>

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f5f7fb;
}

.container{
    max-width:900px;
    margin:40px auto;
    padding:20px;
}

.card{
    background:white;
    border-radius:20px;
    padding:35px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.header{
    text-align:center;
    margin-bottom:35px;
}

.foto{
    width:120px;
    height:120px;
    border-radius:50%;
    overflow:hidden;
    margin:0 auto;
    border:4px solid #8b5cf6;
    display:flex;
    justify-content:center;
    align-items:center;
}

.foto img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.foto i{
    font-size:120px;
    color:#8b5cf6;
}

.header h2{
    margin-top:15px;
    color:#111827;
}

.header p{
    color:#6b7280;
}

.data{
    display:grid;
    grid-template-columns:200px 1fr;
    gap:15px;
    margin-top:20px;
}

.label{
    font-weight:bold;
    color:#374151;
}

.value{
    color:#111827;
}

.btn-area{
    margin-top:30px;
    display:flex;
    gap:15px;
}

.btn{
    text-decoration:none;
    padding:12px 20px;
    border-radius:10px;
    font-weight:bold;
}

.back{
    background:#e5e7eb;
    color:#111827;
}

.edit{
    background:#8b5cf6;
    color:white;
}

@media(max-width:700px){

    .data{
        grid-template-columns:1fr;
        gap:8px;
    }

}

</style>
</head>
<body>

<div class="container">

    <div class="card">

        <div class="header">

            <div class="foto">

                <?php if(!empty($admin['foto_profil'])){ ?>

                    <img src="uploads/profil/<?php echo $admin['foto_profil']; ?>">

                <?php } else { ?>

                    <i class='bx bx-user-circle'></i>

                <?php } ?>

            </div>

            <h2><?php echo htmlspecialchars($admin['nama_lengkap']); ?></h2>
            <p>Administrator Sistem Olimpiade</p>

        </div>

        <div class="data">
            <div class="label">Username</div>
            <div class="value">
                <?php echo htmlspecialchars($admin['username']); ?>
            </div>

            <div class="label">Nama Lengkap</div>
            <div class="value">
                <?php echo htmlspecialchars($admin['nama_lengkap']); ?>
            </div>

            <div class="label">Email</div>
            <div class="value">
                <?php echo htmlspecialchars($admin['email']); ?>
            </div>

            <div class="label">No HP</div>
            <div class="value">
                <?php echo htmlspecialchars($admin['no_hp']); ?>
            </div>

            <div class="label">Role</div>
            <div class="value">
                <?php echo htmlspecialchars($admin['role']); ?>
            </div>

            <div class="label">Status Akun</div>
            <div class="value">
                <?php echo htmlspecialchars($admin['status']); ?>
            </div>

            <div class="label">Tanggal Dibuat</div>
            <div class="value">
                <?php echo htmlspecialchars($admin['created_at']); ?>
            </div>
        </div>

        <div class="btn-area">
            <a href="<?php echo htmlspecialchars($kembali); ?>" class="btn back">
                Kembali
            </a>

            <a href="edit_profil_admin.php" class="btn edit">
                Edit Profil
            </a>
        </div>

    </div>

</div>

</body>
</html>