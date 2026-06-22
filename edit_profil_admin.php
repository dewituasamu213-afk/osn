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

$pesan = "";

if (isset($_POST['simpan'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    $foto_baru = $admin['foto_profil'];

    if (!empty($_FILES['foto_profil']['name'])) {

        $folder = "uploads/profil/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_file = time() . "_" . basename($_FILES['foto_profil']['name']);
        $target = $folder . $nama_file;

        if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target)) {
            $foto_baru = $nama_file;
        }
    }

    mysqli_query($conn, "
        UPDATE users SET
            username='$username',
            nama_lengkap='$nama_lengkap',
            email='$email',
            no_hp='$no_hp',
            foto_profil='$foto_baru'
        WHERE id='$id_admin'
    ");

    header("Location: profil_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Profil Admin</title>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f5f7fb;
}

.container{
    max-width:800px;
    margin:40px auto;
    padding:20px;
}

.card{
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 5px 18px rgba(0,0,0,0.08);
}

h1{
    margin-bottom:25px;
}

.form-group{
    margin-bottom:18px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:10px;
    font-size:15px;
}

.btn-area{
    display:flex;
    gap:12px;
    margin-top:25px;
}

button, a{
    padding:12px 18px;
    border-radius:10px;
    border:none;
    text-decoration:none;
    font-weight:bold;
    cursor:pointer;
}

button{
    background:#8b5cf6;
    color:white;
}

a{
    background:#e5e7eb;
    color:#111827;
}
</style>
</head>

<body>

<div class="container">
    <div class="card">

        <h1>Edit Profil Admin</h1>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" required>
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($admin['nama_lengkap']); ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" value="<?php echo htmlspecialchars($admin['no_hp']); ?>">
            </div>

            <div class="form-group">
                <label>Foto Profil</label>
                <input type="file" name="foto_profil" accept="image/*">
            </div>

            <div class="btn-area">
                <button type="submit" name="simpan">Simpan Perubahan</button>
                <a href="profil_admin.php">Batal</a>
            </div>

        </form>

    </div>
</div>

</body>
</html>