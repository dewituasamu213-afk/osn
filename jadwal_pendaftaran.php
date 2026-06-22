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

if(isset($_POST['simpan'])){

    $pendaftaran_buka   = $_POST['pendaftaran_buka'];
    $pendaftaran_tutup  = $_POST['pendaftaran_tutup'];
    $verifikasi_mulai   = $_POST['verifikasi_mulai'];
    $verifikasi_selesai = $_POST['verifikasi_selesai'];
    $pengumuman_final   = $_POST['pengumuman_final'];

    mysqli_query($conn,"
    UPDATE jadwal_pendaftaran SET
        pendaftaran_buka='$pendaftaran_buka',
        pendaftaran_tutup='$pendaftaran_tutup',
        verifikasi_mulai='$verifikasi_mulai',
        verifikasi_selesai='$verifikasi_selesai',
        pengumuman_final='$pengumuman_final'
    WHERE id=1
    ");

    echo "<script>
    alert('Jadwal berhasil diperbarui');
    window.location='jadwal_pendaftaran.php';
    </script>";
}

$qJadwal = mysqli_query($conn,"
SELECT * FROM jadwal_pendaftaran
WHERE id=1
");

$jadwal = mysqli_fetch_assoc($qJadwal);

$pendaftaran_buka   = $jadwal['pendaftaran_buka'];
$pendaftaran_tutup  = $jadwal['pendaftaran_tutup'];
$verifikasi_mulai   = $jadwal['verifikasi_mulai'];
$verifikasi_selesai = $jadwal['verifikasi_selesai'];
$pengumuman_final   = $jadwal['pengumuman_final'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jadwal Pendaftaran</title>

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
.profile{text-align:center;margin-bottom:45px;cursor:pointer;}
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
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;}
.topbar h1{font-size:30px;color:#111827;margin-bottom:6px;}
.topbar p{color:#6b7280;}
.topbar-right{display:flex;align-items:center;gap:18px;color:#374151;}
.topbar-right i{font-size:28px;}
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
.wrapper{
    max-width:100%;
}

.card{
    background:white;
    border-radius:14px;
    padding:25px;
    margin-bottom:20px;
    box-shadow:0 0 12px rgba(0,0,0,.06);
    border:2px solid #eef2f7;
}

.card h2{
    font-size:20px;
    margin-bottom:22px;
    color:#111827;
}

.form-row{
    display:grid;
    grid-template-columns:180px 1fr;
    align-items:center;
    gap:15px;
    margin-bottom:18px;
}

.form-row label{
    font-weight:bold;
    color:#374151;
}

.form-row input{
    height:45px;
    border:2px solid #e5e7eb;
    border-radius:8px;
    padding:0 14px;
    font-size:15px;
    outline:none;
}

.form-row input:focus{
    border-color:#7c3aed;
}

.verifikasi-row{
    display:grid;
    grid-template-columns:1fr 35px 1fr;
    align-items:center;
    gap:10px;
}

.info-box{
    background:#eef4ff;
    border-radius:12px;
    padding:20px;
    color:#374151;
    display:flex;
    gap:12px;
    margin-top:20px;
}

.info-box i{
    color:#2563eb;
    font-size:25px;
}

.btn-area{
    display:flex;
    justify-content:flex-end;
    margin-top:20px;
}

.btn-save{
    background:#0057e7;
    color:white;
    border:none;
    border-radius:8px;
    padding:14px 30px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

.timeline-item{
    display:flex;
    align-items:center;
    gap:18px;
    padding:16px 0;
    border-bottom:1px solid #e5e7eb;
}

.timeline-item:last-child{
    border-bottom:none;
}

.number{
    width:38px;
    height:38px;
    border-radius:50%;
    background:#dbeafe;
    color:#2563eb;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

.timeline-text{
    flex:1;
}

.timeline-text h3{
    font-size:16px;
    color:#111827;
    margin-bottom:5px;
}

.timeline-text p{
    font-size:14px;
    color:#6b7280;
}

.badge{
    padding:8px 14px;
    border-radius:8px;
    font-weight:bold;
    font-size:13px;
}

.aktif{
    background:#dcfce7;
    color:#16a34a;
}

.datang{
    background:#f3f4f6;
    color:#6b7280;
}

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
    .topbar-right{display:none;}
    .form-row{grid-template-columns:1fr;}
    .verifikasi-row{grid-template-columns:1fr;}
}
</style>
</head>

<body>

<div class="container">

<aside class="sidebar" id="sidebar">
    <button class="close-btn" onclick="toggleSidebar()">×</button>

    <div class="profile"
        onclick="window.location.href='profil_admin.php?from=jadwal_pendaftaran.php'">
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

        <a href="jadwal_pendaftaran.php" class="active">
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
        <div>
            <h1>Jadwal Pendaftaran</h1>
            <p>Atur jadwal pendaftaran dan tahapan seleksi</p>
        </div>

        <div class="topbar-right">
            <span><i class='bx bx-calendar'></i> <?php echo date('d M Y'); ?></span>
            <a href="notifikasi_admin.php" class="notif-top">
                <i class='bx bx-bell'></i>
            </a>

            <a href="profil_admin.php?from=jadwal_pendaftaran.php" class="admin-small">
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

        <form method="POST">

            <div class="card">
                <h2>Pengaturan Jadwal</h2>

                <div class="form-row">
                    <label>Pendaftaran Dibuka</label>
                    <input type="date" name="pendaftaran_buka" value="<?php echo $pendaftaran_buka; ?>">
                </div>

                <div class="form-row">
                    <label>Pendaftaran Ditutup</label>
                    <input type="date" name="pendaftaran_tutup" value="<?php echo $pendaftaran_tutup; ?>">
                </div>

                <div class="form-row">
                    <label>Verifikasi Berlangsung</label>
                    <div class="verifikasi-row">
                        <input type="date" name="verifikasi_mulai" value="<?php echo $verifikasi_mulai; ?>">
                        <span>s.d</span>
                        <input type="date" name="verifikasi_selesai" value="<?php echo $verifikasi_selesai; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <label>Pengumuman Final</label>
                    <input type="date" name="pengumuman_final" value="<?php echo $pengumuman_final; ?>">
                </div>

                <div class="info-box">
                    <i class='bx bx-info-circle'></i>
                    <div>
                        <strong>Informasi</strong>
                        <p>Pastikan tanggal yang diatur sudah sesuai. Perubahan jadwal akan ditampilkan di halaman peserta.</p>
                    </div>
                </div>

                <div class="btn-area">
                    <button type="submit" name="simpan" class="btn-save">Simpan Perubahan</button>
                </div>
            </div>

        </form>

        <div class="card">
            <h2>Tahapan Pendaftaran</h2>

            <div class="timeline-item">
                <div class="number">1</div>
                <div class="timeline-text">
                    <h3>Pendaftaran</h3>
                    <p><?php echo date('d M Y', strtotime($pendaftaran_buka)); ?> - <?php echo date('d M Y', strtotime($pendaftaran_tutup)); ?></p>
                </div>
                <span class="badge aktif">Aktif</span>
            </div>

            <div class="timeline-item">
                <div class="number">2</div>
                <div class="timeline-text">
                    <h3>Verifikasi</h3>
                    <p><?php echo date('d M Y', strtotime($verifikasi_mulai)); ?> - <?php echo date('d M Y', strtotime($verifikasi_selesai)); ?></p>
                </div>
                <span class="badge aktif">Aktif</span>
            </div>

            <div class="timeline-item">
                <div class="number">3</div>
                <div class="timeline-text">
                    <h3>Pengumuman Final</h3>
                    <p><?php echo date('d M Y', strtotime($pengumuman_final)); ?></p>
                </div>
                <span class="badge datang">Akan Datang</span>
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