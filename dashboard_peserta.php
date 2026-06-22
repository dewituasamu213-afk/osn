<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login_peserta.php");
    exit;
}

$id_peserta = $_SESSION['id'];

$qPeserta = mysqli_query($conn, "SELECT * FROM users WHERE id='$id_peserta' AND role='peserta'");
$peserta = mysqli_fetch_assoc($qPeserta);

$nama_peserta = $peserta['nama_lengkap'] ?? 'Peserta';
$foto_profil = $peserta['foto_profil'] ?? '';
$qNotif = mysqli_query($conn, "
    SELECT * FROM notifikasi 
    WHERE user_id='$id_peserta' AND status='belum_dibaca'
");
$jumlah_notifikasi = mysqli_num_rows($qNotif);

$qDaftar = mysqli_query($conn, "
    SELECT * FROM pendaftaran 
    WHERE user_id='$id_peserta' 
    ORDER BY id DESC 
    LIMIT 1
");
$pendaftaran = mysqli_fetch_assoc($qDaftar);
$status_database = $pendaftaran['status'] ?? 'belum_daftar';

if ($status_database == 'pending') {
    $status_pendaftaran = 2;
} elseif ($status_database == 'terverifikasi') {
    $status_pendaftaran = 4;
} elseif ($status_database == 'ditolak') {
    $status_pendaftaran = 1;
} else {
    $status_pendaftaran = 1;
}

$qJadwal = mysqli_query($conn, "SELECT * FROM jadwal_pendaftaran LIMIT 1");
$jadwal = mysqli_fetch_assoc($qJadwal);

function classStep($nomor, $status_pendaftaran){
    if($status_pendaftaran > $nomor){
        return "done";
    } elseif($status_pendaftaran == $nomor){
        return "current";
    } else {
        return "";
    }
}

function isiStep($nomor, $status_pendaftaran){
    if($status_pendaftaran > $nomor){
        return "✓";
    } else {
        return $nomor;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Peserta</title>

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f5f5f5;
}

/* ================= CONTAINER ================= */

.container{
    display:flex;
    min-height:100vh;
}

/* ================= SIDEBAR ================= */

.sidebar{
    width:270px;
    background:linear-gradient(180deg,#1d7cff,#0059d6);
    color:white;
    padding:25px 15px;
    transition:0.3s;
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
    border-radius:50%;
    margin:auto;
    display:flex;
    justify-content:center;
    align-items:center;
    color:#1d7cff;
    font-size:42px;
    margin-bottom:12px;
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

/* ================= MENU ================= */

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
    transition:0.3s;
}

.menu a.active{
    background:rgba(255,255,255,0.10);
    border:2px solid rgba(255,255,255,0.25);
}

.menu a{
    border:2px solid transparent;
}

.icon{
    width:40px;
    min-width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:26px;
    flex-shrink:0;
}

.logout{
    margin-top:90px;
}

/* ================= CONTENT ================= */

.content{
    flex:1;
    padding:25px 35px;
}

/* ================= TOPBAR ================= */

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.mobile-btn{
    display:none;
    font-size:32px;
    cursor:pointer;
}

.topbar h1{
    font-size:30px;
}

.right-top{
    display:flex;
    align-items:center;
    gap:25px;
    font-size:20px;
}

.notif{
    position:relative;
    cursor:pointer;
    font-size:30px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.badge{
    position:absolute;
    top:-5px;
    right:-8px;
    background:red;
    color:white;
    width:18px;
    height:18px;
    border-radius:50%;
    font-size:12px;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* ================= STATUS ================= */

.status-card{
    background:white;
    border:2px solid #d9d9d9;
    border-radius:15px;
    padding:20px;
}

.status-card h2{
    font-size:25px;
    margin-bottom:35px;
}

.steps{
    display:flex;
    justify-content:space-between;
    position:relative;
    margin-bottom:40px;
}

.steps::before{
    content:"";
    position:absolute;
    top:22px;
    left:100px;
    right:100px;
    height:4px;
    background:black;
    z-index:0;
}

.step{
    width:25%;
    text-align:center;
    position:relative;
    z-index:1;
}

.circle{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#ddd;
    margin:auto;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:22px;
    font-weight:bold;
}

.done{
    background:#22b72f;
    color:white;
}

.current{
    background:#2878ee;
    color:white;
}

.step p{
    margin-top:8px;
    font-size:18px;
}

.green{
    color:#12b82b;
}

.orange{
    color:#ff6200;
}

/* ================= INFO BOX ================= */

.info-box{
    background:#eef4fd;
    padding:20px;
    border-radius:10px;
    display:flex;
    align-items:center;
    gap:18px;
}

.info-icon{
    font-size:45px;
    color:#2878ee;
}

.info-box h3{
    font-size:20px;
}

.info-box p{
    color:#777;
    font-size:18px;
}

/* ================= CARDS ================= */

.cards{
    display:flex;
    gap:30px;
    margin-top:35px;
    flex-wrap:wrap;
}

.card{
    background:white;
    border-radius:10px;
    padding:25px;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
}

.small{
    width:330px;
}

.large{
    width:520px;
}

.card h3{
    margin-bottom:20px;
}

.card p,
.card li{
    line-height:1.8;
    font-size:17px;
}

/* ================= MOBILE ================= */

@media(max-width:800px){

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

    .mobile-btn{
        display:block;
    }

    .content{
        padding:20px;
    }

    .topbar{
        gap:15px;
    }

    .topbar h1{
        font-size:22px;
    }

    .right-top{
        font-size:15px;
        gap:12px;
    }

    .status-card h2{
        font-size:22px;
    }

    .step p{
        font-size:13px;
    }

    .circle{
        width:35px;
        height:35px;
        font-size:16px;
    }

    .steps::before{
    top:17px;
    left:55px;
    right:55px;
}

    .info-box{
        flex-direction:column;
        text-align:center;
    }

    .cards{
        flex-direction:column;
    }

    .small,
    .large{
        width:100%;
    }

    .menu a{
        font-size:18px;
        height:60px;
    }

    .icon{
        width:30px;
        min-width:30px;
        font-size:18px;
    }

    .profile{
        margin-top:40px;
    }

}

</style>
</head>

<body>

<div class="container">

    <aside class="sidebar" id="sidebar">

        <button class="close-btn" onclick="toggleSidebar()">×</button>

        <div class="profile" onclick="window.location.href='profil.php'">
            <div class="profile-icon">
                <?php if(!empty($foto_profil)){ ?>
                    <img src="uploads/profil/<?php echo $foto_profil; ?>?v=<?php echo time(); ?>">
                <?php } else { ?>
                    <i class='bx bx-user'></i>
                <?php } ?>
            </div>
            <p>Halo, <?php echo $nama_peserta; ?></p>
        </div>

        <nav class="menu">

            <a href="dashboard_peserta.php" class="active">
                <span class="icon"><i class='bx bx-home'></i></span>
                <span>Dashboard</span>
            </a>

            <a href="formulir.php">
                <span class="icon"><i class='bx bx-file'></i></span>
                <span>Formulir pendaftaran</span>
            </a>

            <a href="upload.php">
                <span class="icon"><i class='bx bx-folder-open'></i></span>
                <span>Upload dokumen</span>
            </a>

            <a href="status.php">
                <span class="icon"><i class='bx bx-shield'></i></span>
                <span>Status verifikasi</span>
            </a>

            <a href="bukti.php">
                <span class="icon"><i class='bx bx-id-card'></i></span>
                <span>Bukti pendaftaran</span>
            </a>

            <a href="logout.php" class="logout">
                <span class="icon"><i class='bx bx-log-out'></i></span>
                <span>Logout</span>
            </a>

        </nav>

    </aside>

    <main class="content">

        <header class="topbar">

            <div class="mobile-btn" onclick="toggleSidebar()">☰</div>

            <div>
                <h1>Dashboard Peserta</h1>
                <p class="welcome-text">Selamat datang, <?php echo $nama_peserta; ?></p>
            </div>

            <div class="notif" onclick="window.location.href='notifikasi.php'">
                <i class='bx bx-bell'></i>

                <?php if($jumlah_notifikasi > 0){ ?>
                    <div class="badge">
                        <?php echo $jumlah_notifikasi; ?>
                    </div>
                <?php } ?>
            </div>

        </header>

        <section class="status-card">

            <h2>Status Pendaftaran</h2>

            <div class="steps">

                <div class="step">
                    <div class="circle <?php echo classStep(1, $status_pendaftaran); ?>">
                        <?php echo isiStep(1, $status_pendaftaran); ?>
                    </div>
                    <p>Registrasi</p>
                    <small class="<?php echo ($status_pendaftaran >= 1) ? 'green' : ''; ?>">
                        <?php echo ($status_pendaftaran >= 1) ? 'Selesai' : 'Menunggu'; ?>
                    </small>
                </div>

                <div class="step">
                    <div class="circle <?php echo classStep(2, $status_pendaftaran); ?>">
                        <?php echo isiStep(2, $status_pendaftaran); ?>
                    </div>
                    <p>Verifikasi Berkas</p>
                    <small class="<?php echo ($status_pendaftaran == 2) ? 'orange' : (($status_pendaftaran > 2) ? 'green' : ''); ?>">
                        <?php echo ($status_pendaftaran == 2) ? 'Diproses' : (($status_pendaftaran > 2) ? 'Selesai' : 'Menunggu'); ?>
                    </small>
                </div>

                <div class="step">
                    <div class="circle <?php echo classStep(3, $status_pendaftaran); ?>">
                        <?php echo isiStep(3, $status_pendaftaran); ?>
                    </div>
                    <p>Verifikasi Akhir</p>
                    <small class="<?php echo ($status_pendaftaran == 3) ? 'orange' : (($status_pendaftaran > 3) ? 'green' : ''); ?>">
                        <?php echo ($status_pendaftaran == 3) ? 'Diproses' : (($status_pendaftaran > 3) ? 'Selesai' : 'Menunggu'); ?>
                    </small>
                </div>

                <div class="step">
                    <div class="circle <?php echo classStep(4, $status_pendaftaran); ?>">
                        <?php echo isiStep(4, $status_pendaftaran); ?>
                    </div>
                    <p>Selesai</p>
                    <small class="<?php echo ($status_pendaftaran == 4) ? 'green' : ''; ?>">
                        <?php echo ($status_pendaftaran == 4) ? 'Selesai' : 'Menunggu'; ?>
                    </small>
                </div>

            </div>

            <div class="info-box">
                <div class="info-icon">
                    <i class='bx bx-time-five'></i>
                </div>

                <div>
                    <?php if($status_database == 'belum_daftar'){ ?>

                        <h3>Registrasi akun berhasil</h3>
                        <p>Silakan isi formulir pendaftaran terlebih dahulu.</p>

                    <?php } elseif($status_database == 'pending'){ ?>

                        <h3>Berkas sedang diverifikasi admin</h3>
                        <p>Mohon menunggu proses pemeriksaan oleh admin.</p>

                    <?php } elseif($status_database == 'terverifikasi'){ ?>

                        <h3>Pendaftaran telah terverifikasi</h3>
                        <p>Selamat, pendaftaran kamu sudah diterima oleh admin.</p>

                    <?php } elseif($status_database == 'ditolak'){ ?>

                        <h3>Pendaftaran ditolak</h3>
                        <p>Silakan lihat notifikasi dan periksa kembali data atau dokumen kamu.</p>

                    <?php } ?>
                </div>
            </div>

        </section>

        <section class="cards">

            <div class="card">
                <h3>Jadwal Pendaftaran</h3>

                <?php if($jadwal){ ?>

                    <p>
                        <b>Dibuka:</b>
                        <?php echo date('d M Y', strtotime($jadwal['pendaftaran_buka'])); ?>
                    </p>

                    <p>
                        <b>Ditutup:</b>
                        <?php echo date('d M Y', strtotime($jadwal['pendaftaran_tutup'])); ?>
                    </p>

                <?php } else { ?>

                    <p>Jadwal belum ditentukan oleh admin.</p>

                <?php } ?>
            </div>

            <div class="card">
                <h3>Informasi Penting</h3>

                <?php if($jadwal){ ?>

                    <ol>
                        <li>
                            Pendaftaran dibuka sampai
                            <?php echo date('d M Y', strtotime($jadwal['pendaftaran_tutup'])); ?>.
                        </li>

                        <li>
                            Verifikasi berlangsung pada
                            <?php echo date('d M Y', strtotime($jadwal['verifikasi_mulai'])); ?>
                            sampai
                            <?php echo date('d M Y', strtotime($jadwal['verifikasi_selesai'])); ?>.
                        </li>

                        <li>
                            Pengumuman final pada
                            <?php echo date('d M Y', strtotime($jadwal['pengumuman_final'])); ?>.
                        </li>
                    </ol>

                <?php } else { ?>

                    <p>Informasi jadwal belum tersedia.</p>

                <?php } ?>
            </div>
        </section>

    </main>

</div>

</div>

<script>

function aktifMenu(menu){

    let semuaMenu = document.querySelectorAll(".menu a");

    semuaMenu.forEach(item => item.classList.remove("active"));

    menu.classList.add("active");

    if(window.innerWidth <= 800){
        document.getElementById("sidebar").classList.remove("show");
    }

}

function toggleSidebar(){

    document.getElementById("sidebar").classList.toggle("show");

}

</script>

</body>
</html>