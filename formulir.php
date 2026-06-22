<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login_peserta.php");
    exit;
}

$id_user = $_SESSION['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id_user'");
$user = mysqli_fetch_assoc($query);

$nama_peserta = $user['nama_lengkap'];
$foto_profil = $user['foto_profil'];
$jumlah_notifikasi = 1;

$qForm = mysqli_query($conn,"
SELECT * FROM formulir_pendaftaran
WHERE id_user='$id_user'
ORDER BY id DESC
LIMIT 1
");

$form = mysqli_fetch_assoc($qForm); 
$cek = mysqli_query($conn,"
SELECT id
FROM pendaftaran
WHERE user_id='$id_user'
");

if(mysqli_num_rows($cek) > 0){
    // UPDATE data lama
}else{
    // INSERT data baru
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Formulir Pendaftaran</title>

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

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

/* CONTENT */
.content{
    flex:1;
    padding:30px 45px;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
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

.mobile-btn{
    display:none;
}

.notif{
    position:relative;
    cursor:pointer;
    font-size:30px;
    color:#333;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
}

.notif:hover{
    color:#1d7cff;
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

/* FORM */
.form-box{
    width:100%;
    max-width:none;
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 0 12px rgba(0,0,0,0.06);
}

.subtitle{
    color:#6b7280;
    margin-bottom:35px;
}

.section-title{
    font-size:20px;
    color:#1f2937;
    margin:28px 0 18px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:22px 28px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.form-group.full{
    grid-column:span 2;
}

label{
    font-weight:bold;
    color:#374151;
    margin-bottom:8px;
    font-size:15px;
}

input, select{
    width:100%;
    padding:14px;
    border:2px solid #e5e7eb;
    border-radius:8px;
    font-size:15px;
    outline:none;
    background:white;
}

input:focus, select:focus{
    border-color:#1d7cff;
}

.radio-group{
    display:flex;
    gap:30px;
    align-items:center;
    margin-top:8px;
}

.radio-group label{
    font-weight:normal;
    display:flex;
    align-items:center;
    gap:8px;
}

.radio-group input{
    width:20px;
    height:20px;
}

.btn-area{
    display:flex;
    justify-content:flex-end;
    margin-top:30px;
}

.btn-submit{
    background:#0564d8;
    color:white;
    border:none;
    padding:15px 45px;
    border-radius:8px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

.btn-submit:hover{
    background:#004fb3;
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

    .form-box{
        padding:22px;
    }

    .form-grid{
        grid-template-columns:1fr;
    }

    .form-group.full{
        grid-column:span 1;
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

        <div class="menu">
            <a href="dashboard_peserta.php">
                <span class="icon"><i class='bx bx-home'></i></span>
                <span>Dashboard</span>
            </a>

            <a href="formulir.php" class="active">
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
        </div>

    </aside>

    <main class="content">

        <div class="topbar">
            <div class="topbar-left">
                <div class="mobile-btn" onclick="toggleSidebar()">☰</div>
                <h1>Formulir Pendaftaran</h1>
            </div>

            <div class="topbar-right">
                <span class="welcome">Halo, <?php echo $nama_peserta; ?></span>

                <div class="notif" onclick="window.location.href='notifikasi.php'">
                    <i class='bx bx-bell'></i>

                    <?php if($jumlah_notifikasi > 0){ ?>
                        <div class="badge">
                            <?php echo $jumlah_notifikasi; ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="form-box">

            <p class="subtitle">Lengkapi data diri dan informasi pendaftaran Anda</p>

            <form action="proses_formulir.php" method="POST">

                <h2 class="section-title">Data Diri</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label>NISN</label>
                        <input type="text" name="nisn" placeholder="Masukan NISN" value="<?php echo $form['nisn'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" placeholder="Masukan nama lengkap" value="<?php echo $form['nama_lengkap'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" placeholder="Masukan Tempat Lahir" value="<?php echo $form['tempat_lahir'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="<?php echo $form['tanggal_lahir'] ?? ''; ?>">
                    </div>

                    <div class="form-group full">
                        <label>Jenis Kelamin</label>

                        <div class="radio-group">
                            <label>
                                <input type="radio" name="jenis_kelamin" value="Laki-laki"
                                <?php if(($form['jenis_kelamin'] ?? '') == 'Laki-laki') echo 'checked'; ?>>
                                Laki-laki
                            </label>

                            <label>
                                <input type="radio" name="jenis_kelamin" value="Perempuan"
                                <?php if(($form['jenis_kelamin'] ?? '') == 'Perempuan') echo 'checked'; ?>>
                                Perempuan
                            </label>
                        </div>
                    </div>

                </div>

                <h2 class="section-title">Data Sekolah</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Jenjang</label>
                        <select name="jenjang" required>
                            <option value="" selected disabled>-- Pilih Jenjang --</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="SMK">SMK</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Sekolah</label>
                        <input type="text" name="nama_sekolah" placeholder="Masukkan Asal Sekolah" value="<?php echo $form['nama_sekolah'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text" name="kelas" placeholder="Masukan kelas" value="<?php echo $form['kelas'] ?? ''; ?>">
                    </div>

                </div>

                <h2 class="section-title">Bidang Olimpiade</h2>

                <div class="form-grid">

                    <div class="form-group full">
                        <label>Pilih Bidang</label>
                        <select name="bidang_olimpiade" required>
                            <option value="" selected disabled>-- Pilih Bidang Olimpiade --</option>
                            <option value="Matematika">Matematika</option>
                            <option value="Biologi">Biologi</option>
                            <option value="Fisika">Fisika</option>
                            <option value="Kimia">Kimia</option>
                            <option value="Informatika">Informatika</option>
                        </select>
                    </div>

                </div>

                <div class="btn-area">
                    <button type="submit" class="btn-submit">
                        Simpan & Lanjutkan
                    </button>
                </div>

            </form>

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