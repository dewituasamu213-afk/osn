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
$username = $user['username'];
$email = $user['email'];
$foto_profil = $user['foto_profil'];
$jumlah_notifikasi = 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Peserta</title>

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

.profile-img{
    width:75px;
    height:75px;
    border-radius:50%;
    background:white;
    margin:auto;
    margin-bottom:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}

.profile-img img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.profile-img i{
    color:#1d7cff;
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

/* PROFIL */
.profil-box{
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

.form-profile{
    display:grid;
    grid-template-columns:220px 1fr;
    gap:35px;
    align-items:flex-start;
}

.photo-card{
    text-align:center;
    border:2px solid #e5e7eb;
    border-radius:14px;
    padding:25px;
}

.photo-preview{
    width:130px;
    height:130px;
    border-radius:50%;
    background:#eef4ff;
    margin:auto;
    margin-bottom:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
}

.photo-preview img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.photo-preview i{
    font-size:70px;
    color:#1d7cff;
}

.photo-card label{
    display:inline-block;
    padding:10px 18px;
    border:2px solid #1d7cff;
    color:#1d7cff;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}

.photo-card input{
    display:none;
}

.input-area{
    display:grid;
    gap:18px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#374151;
}

.form-group input{
    width:100%;
    height:45px;
    border:2px solid #e5e7eb;
    border-radius:8px;
    padding:0 14px;
    font-size:15px;
    outline:none;
}

.form-group input:focus{
    border-color:#1d7cff;
}

.btn-area{
    display:flex;
    justify-content:flex-end;
    margin-top:25px;
}

.btn-save{
    background:#0057e7;
    color:white;
    border:none;
    border-radius:8px;
    padding:14px 38px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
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

    .form-profile{
        grid-template-columns:1fr;
    }

    .btn-save{
        width:100%;
    }
}
</style>
</head>

<body>

<div class="container">

<aside class="sidebar" id="sidebar">
    <button class="close-btn" onclick="toggleSidebar()">×</button>

    <div class="profile">
        <div class="profile-img">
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
            <h1>Profil Peserta</h1>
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

    <section class="profil-box">
        <p class="subtitle">Kelola informasi profil akun Anda</p>

        <form action="proses_profil.php" method="POST" enctype="multipart/form-data">

            <div class="form-profile">

                <div class="photo-card">
                    <div class="photo-preview">
                        <?php if(!empty($foto_profil)){ ?>
                            <img src="uploads/profil/<?php echo $foto_profil; ?>?v=<?php echo time(); ?>">
                        <?php } else { ?>
                            <i class='bx bx-user'></i>
                        <?php } ?>
                    </div>

                    <label>
                        Pilih Foto
                        <input type="file" name="foto_profil" accept="image/*">
                    </label>
                </div>

                <div class="input-area">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($nama_peserta); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>

                </div>

            </div>

            <div class="btn-area">
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>

        </form>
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