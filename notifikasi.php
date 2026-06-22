<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login_peserta.php");
    exit;
}

$id_user = $_SESSION['id'];

$queryNotif = mysqli_query($conn,"
SELECT * FROM notifikasi
WHERE user_id='$id_user'
ORDER BY tanggal DESC
");

mysqli_query($conn,"
UPDATE notifikasi
SET status='dibaca'
WHERE user_id='$id_user'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifikasi</title>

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
    max-width:900px;
    margin:0 auto;
    padding:30px 25px;
}

.header-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
    gap:20px;
}

.header h1{
    font-size:30px;
    color:#111827;
    margin-bottom:6px;
}

.header p{
    color:#6b7280;
    font-size:15px;
}

.back{
    display:flex;
    align-items:center;
    gap:8px;
    color:#1d7cff;
    text-decoration:none;
    font-weight:bold;
    padding:11px 17px;
    border-radius:10px;
    background:#eef4ff;
    white-space:nowrap;
}

.back:hover{
    background:#dbeafe;
}

.notif-card{
    background:white;
    border:2px solid #e5e7eb;
    border-radius:14px;
    padding:18px 20px;
    margin-bottom:15px;
    display:flex;
    gap:15px;
    box-shadow:0 0 12px rgba(0,0,0,0.04);
}

.notif-icon{
    width:45px;
    min-width:45px;
    height:45px;
    border-radius:50%;
    background:#eef4ff;
    color:#1d7cff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
}

.notif-text h3{
    font-size:17px;
    color:#111827;
    margin-bottom:6px;
    line-height:1.4;
}

.notif-text small{
    color:#6b7280;
    font-size:13px;
}

.empty{
    background:white;
    border-radius:14px;
    padding:45px 25px;
    text-align:center;
    color:#6b7280;
    border:2px solid #e5e7eb;
}

.empty i{
    font-size:60px;
    color:#1d7cff;
    margin-bottom:10px;
}

@media(max-width:600px){
    .container{
        padding:22px 18px;
    }

    .header-top{
        align-items:flex-start;
        gap:15px;
    }

    .header h1{
        font-size:24px;
    }

    .header p{
        font-size:14px;
    }

    .back{
        padding:10px 14px;
        font-size:14px;
    }

    .notif-card{
        padding:16px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header-top">

        <div class="header">
            <h1>Notifikasi</h1>
            <p>Informasi terbaru tentang pendaftaran Anda.</p>
        </div>

        <a href="dashboard_peserta.php" class="back">
            <i class='bx bx-arrow-back'></i>
            Kembali
        </a>

    </div>

    <?php if(mysqli_num_rows($queryNotif) > 0){ ?>

        <?php while($notif = mysqli_fetch_assoc($queryNotif)){ ?>

            <div class="notif-card">
                <div class="notif-icon">
                    <i class='bx bx-bell'></i>
                </div>

                <div class="notif-text">
                    <h3><?php echo htmlspecialchars($notif['pesan']); ?></h3>
                    <small><?php echo $notif['tanggal']; ?></small>
                </div>
            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty">
            <i class='bx bx-bell-off'></i>
            <h3>Belum ada notifikasi</h3>
        </div>

    <?php } ?>

</div>

</body>
</html>