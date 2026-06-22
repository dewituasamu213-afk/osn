<?php
session_start();

if(isset($_POST['logout'])){

    session_unset();
    session_destroy();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logout</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f5f7fb;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.box{
    background:white;
    padding:35px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 0 15px rgba(0,0,0,0.08);
    width:350px;
}

h2{
    margin-bottom:15px;
    color:#111827;
}

p{
    color:#6b7280;
    margin-bottom:25px;
}

.btn{
    display:flex;
    gap:10px;
    justify-content:center;
}

button,
a{
    padding:12px 20px;
    border:none;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
    cursor:pointer;
}

.logout-btn{
    background:#ef4444;
    color:white;
}

.cancel-btn{
    background:#e5e7eb;
    color:#111827;
}
</style>
</head>
<body>

<div class="box">

    <h2>Logout</h2>

    <p>Apakah Anda yakin ingin keluar dari sistem?</p>

    <div class="btn">

        <form method="POST">
            <button type="submit" name="logout" class="logout-btn">
                Ya, Logout
            </button>
        </form>

        <a href="dashboard_peserta.php" class="cancel-btn">
            Batal
        </a>

    </div>

</div>

</body>
</html>