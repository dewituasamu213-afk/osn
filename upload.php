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
$dokumen = [];

$qPendaftaran = mysqli_query($conn, "SELECT id FROM pendaftaran 
                                     WHERE user_id='$id_user' 
                                     ORDER BY id DESC LIMIT 1");

if (mysqli_num_rows($qPendaftaran) > 0) {
    $dataPendaftaran = mysqli_fetch_assoc($qPendaftaran);
    $pendaftaran_id = $dataPendaftaran['id'];

    $qDokumen = mysqli_query($conn, "SELECT * FROM dokumen_peserta 
                                     WHERE pendaftaran_id='$pendaftaran_id'");

    while ($row = mysqli_fetch_assoc($qDokumen)) {
        $dokumen[$row['jenis_dokumen']] = $row['file_path'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Dokumen</title>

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

/* UPLOAD BOX */
.upload-box{
    width:100%;
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 0 12px rgba(0,0,0,0.06);
}

.subtitle{
    color:#6b7280;
    margin-bottom:30px;
}

.document-card{
    width:100%;
    border:2px solid #e5e7eb;
    border-radius:12px;
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    margin-bottom:18px;
    background:white;
}

.doc-left{
    display:flex;
    align-items:center;
    gap:16px;
    flex:1;
    min-width:0;
}

.doc-icon{
    font-size:42px;
    color:#1d7cff;
}

.doc-info h3{
    font-size:19px;
    margin-bottom:6px;
    color:#111827;
}

.doc-info p{
    font-size:14px;
    color:#6b7280;
}

.doc-right{
    display:flex;
    align-items:center;
    gap:14px;
    flex-shrink:0;
}

.status-uploaded{
    color:#22b72f;
    font-weight:bold;
    white-space:nowrap;
}

.btn-upload{
    width:120px;
    height:42px;

    border:2px solid #1d7cff;
    border-radius:8px;

    background:white;
    color:#1d7cff;

    font-weight:bold;
    font-size:14px;

    display:flex;
    align-items:center;
    justify-content:center;

    text-decoration:none;
    cursor:pointer;
}

.upload-form{
    display:flex;
    align-items:center;
    gap:12px;
}

.file-box{
    width:120px;
    height:42px;

    border:2px dashed #1d7cff;
    border-radius:8px;

    color:#1d7cff;
    background:#f8fbff;

    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;

    font-weight:bold;
    font-size:14px;
    cursor:pointer;
}

.file-box input{
    display:none;
}

.file-box span{
    max-width:90px;
    overflow:hidden;
    white-space:nowrap;
    text-overflow:ellipsis;
}

.file-box i{
    font-size:22px;
}

@media(max-width:800px){
    .doc-right{
        width:100%;
    }

    .upload-form{
        width:100%;
        flex-direction:column;
        align-items:stretch;
    }

    .file-box{
        width:100%;
    }

    .btn-upload{
        width:100%;
    }
}

.btn-delete{
    color:#ef4444;
    font-size:26px;
    cursor:pointer;
}

.note{
    background:#eef4fd;
    padding:22px;
    border-radius:12px;
    margin-top:28px;
    color:#374151;
}

.note h3{
    margin-bottom:12px;
}

.note li{
    margin-left:20px;
    line-height:1.8;
}

.btn-area{
    display:flex;
    justify-content:flex-end;
    margin-top:35px;
}

.btn-submit{
    background:#0057e7;
    color:white;
    border:none;
    border-radius:8px;
    padding:15px 50px;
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

    .document-card{
        flex-direction:column;
        align-items:flex-start;
        gap:18px;
    }

    .doc-right{
        width:100%;
        justify-content:space-between;
    }

    .btn-area{
        justify-content:center;
    }

    .btn-submit{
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
            <p>Halo, <?php echo $nama_peserta; ?></p>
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

            <a href="upload.php" class="active">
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
                <h1>Upload Dokumen</h1>
            </div>

            <div class="topbar-right">
                <span class="welcome">Halo, <?php echo $nama_peserta; ?></span>

                <div class="notif" onclick="window.location.href='notifikasi.php'">
                    <i class='bx bx-bell'></i>

                    <?php if($jumlah_notifikasi > 0){ ?>
                        <div class="badge"><?php echo $jumlah_notifikasi; ?></div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <section class="upload-box">

            <p class="subtitle">Upload dokumen yang diperlukan untuk pendaftaran</p>

            <div class="document-card">
                <div class="doc-left">
                    <div class="doc-icon"><i class='bx bx-file'></i></div>
                    <div class="doc-info">
                        <h3>Kartu Pelajar</h3>
                        <p>Format: JPG/PNG/PDF (Maks. 2MB)</p>
                    </div>
                </div>

                <div class="doc-right">

                    <?php if(isset($dokumen['kartu_pelajar'])){ ?>

                        <span class="status-uploaded">Terupload</span>

                        <a href="uploads/<?php echo $dokumen['kartu_pelajar']; ?>" target="_blank" class="btn-upload">
                            Lihat
                        </a>

                        <a href="hapus_dokumen.php?jenis=kartu_pelajar" class="btn-delete" onclick="return confirm('Hapus dokumen ini?')">
                            <i class='bx bx-trash'></i>
                        </a>

                    <?php } else { ?>

                        <form action="proses_upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
                            <input type="hidden" name="jenis_dokumen" value="kartu_pelajar">

                            <label class="file-box">
                                <i class='bx bx-upload'></i>
                                <span>Pilih</span>
                                <input type="file" name="dokumen" required onchange="showFileName(this)">
                            </label>

                            <button type="submit" class="btn-upload">Upload</button>
                        </form>

                    <?php } ?>

                </div>
            </div>  
                
            <div class="document-card">
                <div class="doc-left">
                    <div class="doc-icon"><i class='bx bx-image'></i></div>
                    <div class="doc-info">
                        <h3>Foto 3x4</h3>
                        <p>Format: JPG/PNG (Maks. 2MB)</p>
                    </div>
                </div>

                <div class="doc-right">
                    <?php if(isset($dokumen['foto_3x4'])){ ?>

                        <span class="status-uploaded">Terupload</span>

                        <a href="uploads/<?php echo $dokumen['foto_3x4']; ?>" target="_blank" class="btn-upload">
                            Lihat
                        </a>

                        <a href="hapus_dokumen.php?jenis=foto_3x4" class="btn-delete" onclick="return confirm('Hapus dokumen ini?')">
                            <i class='bx bx-trash'></i>
                        </a>

                    <?php } else { ?>

                        <form action="proses_upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
                            <input type="hidden" name="jenis_dokumen" value="foto_3x4">

                            <label class="file-box">
                                <i class='bx bx-upload'></i>
                                <span>Pilih</span>
                                <input type="file" name="dokumen" required onchange="showFileName(this)">
                            </label>

                            <button type="submit" class="btn-upload">Upload</button>
                        </form>

                    <?php } ?>
                </div>
            </div>

            <div class="document-card">
                <div class="doc-left">
                    <div class="doc-icon"><i class='bx bx-file-blank'></i></div>
                    <div class="doc-info">
                        <h3>Surat Rekomendasi</h3>
                        <p>Format: PDF (Maks. 2MB)</p>
                    </div>
                </div>

                <div class="doc-right">
                    <?php if(isset($dokumen['surat_rekomendasi'])){ ?>

                        <span class="status-uploaded">Terupload</span>

                        <a href="uploads/<?php echo $dokumen['surat_rekomendasi']; ?>" target="_blank" class="btn-upload">
                            Lihat
                        </a>

                        <a href="hapus_dokumen.php?jenis=surat_rekomendasi" class="btn-delete" onclick="return confirm('Hapus dokumen ini?')">
                            <i class='bx bx-trash'></i>
                        </a>

                    <?php } else { ?>

                        <form action="proses_upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
                            <input type="hidden" name="jenis_dokumen" value="surat_rekomendasi">

                            <label class="file-box">
                                <i class='bx bx-upload'></i>
                                <span>Pilih</span>
                                <input type="file" name="dokumen" required onchange="showFileName(this)">
                            </label>

                            <button type="submit" class="btn-upload">Upload</button>
                        </form>

                    <?php } ?>
                </div>
            </div>

            <div class="document-card">
                <div class="doc-left">
                    <div class="doc-icon"><i class='bx bx-file'></i></div>
                    <div class="doc-info">
                        <h3>Bukti Prestasi (Jika Ada)</h3>
                        <p>Format: PDF/JPG/PNG (Maks. 2MB)</p>
                    </div>
                </div>

                <div class="doc-right">
                    <?php if(isset($dokumen['bukti_prestasi'])){ ?>

                        <span class="status-uploaded">Terupload</span>

                        <a href="uploads/<?php echo $dokumen['bukti_prestasi']; ?>" target="_blank" class="btn-upload">
                            Lihat
                        </a>

                        <a href="hapus_dokumen.php?jenis=bukti_prestasi" class="btn-delete" onclick="return confirm('Hapus dokumen ini?')">
                            <i class='bx bx-trash'></i>
                        </a>

                    <?php } else { ?>

                        <form action="proses_upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
                            <input type="hidden" name="jenis_dokumen" value="bukti_prestasi">

                            <label class="file-box">
                                <i class='bx bx-upload'></i>
                                <span>Pilih</span>
                                <input type="file" name="dokumen" required onchange="showFileName(this)">
                            </label>

                            <button type="submit" class="btn-upload">Upload</button>
                        </form>

                    <?php } ?>
                    </div>
            </div>

            <div class="note">
                <h3>Catatan:</h3>
                <ul>
                    <li>Pastikan dokumen jelas dan dapat dibaca.</li>
                    <li>Ukuran file maksimal 2MB per dokumen.</li>
                    <li>Format file JPG, PNG, atau PDF.</li>
                </ul>
            </div>

            <div class="btn-area">
                <button class="btn-submit" onclick="window.location.href='status.php'">
                    Simpan & Lanjutkan
                </button>
            </div>

        </section>

    </main>

</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("show");
}    
function showFileName(input){
    const fileName = input.closest(".file-box").querySelector("span");

    if(input.files.length > 0){
        fileName.textContent = input.files[0].name;
    }else{
        fileName.textContent = "Pilih";
    }
}
</script>

</body>
</html>