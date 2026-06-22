<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login_peserta.php");
    exit;
}

$id_user = (int) $_SESSION['id'];

/* Ambil data pengguna */
$queryUser = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$id_user' LIMIT 1"
);

$user = mysqli_fetch_assoc($queryUser);

$nama_peserta = $user['nama_lengkap'] ?? 'Peserta';
$foto_profil = $user['foto_profil'];
$jumlah_notifikasi = 1;

/* Ambil pendaftaran terakhir milik peserta */
$queryPendaftaran = mysqli_query(
    $conn,
    "SELECT * FROM pendaftaran
     WHERE user_id='$id_user'
     ORDER BY id DESC
     LIMIT 1"
);

$pendaftaran = mysqli_fetch_assoc($queryPendaftaran);

/* Fungsi tanggal Indonesia */
function tanggalIndonesia($tanggal)
{
    if (empty($tanggal)) {
        return '-';
    }

    $bulan = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    $waktu = strtotime($tanggal);

    return date('d', $waktu) . ' ' .
           $bulan[(int) date('m', $waktu)] . ' ' .
           date('Y H:i', $waktu);
}

/* Status default */
$status_database = $pendaftaran['status'] ?? 'belum_ada';
$tanggal_daftar = $pendaftaran['tanggal_daftar'] ?? null;
$nomor_pendaftaran = $pendaftaran['nomor_pendaftaran'] ?? '-';

$judul_status = 'Belum Ada Pendaftaran';
$deskripsi_status = 'Silakan isi formulir pendaftaran terlebih dahulu.';
$ikon_status = 'bx-file';
$class_status = 'status-gray';

$step1 = 'pending';
$step2 = 'pending';
$step3 = 'pending';
$step4 = 'pending';

/* Atur tampilan berdasarkan status database */
if ($status_database === 'pending') {
    $judul_status = 'Belum Diverifikasi';
    $deskripsi_status = 'Pendaftaran Anda sedang diperiksa oleh panitia.';
    $ikon_status = 'bx-time-five';
    $class_status = 'status-orange';

    $step1 = 'done';
    $step2 = 'active';
    $step3 = 'pending';
    $step4 = 'pending';

} elseif ($status_database === 'terverifikasi') {
    $judul_status = 'Pendaftaran Terverifikasi';
    $deskripsi_status = 'Data dan dokumen pendaftaran Anda telah diverifikasi.';
    $ikon_status = 'bx-check-shield';
    $class_status = 'status-green';

    $step1 = 'done';
    $step2 = 'done';
    $step3 = 'done';
    $step4 = 'done';

} elseif ($status_database === 'ditolak') {
    $judul_status = 'Pendaftaran Ditolak';
    $deskripsi_status = 'Pendaftaran Anda belum dapat diterima. Silakan periksa kembali data dan dokumen.';
    $ikon_status = 'bx-x-circle';
    $class_status = 'status-red';

    $step1 = 'done';
    $step2 = 'rejected';
    $step3 = 'pending';
    $step4 = 'pending';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Status Verifikasi</title>

<link
    href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
    rel="stylesheet"
>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f7f9fc;
    color:#111827;
}

.container{
    display:flex;
    min-height:100vh;
}

/* ================= SIDEBAR ================= */

.sidebar{
    width:270px;
    min-width:270px;
    min-height:100vh;
    background:linear-gradient(180deg,#1d7cff,#0059d6);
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
    margin:auto;
    margin-bottom:12px;
    background:white;
    color:#1d7cff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:42px;
}

.profile-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
}

.profile-icon i{
    font-size:42px;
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
    border:2px solid transparent;
    font-size:19px;
    transition:0.25s;
}

.menu a:hover{
    background:rgba(255,255,255,0.10);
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

/* ================= CONTENT ================= */

.content{
    flex:1;
    min-width:0;
    padding:30px 45px;
}

.topbar{
    width:100%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    margin-bottom:30px;
}

.topbar-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.topbar-left h1{
    font-size:30px;
    color:#111827;
}

.topbar-right{
    display:flex;
    align-items:center;
    gap:20px;
}

.welcome{
    font-size:16px;
    color:#555;
}

.notif{
    position:relative;
    font-size:30px;
    color:#333;
    cursor:pointer;
}

.badge{
    position:absolute;
    top:-5px;
    right:-8px;
    width:18px;
    height:18px;
    background:#ef4444;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
}

.mobile-btn{
    display:none;
}

/* ================= STATUS CONTENT ================= */

.status-wrapper{
    width:100%;
}

.status-header{
    margin-bottom:25px;
}

.status-header h2{
    font-size:25px;
    color:#111827;
    margin-bottom:8px;
}

.status-header p{
    color:#6b7280;
    font-size:16px;
}

.status-summary{
    width:100%;
    min-height:140px;
    background:white;
    border:2px solid #e5e7eb;
    border-radius:14px;
    padding:20px 25px;
    display:flex;
    align-items:center;
    gap:28px;
    box-shadow:0 3px 14px rgba(0,0,0,0.04);
    margin-bottom:22px;
}

.status-icon{
    width:80px;
    min-width:80px;
    height:80px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
}

.status-orange .status-icon{
    background:#fff7e8;
    color:#f5a623;
}

.status-green .status-icon{
    background:#ecfdf3;
    color:#22b573;
}

.status-red .status-icon{
    background:#fff0f0;
    color:#ef4444;
}

.status-gray .status-icon{
    background:#f3f4f6;
    color:#9ca3af;
}

.status-text{
    flex:1;
}

.status-text h3{
    font-size:20px;
    margin-bottom:8px;
}

.status-orange .status-text h3{
    color:#f5a623;
}

.status-green .status-text h3{
    color:#22a85a;
}

.status-red .status-text h3{
    color:#ef4444;
}

.status-gray .status-text h3{
    color:#6b7280;
}

.status-description{
    color:#374151;
    font-size:15px;
    line-height:1.5;
    margin-bottom:16px;
}

.status-meta{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:10px 25px;
    color:#6b7280;
    font-size:14px;
}

.status-meta strong{
    color:#374151;
}

/* ================= TIMELINE ================= */

.timeline-box{
    width:100%;
    background:white;
    border:2px solid #e5e7eb;
    border-radius:14px;
    padding:35px 38px;
    box-shadow:0 3px 14px rgba(0,0,0,0.04);
}

.timeline-item{
    position:relative;
    display:flex;
    gap:22px;
    min-height:105px;
}

.timeline-item:last-child{
    min-height:auto;
}

.timeline-left{
    position:relative;
    width:44px;
    min-width:44px;
    display:flex;
    justify-content:center;
}

.timeline-circle{
    position:relative;
    z-index:2;
    width:42px;
    height:42px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:19px;
    font-weight:bold;
    background:#cbd5e1;
    color:white;
}

.timeline-line{
    position:absolute;
    top:40px;
    width:3px;
    height:calc(100% - 2px);
    background:#cbd5e1;
}

.timeline-item:last-child .timeline-line{
    display:none;
}

.timeline-item.done .timeline-circle{
    background:#22b573;
}

.timeline-item.done .timeline-line{
    background:#22b573;
}

.timeline-item.active .timeline-circle{
    background:#f5a623;
}

.timeline-item.rejected .timeline-circle{
    background:#ef4444;
}

.timeline-content{
    padding-top:5px;
    padding-bottom:28px;
}

.timeline-content h4{
    font-size:18px;
    color:#1f2937;
    margin-bottom:7px;
}

.timeline-content p{
    color:#6b7280;
    font-size:15px;
    line-height:1.5;
}

.timeline-date{
    margin-top:6px;
    font-size:13px !important;
    color:#9ca3af !important;
}

/* ================= INFORMATION ================= */

.info-box{
    width:100%;
    margin-top:24px;
    background:#edf5ff;
    border-radius:12px;
    padding:22px 25px;
    display:flex;
    align-items:flex-start;
    gap:15px;
    color:#374151;
}

.info-box i{
    color:#1d7cff;
    font-size:27px;
    margin-top:1px;
}

.info-box h4{
    font-size:17px;
    margin-bottom:7px;
}

.info-box p{
    font-size:14px;
    line-height:1.6;
    color:#5b6472;
}

/* ================= TABLET ================= */

@media(max-width:1050px){
    .content{
        padding:28px;
    }

    .status-summary{
        padding:25px;
    }

    .status-icon{
        width:100px;
        min-width:100px;
        height:100px;
        font-size:55px;
    }
}

/* ================= MOBILE ================= */

@media(max-width:800px){
    .container{
        display:block;
    }

    .sidebar{
        position:fixed;
        top:0;
        left:-300px;
        width:280px;
        min-width:280px;
        height:100%;
        overflow-y:auto;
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
        border:none;
        background:none;
        color:white;
        font-size:35px;
        cursor:pointer;
    }

    .content{
        width:100%;
        padding:20px;
    }

    .mobile-btn{
        width:45px;
        height:45px;
        display:flex;
        align-items:center;
        justify-content:center;
        background:white;
        border-radius:10px;
        box-shadow:0 2px 8px rgba(0,0,0,0.10);
        font-size:28px;
        cursor:pointer;
    }

    .topbar-left h1{
        font-size:22px;
    }

    .welcome{
        display:none;
    }

    .status-header h2{
        font-size:22px;
    }

    .status-summary{
    min-height:140px;
    padding:20px 25px;
    }

    .status-icon{
    width:80px;
    height:80px;
    font-size:40px;
    }

    .status-text h3{
    font-size:22px;
    }

    .status-description{
        font-size:15px;
    }

    .status-meta{
        flex-direction:column;
        align-items:flex-start;
        gap:8px;
    }

    .timeline-box{
    padding:25px;
    }

    .timeline-item{
        gap:15px;
    }

    .timeline-content h4{
        font-size:16px;
    }

    .timeline-content p{
        font-size:14px;
    }

    .info-box{
        padding:19px;
    }
}

@media(max-width:480px){
    .content{
        padding:15px;
    }

    .topbar{
        margin-bottom:22px;
    }

    .topbar-left{
        gap:10px;
    }

    .topbar-left h1{
        font-size:19px;
    }

    .mobile-btn{
        width:40px;
        height:40px;
        font-size:24px;
    }

    .notif{
        font-size:27px;
    }

    .status-summary{
        padding:20px 16px;
    }

    .timeline-box{
        padding:24px 15px;
    }

    .timeline-circle{
        width:38px;
        height:38px;
        font-size:16px;
    }

    .timeline-left{
        width:38px;
        min-width:38px;
    }
}
</style>
</head>

<body>

<div class="container">

    <aside class="sidebar" id="sidebar">

        <button class="close-btn" onclick="toggleSidebar()">×</button>

        <div
            class="profile"
            onclick="window.location.href='profil.php'">
        
            <div class="profile-icon">
                <?php if(!empty($foto_profil)){ ?>
                    <img src="uploads/profil/<?php echo $foto_profil; ?>?v=<?php echo time(); ?>">
                <?php } else { ?>
                    <i class='bx bx-user'></i>
                <?php } ?>
            </div>

            <p>
                Halo, <?php echo htmlspecialchars($nama_peserta); ?>
            </p>
        </div>

        <div class="menu">

            <a href="dashboard_peserta.php">
                <span class="icon">
                    <i class="bx bx-home"></i>
                </span>
                <span>Dashboard</span>
            </a>

            <a href="formulir.php">
                <span class="icon">
                    <i class="bx bx-file"></i>
                </span>
                <span>Formulir pendaftaran</span>
            </a>

            <a href="upload.php">
                <span class="icon">
                    <i class="bx bx-folder-open"></i>
                </span>
                <span>Upload dokumen</span>
            </a>

            <a href="status.php" class="active">
                <span class="icon">
                    <i class="bx bx-shield"></i>
                </span>
                <span>Status verifikasi</span>
            </a>

            <a href="bukti.php">
                <span class="icon">
                    <i class="bx bx-id-card"></i>
                </span>
                <span>Bukti pendaftaran</span>
            </a>

            <a href="logout.php" class="logout">
                <span class="icon">
                    <i class="bx bx-log-out"></i>
                </span>
                <span>Logout</span>
            </a>

        </div>

    </aside>

    <main class="content">

        <div class="topbar">

            <div class="topbar-left">

                <div class="mobile-btn" onclick="toggleSidebar()">
                    <i class="bx bx-menu"></i>
                </div>

                <h1>Status Verifikasi</h1>

            </div>

            <div class="topbar-right">

                <span class="welcome">
                    Halo, <?php echo htmlspecialchars($nama_peserta); ?>
                </span>

                <div
                    class="notif"
                    onclick="window.location.href='notifikasi.php'"
                >
                    <i class="bx bx-bell"></i>

                    <?php if ($jumlah_notifikasi > 0) { ?>
                        <div class="badge">
                            <?php echo $jumlah_notifikasi; ?>
                        </div>
                    <?php } ?>

                </div>

            </div>

        </div>

        <section class="status-wrapper">

            <div class="status-header">
                <p>Lihat status verifikasi pendaftaran Anda.</p>
            </div>

            <div class="status-summary <?php echo $class_status; ?>">

                <div class="status-icon">
                    <i class="bx <?php echo $ikon_status; ?>"></i>
                </div>

                <div class="status-text">

                    <h3>
                        <?php echo htmlspecialchars($judul_status); ?>
                    </h3>

                    <p class="status-description">
                        <?php echo htmlspecialchars($deskripsi_status); ?>
                    </p>

                    <div class="status-meta">

                        <span>
                            Nomor pendaftaran:
                            <strong>
                                <?php echo htmlspecialchars($nomor_pendaftaran); ?>
                            </strong>
                        </span>

                        <span>
                            Terakhir diperbarui:
                            <strong>
                                <?php echo tanggalIndonesia($tanggal_daftar); ?>
                            </strong>
                        </span>

                    </div>

                </div>

            </div>

            <div class="timeline-box">

                <div class="timeline-item <?php echo $step1; ?>">

                    <div class="timeline-left">

                        <div class="timeline-circle">
                            <?php if ($step1 === 'done') { ?>
                                <i class="bx bx-check"></i>
                            <?php } else { ?>
                                1
                            <?php } ?>
                        </div>

                        <div class="timeline-line"></div>

                    </div>

                    <div class="timeline-content">

                        <h4>Pendaftaran Diterima</h4>

                        <p>
                            Data formulir pendaftaran telah berhasil disimpan.
                        </p>

                        <p class="timeline-date">
                            <?php echo tanggalIndonesia($tanggal_daftar); ?>
                        </p>

                    </div>

                </div>

                <div class="timeline-item <?php echo $step2; ?>">

                    <div class="timeline-left">

                        <div class="timeline-circle">
                            <?php if ($step2 === 'done') { ?>
                                <i class="bx bx-check"></i>
                            <?php } elseif ($step2 === 'rejected') { ?>
                                <i class="bx bx-x"></i>
                            <?php } else { ?>
                                2
                            <?php } ?>
                        </div>

                        <div class="timeline-line"></div>

                    </div>

                    <div class="timeline-content">

                        <h4>Menunggu Verifikasi</h4>

                        <p>
                            Panitia sedang memeriksa data dan dokumen peserta.
                        </p>

                    </div>

                </div>

                <div class="timeline-item <?php echo $step3; ?>">

                    <div class="timeline-left">

                        <div class="timeline-circle">
                            <?php if ($step3 === 'done') { ?>
                                <i class="bx bx-check"></i>
                            <?php } else { ?>
                                3
                            <?php } ?>
                        </div>

                        <div class="timeline-line"></div>

                    </div>

                    <div class="timeline-content">

                        <h4>Verifikasi</h4>

                        <p>
                            Hasil pemeriksaan dan verifikasi pendaftaran.
                        </p>

                    </div>

                </div>

                <div class="timeline-item <?php echo $step4; ?>">

                    <div class="timeline-left">

                        <div class="timeline-circle">
                            <?php if ($step4 === 'done') { ?>
                                <i class="bx bx-check"></i>
                            <?php } else { ?>
                                4
                            <?php } ?>
                        </div>

                    </div>

                    <div class="timeline-content">

                        <h4>Selesai</h4>

                        <p>
                            Seluruh proses pendaftaran telah selesai.
                        </p>

                    </div>

                </div>

            </div>

            <div class="info-box">

                <i class="bx bx-info-circle"></i>

                <div>
                    <h4>Informasi</h4>

                    <p>
                        Silakan pantau status verifikasi Anda secara berkala.
                        Jika ada perubahan status, informasi akan ditampilkan
                        pada halaman ini dan halaman notifikasi.
                    </p>
                </div>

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