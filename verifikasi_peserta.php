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

$qList = mysqli_query($conn, "
SELECT 
    p.id AS pendaftaran_id,
    p.user_id,
    p.tanggal_daftar,
    p.status,
    f.nama_lengkap,
    f.nisn,
    f.jenjang,
    f.bidang_olimpiade
FROM pendaftaran p
LEFT JOIN formulir_pendaftaran f ON p.user_id = f.id_user
ORDER BY p.id DESC
");

$id_detail = $_GET['id'] ?? null;

if ($id_detail == null) {
    $first = mysqli_fetch_assoc($qList);
    $id_detail = $first['pendaftaran_id'] ?? 0;
    mysqli_data_seek($qList, 0);
}

$qDetail = mysqli_query($conn, "
SELECT 
    p.id AS pendaftaran_id,
    p.user_id,
    p.tanggal_daftar,
    p.status,
    f.*
FROM pendaftaran p
LEFT JOIN formulir_pendaftaran f ON p.user_id = f.id_user
WHERE p.id='$id_detail'
LIMIT 1
");

$detail = mysqli_fetch_assoc($qDetail);

$qDokumen = mysqli_query($conn, "
SELECT * FROM dokumen_peserta
WHERE pendaftaran_id='$id_detail'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Verifikasi Peserta</title>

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

.profile-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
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

.content{
    flex:1;
    padding:30px 45px;
}

.mobile-btn{
    display:none;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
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
}

.topbar-right i{
    font-size:28px;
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

.main-grid{
    display:grid;
    grid-template-columns:330px 1fr;
    gap:22px;
}

.list-box,
.detail-box{
    background:white;
    border-radius:14px;
    padding:22px;
    box-shadow:0 0 12px rgba(0,0,0,0.06);
    border:2px solid #eef2f7;
}

.peserta-card{
    display:flex;
    gap:14px;
    padding:15px;
    border:2px solid #e5e7eb;
    border-radius:12px;
    margin-bottom:14px;
    text-decoration:none;
    color:#111827;
}

.peserta-card:hover,
.peserta-card.active{
    background:#eef4ff;
    border-color:#bfdbfe;
}

.peserta-card i{
    font-size:32px;
    color:#7c3aed;
}

.peserta-card h3{
    font-size:16px;
    margin-bottom:5px;
}

.peserta-card p{
    font-size:14px;
    color:#6b7280;
    line-height:1.5;
}

.status-small{
    display:inline-block;
    margin-top:6px;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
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

.detail-title{
    font-size:27px;
    margin-bottom:25px;
    color:#111827;
}

.detail-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:28px;
    margin-bottom:25px;
}

.section-title{
    margin-bottom:18px;
    color:#111827;
}

.data-row{
    display:grid;
    grid-template-columns:150px 15px 1fr;
    margin-bottom:14px;
    color:#374151;
    font-size:15px;
}

.doc-card{
    border:2px solid #e5e7eb;
    border-radius:10px;
    padding:14px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:12px;
}

.doc-card span{
    display:flex;
    align-items:center;
    gap:10px;
}

.doc-card i{
    font-size:24px;
    color:#7c3aed;
}

.doc-card a{
    color:#2563eb;
    font-weight:bold;
    text-decoration:none;
}

textarea{
    width:100%;
    height:130px;
    border:2px solid #e5e7eb;
    border-radius:10px;
    padding:15px;
    resize:none;
    outline:none;
    font-size:15px;
    margin-bottom:25px;
}

.action-area{
    display:flex;
    justify-content:flex-end;
    gap:20px;
}

.btn{
    width:150px;
    height:50px;
    border:none;
    border-radius:8px;
    color:white;
    font-size:17px;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
}

.btn-tolak{
    background:#ef4444;
}

.btn-terima{
    background:#16a34a;
}

.empty{
    background:white;
    padding:40px;
    border-radius:14px;
    text-align:center;
    color:#6b7280;
}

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

    .topbar-right{
        display:none;
    }

    .main-grid{
        grid-template-columns:1fr;
    }

    .detail-grid{
        grid-template-columns:1fr;
    }

    .action-area{
        flex-direction:column;
    }

    .btn{
        width:100%;
    }
}
</style>
</head>

<body>

<div class="container">

    <aside class="sidebar" id="sidebar">

        <button class="close-btn" onclick="toggleSidebar()">×</button>

        <div class="profile"
            onclick="window.location.href='profil_admin.php?from=verifikasi_peserta.php'">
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

            <a href="verifikasi_peserta.php" class="active">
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
                <h1>Verifikasi Peserta</h1>
                <p>Periksa dan verifikasi pendaftaran peserta</p>
            </div>

            <div class="topbar-right">
                <span><i class='bx bx-calendar'></i> <?php echo date('d M Y'); ?></span>
                <a href="notifikasi_admin.php" class="notif-top">
                    <i class='bx bx-bell'></i>
                </a>

                <a href="profil_admin.php?from=verifikasi_peserta.php" class="admin-small">
                    <?php if(!empty($foto_profil)){ ?>
                        <img src="uploads/profil/<?php echo $foto_profil; ?>?v=<?php echo time(); ?>">
                    <?php } else { ?>
                        <i class='bx bx-user-circle'></i>
                    <?php } ?>
                    <?php echo htmlspecialchars($nama_admin); ?>
                </a>
            </div>
        </div>

        <?php if($detail){ ?>

        <div class="main-grid">

            <div class="list-box">

                <?php while($row = mysqli_fetch_assoc($qList)){ ?>

                    <a class="peserta-card <?php echo ((int)$row['pendaftaran_id'] == (int)$id_detail) ? 'active' : ''; ?>"
                        href="verifikasi_peserta.php?id=<?php echo $row['pendaftaran_id']; ?>">

                        <i class='bx bx-user-circle'></i>

                        <div>
                            <h3><?php echo htmlspecialchars($row['nama_lengkap'] ?? '-'); ?></h3>

                            <p>
                                <?php echo htmlspecialchars($row['jenjang'] ?? '-'); ?> -
                                <?php echo htmlspecialchars($row['bidang_olimpiade'] ?? '-'); ?><br>
                                <?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?>
                            </p>

                            <span class="status-small <?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </div>

                    </a>

                <?php } ?>

            </div>

            <div class="detail-box">

                <h2 class="detail-title">
                    <?php echo htmlspecialchars($detail['nama_lengkap'] ?? '-'); ?>
                </h2>

                <div class="detail-grid">

                    <div>
                        <h3 class="section-title">Data Pendaftaran</h3>

                        <div class="data-row">
                            <span>NISN</span><span>:</span>
                            <strong><?php echo htmlspecialchars($detail['nisn'] ?? '-'); ?></strong>
                        </div>

                        <div class="data-row">
                            <span>Jenjang</span><span>:</span>
                            <strong><?php echo htmlspecialchars($detail['jenjang'] ?? '-'); ?></strong>
                        </div>

                        <div class="data-row">
                            <span>Bidang</span><span>:</span>
                            <strong><?php echo htmlspecialchars($detail['bidang_olimpiade'] ?? '-'); ?></strong>
                        </div>

                        <div class="data-row">
                            <span>Tanggal Daftar</span><span>:</span>
                            <strong><?php echo date('d M Y', strtotime($detail['tanggal_daftar'])); ?></strong>
                        </div>

                        <div class="data-row">
                            <span>Status</span><span>:</span>
                            <strong><?php echo ucfirst($detail['status']); ?></strong>
                        </div>
                    </div>

                    <div>
                        <h3 class="section-title">Dokumen yang Diunggah</h3>

                        <?php if(mysqli_num_rows($qDokumen) > 0){ ?>

                            <?php while($dok = mysqli_fetch_assoc($qDokumen)){ ?>

                                <div class="doc-card">
                                    <span>
                                        <i class='bx bx-file'></i>
                                        <?php echo htmlspecialchars($dok['jenis_dokumen']); ?>
                                    </span>

                                    <a href="uploads/<?php echo htmlspecialchars($dok['file_path']); ?>" target="_blank">
                                        Lihat
                                    </a>
                                </div>

                            <?php } ?>

                        <?php } else { ?>

                            <p style="color:#6b7280;">Belum ada dokumen yang diunggah.</p>

                        <?php } ?>

                    </div>

                </div>

                <h3 class="section-title">Catatan Verifikasi</h3>

                <textarea placeholder="Tulis catatan opsional..."></textarea>

                <div class="action-area">

                    <a class="btn btn-tolak"
                       href="proses_verifikasi.php?id=<?php echo $detail['pendaftaran_id']; ?>&aksi=tolak"
                       onclick="return confirm('Tolak pendaftaran ini?')">
                        Tolak
                    </a>

                    <a class="btn btn-terima"
                       href="proses_verifikasi.php?id=<?php echo $detail['pendaftaran_id']; ?>&aksi=terima"
                       onclick="return confirm('Terima pendaftaran ini?')">
                        Terima
                    </a>

                </div>

            </div>

        </div>

        <?php } else { ?>

            <div class="empty">
                <h2>Belum ada data peserta</h2>
                <p>Data peserta akan muncul setelah peserta mengisi formulir pendaftaran.</p>
            </div>

        <?php } ?>

    </main>

</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("show");
}
</script>

</body>
</html>