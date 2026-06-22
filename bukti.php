<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login_peserta.php");
    exit;
}

$id_user = (int) $_SESSION['id'];

$queryUser = mysqli_query($conn, "SELECT * FROM users WHERE id='$id_user' LIMIT 1");
$user = mysqli_fetch_assoc($queryUser);

$nama_peserta = $user['nama_lengkap'] ?? 'Peserta';
$foto_profil = $user['foto_profil'];
$jumlah_notifikasi = 1;

$queryData = mysqli_query($conn, "SELECT 
        p.nomor_pendaftaran,
        p.tanggal_daftar,
        p.status,
        f.nama_lengkap,
        f.jenjang,
        f.nama_sekolah,
        f.kelas,
        f.bidang_olimpiade
    FROM pendaftaran p
    LEFT JOIN formulir_pendaftaran f ON p.user_id = f.id_user
    WHERE p.user_id='$id_user'
    ORDER BY p.id DESC
    LIMIT 1");

$data = mysqli_fetch_assoc($queryData);

$nama_lengkap = $data['nama_lengkap'] ?? $nama_peserta;
$jenjang = $data['jenjang'] ?? '-';
$bidang_olimpiade = $data['bidang_olimpiade'] ?? '-';
$nomor_pendaftaran = $data['nomor_pendaftaran'] ?? '-';
$tanggal_daftar = $data['tanggal_daftar'] ?? date('Y-m-d');

function tanggalIndonesia($tanggal){
    $bulan = [
        1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
        5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
        9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
    ];

    $waktu = strtotime($tanggal);
    return date('d', $waktu) . ' ' . $bulan[(int)date('m', $waktu)] . ' ' . date('Y', $waktu);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bukti Pendaftaran</title>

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
    background:white;
    color:#1d7cff;
    border-radius:50%;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:center;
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
    cursor:pointer;
    font-size:30px;
    color:#333;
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

.mobile-btn{
    display:none;
}

/* BUKTI */
.bukti-box{
    width:100%;
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 0 12px rgba(0,0,0,0.06);
}

.subtitle{
    color:#6b7280;
    margin-bottom:25px;
}

.card-bukti{
    width:100%;
    border:2px solid #e5e7eb;
    border-radius:14px;
    padding:30px;
    background:white;
}

.header-bukti{
    display:flex;
    align-items:center;
    gap:20px;
    margin-bottom:30px;
}

.logo-bukti{
    width:80px;
    height:80px;
    border-radius:50%;
    background:#eef4ff;
    color:#1d7cff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:50px;
}

.header-bukti h2{
    color:#123b7a;
    font-size:24px;
    line-height:1.4;
}

.data-row{
    display:grid;
    grid-template-columns:190px 20px 1fr;
    gap:10px;
    margin-bottom:18px;
    color:#374151;
    font-size:16px;
}

.info-box{
    background:#eef4fd;
    color:#374151;
    text-align:center;
    padding:22px;
    border-radius:12px;
    margin-top:25px;
    line-height:1.6;
}

.btn-area{
    display:flex;
    gap:20px;
    margin-top:30px;
}

.btn-print,
.btn-download{
    width:160px;
    height:50px;
    border-radius:8px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

.btn-print{
    background:white;
    color:#1d7cff;
    border:2px solid #1d7cff;
}

.btn-download{
    background:#0057e7;
    color:white;
    border:none;
}

@media print{
    .sidebar,
    .topbar,
    .btn-area,
    .info-box{
        display:none;
    }

    .content{
        padding:0;
    }

    .bukti-box{
        box-shadow:none;
    }
}

/* MOBILE */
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
    }

    .topbar-left h1{
        font-size:22px;
    }

    .welcome{
        display:none;
    }

    .bukti-box{
        padding:22px;
    }

    .card-bukti{
        padding:22px;
    }

    .header-bukti{
        flex-direction:column;
        align-items:flex-start;
    }

    .header-bukti h2{
        font-size:20px;
    }

    .data-row{
        grid-template-columns:1fr;
        gap:4px;
        margin-bottom:16px;
    }

    .data-row span:nth-child(2){
        display:none;
    }

    .btn-area{
        flex-direction:column;
    }

    .btn-print,
    .btn-download{
        width:100%;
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
            <p>Halo, <?php echo htmlspecialchars($nama_peserta); ?></p>
        </div>

        <div class="menu">
            <a href="dashboard_peserta.php">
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

            <a href="bukti.php" class="active">
                <span class="icon"><i class='bx bx-id-card'></i></span>
                <span>Bukti pendaftaran</span>
            </a>

            <a href="logout.php" class="logout">
                <span class="icon"><i class='bx bx-log-out'></i></span>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <main class="content">

        <div class="topbar">
            <div class="topbar-left">
                <div class="mobile-btn" onclick="toggleSidebar()">☰</div>
                <h1>Bukti Pendaftaran</h1>
            </div>

            <div class="topbar-right">
                <span class="welcome">Halo, <?php echo htmlspecialchars($nama_peserta); ?></span>

                <div class="notif" onclick="window.location.href='notifikasi.php'">
                    <i class='bx bx-bell'></i>

                    <?php if($jumlah_notifikasi > 0){ ?>
                        <div class="badge"><?php echo $jumlah_notifikasi; ?></div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <section class="bukti-box">

            <p class="subtitle">Cetak bukti pendaftaran Anda</p>

            <div class="card-bukti" id="buktiCetak">

                <div class="header-bukti">
                    <div class="logo-bukti">
                        <i class='bx bx-atom'></i>
                    </div>

                    <h2>
                        BUKTI PENDAFTARAN<br>
                        OLIMPIADE SAINS NASIONAL<br>
                        TINGKAT DAERAH
                    </h2>
                </div>

                <div class="data-row">
                    <span>Nama Peserta</span>
                    <span>:</span>
                    <strong><?php echo htmlspecialchars($nama_lengkap); ?></strong>
                </div>

                <div class="data-row">
                    <span>Jenjang</span>
                    <span>:</span>
                    <strong><?php echo htmlspecialchars($jenjang); ?></strong>
                </div>

                <div class="data-row">
                    <span>Bidang Olimpiade</span>
                    <span>:</span>
                    <strong><?php echo htmlspecialchars($bidang_olimpiade); ?></strong>
                </div>

                <div class="data-row">
                    <span>Tanggal Daftar</span>
                    <span>:</span>
                    <strong><?php echo tanggalIndonesia($tanggal_daftar); ?></strong>
                </div>

                <div class="data-row">
                    <span>Nomor Pendaftaran</span>
                    <span>:</span>
                    <strong><?php echo htmlspecialchars($nomor_pendaftaran); ?></strong>
                </div>

            </div>

            <div class="info-box">
                Simpan atau cetak bukti pendaftaran sebagai tanda bukti resmi.
            </div>

            <div class="btn-area">
                <button class="btn-print" onclick="window.print()">
                    <i class='bx bx-printer'></i>
                    Cetak
                </button>

                <button class="btn-download" onclick="window.print()">
                    <i class='bx bx-download'></i>
                    Unduh PDF
                </button>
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