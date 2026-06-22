<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: login_admin.php");
    exit;
}

$id_admin = $_SESSION['id'];

$qAdmin = mysqli_query($conn, "SELECT * FROM users WHERE id='$id_admin'");
$admin = mysqli_fetch_assoc($qAdmin);

$nama_admin = $admin['nama_lengkap'] ?? 'Admin';
$foto_profil = $admin['foto_profil'] ?? '';

$totalPeserta = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='peserta'"));
$totalPending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='pending'"));
$totalTerverifikasi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='terverifikasi'"));
$totalDitolak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='ditolak'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan</title>

<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial, Helvetica, sans-serif;}
body{background:#f7f9fc;}
.container{display:flex;min-height:100vh;}

.sidebar{
    width:270px;
    background:linear-gradient(180deg,#8b5cf6,#6d28d9);
    color:white;
    padding:25px 15px;
}
.profile{text-align:center;margin-bottom:45px; cursor:pointer;}
.profile-icon{
    width:75px;height:75px;background:white;color:#7c3aed;
    border-radius:50%;margin:auto;display:flex;align-items:center;
    justify-content:center;font-size:42px;margin-bottom:12px;
}
.profile p{font-size:22px;}
.profile-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
}
.menu a{
    display:flex;align-items:center;gap:15px;color:white;text-decoration:none;
    padding:14px 15px;margin:16px 0;border-radius:10px;font-size:19px;
    border:2px solid transparent;
}
.menu a.active{background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.25);}
.icon{width:40px;min-width:40px;height:40px;display:flex;align-items:center;justify-content:center;font-size:26px;}
.logout{margin-top:90px;}

.content{flex:1;padding:30px 45px;}
.header h1{font-size:30px;color:#111827;margin-bottom:6px;}
.header p{color:#6b7280;margin-bottom:25px;}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.topbar-right{
    display:flex;
    align-items:center;
    gap:18px;
    color:#374151;
}

.topbar-right a{
    color:#374151;
    text-decoration:none;
}

.topbar-right i{
    font-size:24px;
}

.notif-top{
    color:#374151;
    text-decoration:none;
}

.admin-small{
    display:flex;
    align-items:center;
    gap:8px;
    font-weight:bold;
    color:#111827;
    text-decoration:none;
    cursor:pointer;
}

.admin-small img{
    width:36px;
    height:36px;
    border-radius:50%;
    object-fit:cover;
}

.admin-small i{
    font-size:30px;
    color:#7c3aed;
}

.wrapper{max-width:100%;}

.card{
    background:white;
    border-radius:14px;
    padding:25px;
    margin-bottom:20px;
    box-shadow:0 0 12px rgba(0,0,0,.06);
    border:2px solid #eef2f7;
}

.card h2{font-size:20px;margin-bottom:20px;color:#111827;}

.form-group{margin-bottom:18px;}
.form-group label{display:block;font-weight:bold;margin-bottom:8px;color:#374151;}
.form-group select{
    width:100%;height:48px;border:2px solid #e5e7eb;
    border-radius:8px;padding:0 14px;font-size:15px;outline:none;
}

.btn-show{
    background:#0057e7;color:white;border:none;border-radius:8px;
    padding:13px 30px;font-weight:bold;font-size:15px;cursor:pointer;
}

.summary{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.summary-card{
    padding:22px;
    border-radius:12px;
}

.summary-card h3{
    font-size:15px;
    margin-bottom:10px;
}

.summary-card p{
    font-size:28px;
    font-weight:bold;
}

.blue{background:#eef4ff;color:#1d7cff;}
.green{background:#ecfdf3;color:#16a34a;}
.orange{background:#fff7e8;color:#f5a623;}
.red{background:#fff0f0;color:#ef4444;}

.btn-area{
    display:flex;
    gap:18px;
    margin-top:25px;
}

.btn{
    text-decoration:none;
    border:none;
    color:white;
    border-radius:8px;
    padding:14px 22px;
    font-weight:bold;
    display:flex;
    align-items:center;
    gap:8px;
}

.btn-excel{background:#16a34a;}
.btn-pdf{background:#ef4444;}

.mobile-btn,.close-btn{display:none;}

@media(max-width:900px){
    .container{display:block;}
    .sidebar{
        position:fixed;left:-300px;top:0;height:100%;width:280px;
        z-index:1000;transition:.3s;
    }
    .sidebar.show{left:0;}
    .close-btn{
        display:block;position:absolute;top:12px;right:18px;
        background:none;border:none;color:white;font-size:35px;
    }
    .content{padding:20px;}
    .mobile-btn{
        display:flex;align-items:center;justify-content:center;
        width:45px;height:45px;background:white;border-radius:10px;
        box-shadow:0 2px 8px rgba(0,0,0,.1);
        font-size:28px;cursor:pointer;margin-bottom:15px;
    }
    .summary{grid-template-columns:1fr;}
    .btn-area{flex-direction:column;}
}
</style>
</head>

<body>

<div class="container">

<aside class="sidebar" id="sidebar">
    <button class="close-btn" onclick="toggleSidebar()">×</button>

    <div class="profile"
            onclick="window.location.href='profil_admin.php?from=laporan.php'">
            <div class="profile-icon">
               <?php if(!empty($foto_profil)){ ?>
                    <img src="uploads/profil/<?php echo $foto_profil; ?>?v=<?php echo time(); ?>">
                <?php } else { ?>
                    <i class='bx bx-user'></i>
                <?php } ?>
            </div>
            <p>Halo, <?php echo htmlspecialchars($nama_admin); ?></p>
        </div>

    <div class="menu">
        <a href="dashboard_admin.php">
            <span class="icon"><i class='bx bx-home'></i></span>
            <span>Dashboard</span>
        </a>

        <a href="kelola_peserta.php">
            <span class="icon"><i class='bx bx-group'></i></span>
            <span>Peserta</span>
        </a>

        <a href="verifikasi_peserta.php">
            <span class="icon"><i class='bx bx-shield'></i></span>
            <span>Verifikasi peserta</span>
        </a>

        <a href="jadwal_pendaftaran.php">
            <span class="icon"><i class='bx bx-calendar'></i></span>
            <span>Jadwal pendaftaran</span>
        </a>

        <a href="laporan.php" class="active">
            <span class="icon"><i class='bx bx-file-find'></i></span>
            <span>Laporan</span>
        </a>

        <a href="pengaturan.php">
            <span class="icon"><i class='bx bx-cog'></i></span>
            <span>Pengaturan</span>
        </a>

        <a href="logout_admin.php" class="logout">
            <span class="icon"><i class='bx bx-log-out'></i></span>
            <span>Logout</span>
        </a>
    </div>
</aside>

<main class="content">

    <div class="mobile-btn" onclick="toggleSidebar()">☰</div>

    <div class="topbar">
        <div class="header">
            <h1>Laporan</h1>
            <p>Cetak dan unduh laporan data peserta</p>
        </div>

        <div class="topbar-right">
            <span><i class='bx bx-calendar'></i> <?php echo date('d M Y'); ?></span>
            <a href="notifikasi_admin.php" class="notif-top">
                <i class='bx bx-bell'></i>
            </a>

            <a href="profil_admin.php?from=laporan.php" class="admin-small">
                <?php if(!empty($foto_profil)){ ?>
                    <img src="uploads/profil/<?php echo $foto_profil; ?>?v=<?php echo time(); ?>">
                <?php } else { ?>
                    <i class='bx bx-user-circle'></i>
                <?php } ?>
                <?php echo htmlspecialchars($nama_admin); ?>
            </a>
        </div>
    </div>

    <div class="wrapper">

        <div class="card">
            <h2>Jenis Laporan</h2>

            <div class="form-group">
                <label>Jenis Laporan</label>
                <select>
                    <option>Laporan Pendaftaran</option>
                </select>
            </div>

            <div class="form-group">
                <label>Periode</label>
                <select>
                    <option>Semua Periode</option>
                </select>
            </div>

            <button class="btn-show">Tampilkan</button>
        </div>

        <div class="card">
            <h2>Ringkasan Laporan</h2>

            <div class="summary">
                <div class="summary-card blue">
                    <h3>Total Peserta</h3>
                    <p><?php echo $totalPeserta; ?></p>
                </div>

                <div class="summary-card green">
                    <h3>Diterima</h3>
                    <p><?php echo $totalTerverifikasi; ?></p>
                </div>

                <div class="summary-card orange">
                    <h3>Menunggu</h3>
                    <p><?php echo $totalPending; ?></p>
                </div>

                <div class="summary-card red">
                    <h3>Ditolak</h3>
                    <p><?php echo $totalDitolak; ?></p>
                </div>
            </div>

            <div class="btn-area">
                <a href="export_excel.php" class="btn btn-excel">
                    <i class='bx bx-file'></i>
                    Export Excel
                </a>

                <a href="export_pdf.php" target="_blank" class="btn btn-pdf">
                    <i class='bx bx-file'></i>
                    Export PDF
                </a>
            </div>
        </div>

    </div>

</main>

</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("show");
}
</script>

</body>
</html>