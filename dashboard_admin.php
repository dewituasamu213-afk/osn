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

$qPending = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='pending'");
$totalPending = mysqli_num_rows($qPending);

$qTerverifikasi = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='terverifikasi'");
$totalTerverifikasi = mysqli_num_rows($qTerverifikasi);

$qDitolak = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='ditolak'");
$totalDitolak = mysqli_num_rows($qDitolak);

$qTerbaru = mysqli_query($conn, "
SELECT 
    p.id,
    p.nomor_pendaftaran,
    p.tanggal_daftar,
    p.status,
    f.nama_lengkap,
    f.jenjang,
    f.bidang_olimpiade
FROM pendaftaran p
LEFT JOIN formulir_pendaftaran f ON p.user_id = f.id_user
ORDER BY p.id DESC
LIMIT 5
");

$qGrafik = mysqli_query($conn, "
    SELECT f.bidang_olimpiade, COUNT(*) AS total
    FROM pendaftaran p
    LEFT JOIN formulir_pendaftaran f ON p.user_id = f.id_user
    GROUP BY f.bidang_olimpiade
");

$dataGrafik = [];
$maxTotal = 1;

while($g = mysqli_fetch_assoc($qGrafik)){
    $dataGrafik[] = $g;
    if($g['total'] > $maxTotal){
        $maxTotal = $g['total'];
    }
}
$qJadwal = mysqli_query($conn, "SELECT * FROM jadwal_pendaftaran LIMIT 1");
$jadwal = mysqli_fetch_assoc($qJadwal);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f7f9fc;
}

.container{
    display:flex;
    min-height:100vh;
}

/* SIDEBAR */
.sidebar{
    width:270px;
    background:linear-gradient(180deg,#8b5cf6,#6d28d9);
    color:white;
    padding:25px 15px;
    position:relative;
}

.close-btn{
    display:none;
}

.profile{
    text-align:center;
    margin-bottom:45px;
    cursor:pointer;
}

.profile-icon{
    width:75px;
    height:75px;
    background:white;
    color:#7c3aed;
    border-radius:50%;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:42px;
    margin-bottom:12px;
}

.profile p{
    font-size:22px;
}

.profile-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
}

.menu a{
    display:flex;
    align-items:center;
    gap:15px;
    color:white;
    text-decoration:none;
    padding:14px 15px;
    margin:16px 0;
    border-radius:10px;
    font-size:19px;
    border:2px solid transparent;
}

.menu a.active{
    background:rgba(255,255,255,0.15);
    border-color:rgba(255,255,255,0.25);
}

.icon{
    width:40px;
    min-width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:26px;
}

.logout{
    margin-top:90px;
}

/* CONTENT */
.content{
    flex:1;
    padding:30px 45px;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.topbar-left h1{
    font-size:30px;
    color:#111827;
    margin-bottom:6px;
}

.topbar-left p{
    color:#6b7280;
}

.topbar-right{
    display:flex;
    align-items:center;
    gap:18px;
    color:#374151;
    font-size:16px;
}

.topbar-right a{
    color:#374151;
    text-decoration:none;
}

.notif{
    font-size:28px;
    cursor:pointer;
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
    width:38px;
    height:38px;
    border-radius:50%;
    object-fit:cover;
}

.admin-small i{
    font-size:38px;
    color:#7c3aed;
}

.mobile-btn{
    display:none;
}



/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
    margin-bottom:25px;
}

.card{
    background:white;
    border-radius:14px;
    padding:22px;
    display:flex;
    align-items:center;
    gap:18px;
    box-shadow:0 0 12px rgba(0,0,0,0.06);
    border:2px solid #eef2f7;
}

.card-icon{
    width:60px;
    height:60px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
}

.blue{
    background:#eef4ff;
    color:#1d7cff;
}

.orange{
    background:#fff7e8;
    color:#f5a623;
}

.green{
    background:#ecfdf3;
    color:#22b573;
}

.red{
    background:#fff0f0;
    color:#ef4444;
}

.card-info h3{
    font-size:25px;
    color:#111827;
}

.card-info p{
    color:#6b7280;
    font-size:14px;
}

/* MAIN GRID */
.main-grid{
    display:grid;
    grid-template-columns:1.3fr 1fr;
    gap:20px;
    margin-bottom:25px;
}

.box{
    background:white;
    border-radius:14px;
    padding:24px;
    box-shadow:0 0 12px rgba(0,0,0,0.06);
    border:2px solid #eef2f7;
}

.box h2{
    font-size:20px;
    margin-bottom:20px;
    color:#111827;
}

/* CHART */
.chart-row{
    display:flex;
    align-items:end;
    gap:22px;
    height:230px;
    padding-top:20px;
}

.bar-item{
    flex:1;
    text-align:center;
}

.bar{
    width:100%;
    max-width:55px;
    margin:auto;
    background:#1d7cff;
    border-radius:8px 8px 0 0;
}

.bar-item span{
    display:block;
    margin-top:10px;
    font-size:13px;
    color:#374151;
}

/* INFO */
.info-list{
    display:grid;
    gap:20px;
}

.info-item{
    display:flex;
    gap:15px;
    align-items:flex-start;
}

.info-icon{
    width:45px;
    height:45px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:23px;
}

.info-item h4{
    color:#111827;
    margin-bottom:5px;
}

.info-item p{
    color:#6b7280;
    font-size:14px;
}

/* TABLE */
.table-box{
    background:white;
    border-radius:14px;
    padding:24px;
    box-shadow:0 0 12px rgba(0,0,0,0.06);
    border:2px solid #eef2f7;
}

.table-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
}

.table-header h2{
    font-size:20px;
}

.btn-see{
    background:#eef4ff;
    color:#1d7cff;
    border:none;
    padding:9px 16px;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:14px;
    border-bottom:1px solid #e5e7eb;
    text-align:left;
    font-size:14px;
}

th{
    color:#374151;
    background:#f8fafc;
}

.badge-status{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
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

.action{
    color:#1d7cff;
    font-size:22px;
    text-decoration:none;
}

/* MOBILE */
@media(max-width:900px){
    .container{
        display:block;
    }

    .sidebar{
        position:fixed;
        left:-300px;
        top:0;
        height:100%;
        width:280px;
        z-index:1000;
        transition:0.3s;
    }

    .sidebar.show{
        left:0;
    }

    .close-btn{
        display:block;
        position:absolute;
        top:12px;
        right:18px;
        background:none;
        border:none;
        color:white;
        font-size:35px;
        cursor:pointer;
    }

    .content{
        padding:20px;
    }

    .mobile-btn{
        display:flex;
        align-items:center;
        justify-content:center;
        width:45px;
        height:45px;
        background:white;
        border-radius:10px;
        box-shadow:0 2px 8px rgba(0,0,0,0.1);
        font-size:28px;
        cursor:pointer;
        margin-bottom:15px;
    }

    .topbar{
        align-items:flex-start;
        gap:15px;
    }

    .topbar-right{
        display:none;
    }

    .cards{
        grid-template-columns:1fr;
    }

    .main-grid{
        grid-template-columns:1fr;
    }

    table{
        min-width:700px;
    }

    .table-scroll{
        overflow-x:auto;
    }
}
</style>
</head>

<body>

<div class="container">

    <aside class="sidebar" id="sidebar">

        <button class="close-btn" onclick="toggleSidebar()">×</button>

        <div class="profile" onclick="window.location.href='profil_admin.php'">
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
            <a href="dashboard_admin.php" class="active">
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

            <a href="laporan.php">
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
            <div class="topbar-left">
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <?php echo htmlspecialchars($nama_admin); ?> 👋</p>
            </div>

            <div class="topbar-right">
                <span><i class='bx bx-calendar'></i> <?php echo date('d M Y'); ?></span>
                <a href="notifikasi_admin.php" class="notif">
                    <i class='bx bx-bell'></i>
                </a>

                <a href="profil_admin.php?from=dashboard_admin.php" class="admin-small">
                    <?php if(!empty($foto_profil)){ ?>
                        <img src="uploads/profil/<?php echo $foto_profil; ?>?v=<?php echo time(); ?>">
                    <?php } else { ?>
                        <i class='bx bx-user-circle'></i>
                    <?php } ?>

                    <?php echo htmlspecialchars($nama_admin); ?>
                </a>
            </div>
        
        </div>


        <section class="cards">

            <div class="card">
                <div class="card-icon blue">
                    <i class='bx bx-group'></i>
                </div>
                <div class="card-info">
                    <h3><?php echo $totalPeserta; ?></h3>
                    <p>Total Peserta</p>
                </div>
            </div>

            <div class="card">
                <div class="card-icon orange">
                    <i class='bx bx-time-five'></i>
                </div>
                <div class="card-info">
                    <h3><?php echo $totalPending; ?></h3>
                    <p>Menunggu Verifikasi</p>
                </div>
            </div>

            <div class="card">
                <div class="card-icon green">
                    <i class='bx bx-check'></i>
                </div>
                <div class="card-info">
                    <h3><?php echo $totalTerverifikasi; ?></h3>
                    <p>Diterima</p>
                </div>
            </div>

            <div class="card">
                <div class="card-icon red">
                    <i class='bx bx-x'></i>
                </div>
                <div class="card-info">
                    <h3><?php echo $totalDitolak; ?></h3>
                    <p>Ditolak</p>
                </div>
            </div>

        </section>

        <section class="main-grid">

            <div class="box">
                <h2>Pendaftaran per Bidang Olimpiade</h2>

                <div class="chart-row">
                    <?php if(count($dataGrafik) > 0){ ?>
                        <?php foreach($dataGrafik as $g){ 
                            $tinggi = ($g['total'] / $maxTotal) * 170;
                        ?>
                            <div class="bar-item">
                                <div class="bar" style="height:<?php echo $tinggi; ?>px;"></div>
                                <span>
                                    <?php echo htmlspecialchars($g['bidang_olimpiade'] ?? 'Belum Diisi'); ?>
                                    <br>
                                    <?php echo $g['total']; ?>
                                </span>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p>Belum ada data bidang olimpiade</p>
                    <?php } ?>
                </div>
            </div>

            <div class="box">
                <h2>Informasi Penting</h2>

                <div class="info-list">

                    <div class="info-item">
                        <div class="info-icon blue">
                            <i class='bx bx-bell'></i>
                        </div>
                        <div>
                            <h4>Pendaftaran Dibuka</h4>
                            <p>
                                <?php echo date('d M Y', strtotime($jadwal['pendaftaran_buka'])); ?>
                                -
                                <?php echo date('d M Y', strtotime($jadwal['pendaftaran_tutup'])); ?>
                            </p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon orange">
                            <i class='bx bx-time-five'></i>
                        </div>
                        <div>
                            <h4>Verifikasi Berlangsung</h4>
                            <p>
                                <?php echo date('d M Y', strtotime($jadwal['verifikasi_mulai'])); ?>
                                -
                                <?php echo date('d M Y', strtotime($jadwal['verifikasi_selesai'])); ?>
                            </p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon green">
                            <i class='bx bx-check-circle'></i>
                        </div>
                        <div>
                            <h4>Pengumuman Final</h4>
                            <p>
                                <?php echo date('d M Y', strtotime($jadwal['pengumuman_final'])); ?>
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </section>

        <section class="table-box">

            <div class="table-header">
                <h2>Pendaftaran Terbaru</h2>
                <button class="btn-see" onclick="window.location.href='kelola_peserta.php'">
                    Lihat Semua
                </button>
            </div>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>Jenjang</th>
                            <th>Bidang Olimpiade</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        if(mysqli_num_rows($qTerbaru) > 0){
                            while($row = mysqli_fetch_assoc($qTerbaru)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_lengkap'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['jenjang'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['bidang_olimpiade'] ?? '-'); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                            <td>
                                <span class="badge-status <?php echo $row['status']; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a class="action" href="detail_peserta.php?id=<?php echo $row['id']; ?>">
                                    <i class='bx bx-show'></i>
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr>
                            <td colspan="7" style="text-align:center;">Belum ada data pendaftaran</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </section>

    </main>

</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("show");
}
</script>

</body>
</html>