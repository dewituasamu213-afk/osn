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

$qPeserta = mysqli_query($conn, "
SELECT 
    p.id AS pendaftaran_id,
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Peserta</title>

<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial, Helvetica, sans-serif;}
body{background:#f7f9fc;}
.container{display:flex;min-height:100vh;}

/* SIDEBAR */
.sidebar{
    width:270px;
    background:linear-gradient(180deg,#8b5cf6,#6d28d9);
    color:white;
    padding:25px 15px;
    position:relative;
}
.close-btn{display:none;}
.profile{text-align:center;margin-bottom:45px;cursor:pointer;}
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
    overflow:hidden;
}
.profile p{font-size:22px;}
.profile-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
}
.menu a{
    display:flex;align-items:center;gap:15px;color:white;
    text-decoration:none;padding:14px 15px;margin:16px 0;
    border-radius:10px;font-size:19px;border:2px solid transparent;
}
.menu a.active{
    background:rgba(255,255,255,0.15);
    border-color:rgba(255,255,255,0.25);
}
.icon{
    width:40px;min-width:40px;height:40px;
    display:flex;align-items:center;justify-content:center;font-size:26px;
}
.logout{margin-top:90px;}

/* CONTENT */
.content{flex:1;padding:30px 45px;}
.mobile-btn{display:none;}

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
.topbar-left p{color:#6b7280;}
.topbar-right{
    display:flex;
    align-items:center;
    gap:18px;
}
.topbar-right i{
    font-size:28px;
    color:#374151;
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
/* BOX */
.table-box{
    background:white;
    border-radius:14px;
    padding:25px;
    box-shadow:0 0 12px rgba(0,0,0,0.06);
    border:2px solid #eef2f7;
}

.filter-area{
    display:grid;
    grid-template-columns:1.5fr 1fr 1fr 1fr auto;
    gap:14px;
    margin-bottom:25px;
}

.filter-area input,
.filter-area select{
    height:45px;
    border:2px solid #e5e7eb;
    border-radius:8px;
    padding:0 14px;
    font-size:14px;
    outline:none;
}

.filter-area input:focus,
.filter-area select:focus{
    border-color:#7c3aed;
}

.btn-filter{
    height:45px;
    padding:0 25px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.table-scroll{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:900px;
}

th,td{
    padding:15px;
    border-bottom:1px solid #e5e7eb;
    text-align:left;
    font-size:14px;
}

th{
    background:#f8fafc;
    color:#374151;
}

.badge-status{
    padding:7px 13px;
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

.aksi{
    display:flex;
    gap:10px;
}

.aksi a{
    width:34px;
    height:34px;
    border-radius:8px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    font-size:20px;
}

.btn-view{
    background:#eef4ff;
    color:#1d7cff;
}

.btn-edit{
    background:#f3e8ff;
    color:#7c3aed;
}

.empty{
    text-align:center;
    color:#6b7280;
    padding:25px;
}

/* MOBILE */
@media(max-width:900px){
    .container{display:block;}

    .sidebar{
        position:fixed;
        left:-300px;
        top:0;
        height:100%;
        width:280px;
        z-index:1000;
        transition:0.3s;
    }

    .sidebar.show{left:0;}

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

    .content{padding:20px;}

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

    .topbar-right{display:none;}

    .filter-area{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<div class="container">

    <aside class="sidebar" id="sidebar">

        <button class="close-btn" onclick="toggleSidebar()">×</button>

        <div class="profile"
            onclick="window.location.href='profil_admin.php?from=kelola_peserta.php'">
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

            <a href="kelola_peserta.php" class="active">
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
                <h1>Data Peserta</h1>
                <p>Kelola semua data peserta yang mendaftar</p>
            </div>

            <div class="topbar-right">
                <span><i class='bx bx-calendar'></i> <?php echo date('d M Y'); ?></span>
                <a href="notifikasi_admin.php" class="notif-top">
                    <i class='bx bx-bell'></i>
                </a>

                <a href="profil_admin.php?from=kelola_peserta.php" class="admin-small">
                    <?php if(!empty($foto_profil)){ ?>
                        <img src="uploads/profil/<?php echo $foto_profil; ?>?v=<?php echo time(); ?>">
                    <?php } else { ?>
                        <i class='bx bx-user-circle'></i>
                    <?php } ?>
                    <?php echo htmlspecialchars($nama_admin); ?>
                </a>
            </div>
        </div>

        <section class="table-box">

            <div class="filter-area">
                <input type="text" id="searchInput" placeholder="Cari nama peserta...">

                <select id="jenjangFilter">
                    <option value="">Semua Jenjang</option>
                    <option value="SD">SD</option>
                    <option value="SMP">SMP</option>
                    <option value="SMA">SMA</option>
                    <option value="SMK">SMK</option>
                </select>

                <select id="bidangFilter">
                    <option value="">Semua Bidang</option>
                    <option value="Matematika">Matematika</option>
                    <option value="Biologi">Biologi</option>
                    <option value="Fisika">Fisika</option>
                    <option value="Kimia">Kimia</option>
                    <option value="Informatika">Informatika</option>
                </select>

                <select id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="terverifikasi">Terverifikasi</option>
                    <option value="ditolak">Ditolak</option>
                </select>

                <button class="btn-filter" onclick="filterTable()">Filter</button>
            </div>

            <div class="table-scroll">
                <table id="pesertaTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>NISN</th>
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
                        if(mysqli_num_rows($qPeserta) > 0){
                            while($row = mysqli_fetch_assoc($qPeserta)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td class="nama"><?php echo htmlspecialchars($row['nama_lengkap'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['nisn'] ?? '-'); ?></td>
                            <td class="jenjang"><?php echo htmlspecialchars($row['jenjang'] ?? '-'); ?></td>
                            <td class="bidang"><?php echo htmlspecialchars($row['bidang_olimpiade'] ?? '-'); ?></td>
                            <td>
                                <?php 
                                echo !empty($row['tanggal_daftar']) 
                                ? date('d M Y', strtotime($row['tanggal_daftar'])) 
                                : '-'; 
                                ?>
                            </td>
                            <td class="status">
                                <span class="badge-status <?php echo $row['status']; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="aksi">
                                    <a class="btn-view" href="detail_peserta.php?id=<?php echo $row['pendaftaran_id']; ?>&from=kelola_peserta.php">
                                        <i class='bx bx-show'></i>
                                    </a>

                                    <a class="btn-edit" href="edit_peserta.php?id=<?php echo $row['pendaftaran_id']; ?>&from=kelola_peserta.php">
                                        <i class='bx bx-edit'></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr>
                            <td colspan="8" class="empty">Belum ada data peserta</td>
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

function filterTable(){
    const search = document.getElementById("searchInput").value.toLowerCase().trim();
    const jenjang = document.getElementById("jenjangFilter").value.toLowerCase().trim();
    const bidang = document.getElementById("bidangFilter").value.toLowerCase().trim();
    const status = document.getElementById("statusFilter").value.toLowerCase().trim();

    const rows = document.querySelectorAll("#pesertaTable tbody tr");

    rows.forEach(row => {
        const nama = row.querySelector(".nama")?.textContent.toLowerCase().trim() || "";
        const rowJenjang = row.querySelector(".jenjang")?.textContent.toLowerCase().trim() || "";
        const rowBidang = row.querySelector(".bidang")?.textContent.toLowerCase().trim() || "";
        const rowStatus = row.querySelector(".status")?.textContent.toLowerCase().trim() || "";

        const cocokNama = nama.includes(search);
        const cocokJenjang = jenjang === "" || rowJenjang === jenjang;
        const cocokBidang = bidang === "" || rowBidang === bidang;
        const cocokStatus = status === "" || rowStatus.includes(status);

        row.style.display = cocokNama && cocokJenjang && cocokBidang && cocokStatus ? "" : "none";
    });
}

document.getElementById("searchInput").addEventListener("keyup", filterTable);
document.getElementById("jenjangFilter").addEventListener("change", filterTable);
document.getElementById("bidangFilter").addEventListener("change", filterTable);
document.getElementById("statusFilter").addEventListener("change", filterTable);
</script>

</body>
</html>