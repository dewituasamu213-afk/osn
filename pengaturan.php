<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login_admin.php");
    exit;
}

$id_admin = (int) $_SESSION['id'];
$pesan_berhasil = "";
$pesan_error = "";

/* =========================
   PROSES UPDATE PROFIL ADMIN
========================= */
if (isset($_POST['simpan_profil'])) {

    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_baru = $_POST['password_baru'] ?? '';

    if ($nama_lengkap === '' || $email === '') {
        $pesan_error = "Nama lengkap dan email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan_error = "Format email tidak valid.";
    } else {

        /* Cek apakah email sudah dipakai akun lain */
        $cekEmail = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1"
        );

        mysqli_stmt_bind_param($cekEmail, "si", $email, $id_admin);
        mysqli_stmt_execute($cekEmail);
        $hasilEmail = mysqli_stmt_get_result($cekEmail);

        if (mysqli_num_rows($hasilEmail) > 0) {
            $pesan_error = "Email tersebut sudah digunakan oleh akun lain.";
        } else {

            if ($password_baru !== '') {

                if (strlen($password_baru) < 8) {
                    $pesan_error = "Password baru minimal 8 karakter.";
                } else {
                    $password_hash = password_hash(
                        $password_baru,
                        PASSWORD_DEFAULT
                    );

                    $update = mysqli_prepare(
                        $conn,
                        "UPDATE users
                         SET nama_lengkap = ?,
                             email = ?,
                             password = ?
                         WHERE id = ?"
                    );

                    mysqli_stmt_bind_param(
                        $update,
                        "sssi",
                        $nama_lengkap,
                        $email,
                        $password_hash,
                        $id_admin
                    );

                    if (mysqli_stmt_execute($update)) {
                        $pesan_berhasil = "Profil dan password berhasil diperbarui.";
                    } else {
                        $pesan_error = "Profil gagal diperbarui.";
                    }
                }

            } else {

                $update = mysqli_prepare(
                    $conn,
                    "UPDATE users
                     SET nama_lengkap = ?,
                         email = ?
                     WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $update,
                    "ssi",
                    $nama_lengkap,
                    $email,
                    $id_admin
                );

                if (mysqli_stmt_execute($update)) {
                    $pesan_berhasil = "Profil admin berhasil diperbarui.";
                } else {
                    $pesan_error = "Profil gagal diperbarui.";
                }
            }
        }
    }
}

/* Ambil data admin terbaru */
$qAdmin = mysqli_prepare(
    $conn,
    "SELECT id, username, role, nama_lengkap, email,
            foto_profil, status, created_at
     FROM users
     WHERE id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($qAdmin, "i", $id_admin);
mysqli_stmt_execute($qAdmin);

$hasilAdmin = mysqli_stmt_get_result($qAdmin);
$admin = mysqli_fetch_assoc($hasilAdmin);

if (!$admin) {
    session_unset();
    session_destroy();

    header("Location: login_admin.php");
    exit;
}

$nama_admin = $admin['nama_lengkap'] ?? 'Admin';
$foto_profil = $admin['foto_profil'] ?? '';
$email_admin = $admin['email'] ?? '';
$username_admin = $admin['username'] ?? '-';
$foto_admin = $admin['foto_profil'] ?? '';
$status_admin = $admin['status'] ?? 'aktif';
$tanggal_gabung = $admin['created_at'] ?? null;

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
           date('Y', $waktu);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pengaturan Admin</title>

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
    margin:auto;
    margin-bottom:12px;
    border-radius:50%;
    background:white;
    color:#7c3aed;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    font-size:42px;
}

.profile-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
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

.mobile-btn{
    display:none;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:28px;
}

.topbar-left h1{
    font-size:30px;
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

.date-admin{
    display:flex;
    align-items:center;
    gap:7px;
    white-space:nowrap;
}

.date-admin i{
    font-size:22px;
}

.notif-admin{
    position:relative;
    color:#374151;
    text-decoration:none;
    font-size:27px;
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

/* ================= WRAPPER ================= */

.settings-wrapper{
    width:100%;
}

.tabs{
    display:flex;
    align-items:center;
    gap:8px;
    border-bottom:2px solid #e5e7eb;
    margin-bottom:22px;
    overflow-x:auto;
}

.tab-button{
    padding:14px 20px;
    border:none;
    border-bottom:3px solid transparent;
    background:transparent;
    color:#4b5563;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    white-space:nowrap;
}

.tab-button.active{
    color:#2563eb;
    border-bottom-color:#2563eb;
}

.tab-content{
    display:none;
}

.tab-content.active{
    display:block;
}

.settings-card{
    width:100%;
    background:white;
    border:2px solid #eef2f7;
    border-radius:14px;
    padding:28px;
    box-shadow:0 0 12px rgba(0,0,0,0.05);
    margin-bottom:22px;
}

/* ================= MESSAGE ================= */

.message{
    padding:14px 17px;
    border-radius:9px;
    margin-bottom:20px;
    font-size:14px;
}

.message-success{
    background:#ecfdf3;
    color:#15803d;
    border:1px solid #bbf7d0;
}

.message-error{
    background:#fff1f2;
    color:#dc2626;
    border:1px solid #fecdd3;
}

/* ================= FORM ================= */

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    color:#374151;
    font-weight:bold;
}

.input-box{
    position:relative;
}

.input-box input{
    width:100%;
    height:48px;
    border:2px solid #e5e7eb;
    border-radius:9px;
    padding:0 45px 0 14px;
    font-size:15px;
    outline:none;
}

.input-box input:focus{
    border-color:#7c3aed;
}

.toggle-password{
    position:absolute;
    top:50%;
    right:15px;
    transform:translateY(-50%);
    color:#6b7280;
    font-size:23px;
    cursor:pointer;
}

.input-note{
    display:block;
    margin-top:7px;
    color:#6b7280;
    font-size:13px;
}

.btn-area{
    display:flex;
    justify-content:flex-end;
    margin-top:25px;
}

.btn-save{
    padding:14px 30px;
    border:none;
    border-radius:8px;
    background:#0057e7;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

/* ================= ACCOUNT INFORMATION ================= */

.account-info{
    background:#eef4ff;
    border-radius:12px;
    padding:22px;
}

.account-info-title{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:20px;
}

.account-info-title i{
    color:#2563eb;
    font-size:25px;
}

.info-row{
    display:grid;
    grid-template-columns:160px 20px 1fr;
    gap:8px;
    margin-bottom:14px;
    color:#374151;
}

.info-row:last-child{
    margin-bottom:0;
}

.status-active{
    display:inline-block;
    width:max-content;
    padding:5px 11px;
    border-radius:20px;
    background:#dcfce7;
    color:#16a34a;
    font-size:13px;
    font-weight:bold;
}

/* ================= SYSTEM ================= */

.system-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
}

.system-item{
    border:2px solid #e5e7eb;
    border-radius:12px;
    padding:20px;
}

.system-item i{
    font-size:31px;
    color:#7c3aed;
    margin-bottom:12px;
}

.system-item h3{
    font-size:17px;
    margin-bottom:7px;
}

.system-item p{
    color:#6b7280;
    font-size:14px;
    line-height:1.5;
}

/* ================= BACKUP ================= */

.backup-box{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
}

.backup-card{
    border:2px solid #e5e7eb;
    border-radius:12px;
    padding:22px;
}

.backup-card i{
    font-size:35px;
    margin-bottom:12px;
}

.backup-card h3{
    margin-bottom:8px;
}

.backup-card p{
    color:#6b7280;
    font-size:14px;
    line-height:1.5;
    margin-bottom:18px;
}

.backup-card.excel i{
    color:#16a34a;
}

.backup-card.pdf i{
    color:#ef4444;
}

.backup-button{
    display:flex;
    align-items:center;
    justify-content:center;
    width:160px;
    height:50px;
    border-radius:8px;
    color:white;
    text-decoration:none;
    font-weight:bold;
    font-size:14px;
}

.backup-button i{
    display:none;
}

.backup-button.excel{
    background:#16a34a;
}

.backup-button.pdf{
    background:#ef4444;
}

/* ================= TABLET & MOBILE ================= */

@media(max-width:900px){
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
        padding:20px;
    }

    .mobile-btn{
        width:45px;
        height:45px;
        margin-bottom:15px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:10px;
        background:white;
        box-shadow:0 2px 8px rgba(0,0,0,0.10);
        font-size:28px;
        cursor:pointer;
    }

    .topbar-right{
        display:none;
    }

    .system-grid,
    .backup-box{
        grid-template-columns:1fr;
    }
}

@media(max-width:600px){
    .content{
        padding:15px;
    }

    .topbar-left h1{
        font-size:24px;
    }

    .settings-card{
        padding:20px 16px;
    }

    .info-row{
        grid-template-columns:1fr;
        gap:5px;
    }

    .info-row span:nth-child(2){
        display:none;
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

        <div class="profile"
            onclick="window.location.href='profil_admin.php?from=pengaturan.php'">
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
                <span class="icon">
                    <i class="bx bx-home"></i>
                </span>
                <span>Dashboard</span>
            </a>

            <a href="kelola_peserta.php">
                <span class="icon">
                    <i class="bx bx-group"></i>
                </span>
                <span>Peserta</span>
            </a>

            <a href="verifikasi_peserta.php">
                <span class="icon">
                    <i class="bx bx-shield"></i>
                </span>
                <span>Verifikasi peserta</span>
            </a>

            <a href="jadwal_pendaftaran.php">
                <span class="icon">
                    <i class="bx bx-calendar"></i>
                </span>
                <span>Jadwal pendaftaran</span>
            </a>

            <a href="laporan.php">
                <span class="icon">
                    <i class="bx bx-file-find"></i>
                </span>
                <span>Laporan</span>
            </a>

            <a href="pengaturan.php" class="active">
                <span class="icon">
                    <i class="bx bx-cog"></i>
                </span>
                <span>Pengaturan</span>
            </a>

            <a href="logout_admin.php" class="logout">
                <span class="icon">
                    <i class="bx bx-log-out"></i>
                </span>
                <span>Logout</span>
            </a>

        </div>

    </aside>

    <main class="content">

        <div class="mobile-btn" onclick="toggleSidebar()">
            <i class="bx bx-menu"></i>
        </div>

        <div class="topbar">

            <div class="topbar-left">
                <h1>Pengaturan</h1>
                <p>Kelola profil dan pengaturan akun admin</p>
            </div>

            <div class="topbar-right">
                <span><i class='bx bx-calendar'></i> <?php echo date('d M Y'); ?></span>
                <a href="notifikasi_admin.php" class="notif-top">
                    <i class='bx bx-bell'></i>
                </a>

                <a href="profil_admin.php?from=pengaturan.php" class="admin-small">
                    <?php if(!empty($foto_profil)){ ?>
                        <img src="uploads/profil/<?php echo $foto_profil; ?>?v=<?php echo time(); ?>">
                    <?php } else { ?>
                        <i class='bx bx-user-circle'></i>
                    <?php } ?>
                    <?php echo htmlspecialchars($nama_admin); ?>
                </a>
            </div>

        </div>

        <section class="settings-wrapper">

            <div class="tabs">

                <button
                    type="button"
                    class="tab-button active"
                    onclick="openTab('profil', this)"
                >
                    Profil Admin
                </button>

                <button
                    type="button"
                    class="tab-button"
                    onclick="openTab('sistem', this)"
                >
                    Pengaturan Sistem
                </button>

                <button
                    type="button"
                    class="tab-button"
                    onclick="openTab('backup', this)"
                >
                    Backup Data
                </button>

            </div>

            <!-- ================= PROFIL ADMIN ================= -->

            <div class="tab-content active" id="profil">

                <div class="settings-card">

                    <?php if ($pesan_berhasil !== "") { ?>
                        <div class="message message-success">
                            <?php echo htmlspecialchars($pesan_berhasil); ?>
                        </div>
                    <?php } ?>

                    <?php if ($pesan_error !== "") { ?>
                        <div class="message message-error">
                            <?php echo htmlspecialchars($pesan_error); ?>
                        </div>
                    <?php } ?>

                    <form method="POST" autocomplete="off">

                        <div class="form-group">
                            <label>Nama Lengkap</label>

                            <div class="input-box">
                                <input
                                    type="text"
                                    name="nama_lengkap"
                                    value="<?php
                                    echo htmlspecialchars($nama_admin);
                                    ?>"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Email</label>

                            <div class="input-box">
                                <input
                                    type="email"
                                    name="email"
                                    value="<?php
                                    echo htmlspecialchars($email_admin);
                                    ?>"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Password Baru</label>

                            <div class="input-box">
                                <input
                                    type="password"
                                    name="password_baru"
                                    id="passwordBaru"
                                    placeholder="Kosongkan jika tidak ingin mengubah"
                                >

                                <i
                                    class="bx bx-hide toggle-password"
                                    id="togglePassword"
                                ></i>
                            </div>

                            <small class="input-note">
                                Password minimal 8 karakter.
                                Kosongkan jika tidak ingin mengganti password.
                            </small>
                        </div>

                        <div class="btn-area">
                            <button
                                type="submit"
                                name="simpan_profil"
                                class="btn-save"
                            >
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>

                <div class="account-info">

                    <div class="account-info-title">
                        <i class="bx bx-info-circle"></i>
                        <h3>Informasi Akun</h3>
                    </div>

                    <div class="info-row">
                        <span>Username</span>
                        <span>:</span>
                        <strong>
                            <?php echo htmlspecialchars($username_admin); ?>
                        </strong>
                    </div>

                    <div class="info-row">
                        <span>Role</span>
                        <span>:</span>
                        <strong>Administrator</strong>
                    </div>

                    <div class="info-row">
                        <span>Status akun</span>
                        <span>:</span>
                        <strong class="status-active">
                            <?php echo ucfirst($status_admin); ?>
                        </strong>
                    </div>

                    <div class="info-row">
                        <span>Bergabung sejak</span>
                        <span>:</span>
                        <strong>
                            <?php echo tanggalIndonesia($tanggal_gabung); ?>
                        </strong>
                    </div>

                </div>

            </div>

            <!-- ================= PENGATURAN SISTEM ================= -->

            <div class="tab-content" id="sistem">

                <div class="settings-card">

                    <h2 style="margin-bottom:20px;">
                        Informasi Sistem
                    </h2>

                    <div class="system-grid">

                        <div class="system-item">
                            <i class="bx bx-globe"></i>
                            <h3>Nama Sistem</h3>
                            <p>
                                Sistem Pendaftaran Olimpiade Sains
                                Tingkat Daerah.
                            </p>
                        </div>

                        <div class="system-item">
                            <i class="bx bx-data"></i>
                            <h3>Database</h3>
                            <p>
                                Sistem menggunakan database
                                MySQL bernama db_olimpiade.
                            </p>
                        </div>

                        <div class="system-item">
                            <i class="bx bx-shield-quarter"></i>
                            <h3>Keamanan Login</h3>
                            <p>
                                Password disimpan menggunakan
                                password hash dan diverifikasi saat login.
                            </p>
                        </div>

                        <div class="system-item">
                            <i class="bx bx-calendar-check"></i>
                            <h3>Jadwal Pendaftaran</h3>
                            <p>
                                Jadwal dapat diatur melalui menu
                                Jadwal Pendaftaran.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            <!-- ================= BACKUP DATA ================= -->

            <div class="tab-content" id="backup">

                <div class="settings-card">

                    <h2 style="margin-bottom:8px;">
                        Backup dan Export Data
                    </h2>

                    <p style="color:#6b7280; margin-bottom:22px;">
                        Unduh salinan data peserta untuk kebutuhan
                        laporan dan penyimpanan cadangan.
                    </p>

                    <div class="backup-box">

                        <div class="backup-card excel">

                            <i class="bx bx-spreadsheet"></i>

                            <h3>Export Excel</h3>

                            <p>
                                Unduh seluruh data pendaftaran peserta
                                dalam format Microsoft Excel.
                            </p>

                            <a
                                href="export_excel.php"
                                class="backup-button excel"
                            >
                                <i class="bx bx-download"></i>
                                Unduh Excel
                            </a>

                        </div>

                        <div class="backup-card pdf">

                            <i class="bx bxs-file-pdf"></i>

                            <h3>Export PDF</h3>

                            <p>
                                Tampilkan laporan peserta dan simpan
                                dalam format PDF melalui menu cetak.
                            </p>

                            <a
                                href="export_pdf.php"
                                target="_blank"
                                class="backup-button pdf"
                            >
                                <i class="bx bx-download"></i>
                                Unduh PDF
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("show");
}

function openTab(tabId, button){
    const tabContents = document.querySelectorAll(".tab-content");
    const tabButtons = document.querySelectorAll(".tab-button");

    tabContents.forEach(function(tab){
        tab.classList.remove("active");
    });

    tabButtons.forEach(function(tabButton){
        tabButton.classList.remove("active");
    });

    document.getElementById(tabId).classList.add("active");
    button.classList.add("active");
}

const passwordBaru = document.getElementById("passwordBaru");
const togglePassword = document.getElementById("togglePassword");

togglePassword.addEventListener("click", function(){

    if(passwordBaru.type === "password"){
        passwordBaru.type = "text";
        this.classList.remove("bx-hide");
        this.classList.add("bx-show");
    }else{
        passwordBaru.type = "password";
        this.classList.remove("bx-show");
        this.classList.add("bx-hide");
    }
});
</script>

</body>
</html>