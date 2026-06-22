<?php
include 'config.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    $konfirmasi = trim($_POST['konfirmasi_password']);

    if (strlen($password) < 8) {
        $error = "Password minimal 8 karakter!";
    } elseif ($password !== $konfirmasi) {
        $error = "Password dan konfirmasi password tidak sama!";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            $username = strtolower(str_replace(' ', '_', $nama_lengkap));
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $simpan = mysqli_query($conn, "INSERT INTO users 
            (username, password, nama_lengkap, email, role)
            VALUES 
            ('$username', '$password_hash', '$nama_lengkap', '$email', 'peserta')");

            if ($simpan) {
                echo "<script>
                    alert('Registrasi berhasil! Silakan login.');
                    window.location.href='login.php';
                </script>";
                exit;
            } else {
                $error = "Registrasi gagal!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi Peserta </title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial, Helvetica, sans-serif;
}

body{
  background:white;
}

.container{
  display:flex;
  min-height:100vh;
}

.left{
  width:48%;
}

.left img{
  width:100%;
  height:100vh;
  object-fit:cover;
  display:block;
}

.right{
  width:52%;
  padding:35px 80px;
  display:flex;
  flex-direction:column;
  justify-content:center;
}

.title{
  font-size:38px;
  font-weight:900;
  margin-bottom:6px;
}

.subtitle{
  font-size:20px;
  color:#999;
  margin-bottom:25px;
}

.form-group{
  margin-bottom:18px;
}

label{
  font-size:20px;
  display:flex;
  align-items:center;
  gap:10px;
  margin-bottom:8px;
}

.input-box{
  width:100%;
  height:55px;
  border:3px solid #999;
  border-radius:8px;
  display:flex;
  align-items:center;
  padding:0 12px;
}

.input-box i{
  font-size:20px;
  color:#999;
  margin-right:12px;
}

.input-box input{
    width:100%;
    border:none;
    outline:none;
    font-size:18px;
    background:transparent;
    color:#111;
}

.input-box:focus-within{
    border-color:#2563eb;
    box-shadow:none;
}

.input-box input{
    font-size:18px !important;
}

.eye{
  cursor:pointer;
}

.syarat-btn{
  width:100%;
  height:50px;
  border:none;
  border-radius:8px;
  background:#edf3ff;
  color:#0057e7;
  font-size:17px;
  font-weight:bold;
  cursor:pointer;
}

.syarat-box{
  display:none;
  background:#f5f7ff;
  border:2px solid #d9e4ff;
  border-radius:10px;
  padding:15px 18px;
  margin-top:12px;
}

.syarat-box ul{
  padding-left:20px;
}

.syarat-box li{
  font-size:15px;
  color:#555;
  line-height:1.7;
  margin-bottom:6px;
}

.check{
  display:flex;
  align-items:center;
  gap:10px;
  font-size:17px;
  margin:18px 0;
}

.check input{
  width:18px;
  height:18px;
}

.btn{
  width:100%;
  height:56px;
  border:none;
  border-radius:6px;
  background:#0057e7;
  color:white;
  font-size:22px;
  font-weight:bold;
  cursor:pointer;
}

.login{
  text-align:center;
  margin-top:20px;
  font-size:18px;
}

.login a{
  color:#1f7aff;
  text-decoration:none;
}

/* TABLET */
@media(max-width:1000px){
  .container{
    flex-direction:column;
  }

  .left{
    width:100%;
    height:300px;
  }

  .left img{
    height:300px;
  }

  .right{
    width:100%;
    padding:35px 40px;
  }
}

/* HP */
@media(max-width:600px){
  .left{
    height:220px;
  }

  .left img{
    height:220px;
  }

  .right{
    padding:25px 20px;
  }

  .title{
    font-size:28px;
  }

  .subtitle{
    font-size:15px;
  }

  label{
    font-size:15px;
  }

  .input-box{
    height:48px;
    border:2px solid #999;
  }

  .input-box input{
    font-size:15px;
  }

  .input-box i{
    font-size:15px;
  }

  .syarat-btn{
    font-size:15px;
  }

  .syarat-box li{
    font-size:13px;
  }

  .check{
    font-size:14px;
    align-items:flex-start;
  }

  .btn{
    height:50px;
    font-size:18px;
  }

  .login{
    font-size:15px;
  }
}
</style>
</head>

<body>

<div class="container">

  <div class="left">
    <img src="ilustrasi.png" alt="Ilustrasi Registrasi">
  </div>

  <div class="right">

    <h1 class="title">Registrasi Peserta</h1>
    <p class="subtitle">Lengkapi data di bawah ini untuk membuat akun</p>
    <?php if($error): ?>
  <div style="background:#ffecec;color:red;padding:12px;border-radius:8px;margin-bottom:15px;">
    <?= $error ?>
  </div>
<?php endif; ?>

<?php if($success): ?>
  <div style="background:#e9ffe9;color:green;padding:12px;border-radius:8px;margin-bottom:15px;">
    <?= $success ?> <a href="login.php">Login sekarang</a>
  </div>
<?php endif; ?>

   <form method="POST" autocomplete="off">

      <div class="form-group">
        <label><i class="fa-regular fa-user"></i> Nama Lengkap</label>
        <div class="input-box">
          <i class="fa-regular fa-user"></i>
          <input type="text" name="nama_lengkap" placeholder="Masukan Nama Lengkap" required>
        </div>
      </div>

      <div class="form-group">
        <label><i class="fa-regular fa-envelope"></i> Email</label>
        <div class="input-box">
          <i class="fa-regular fa-envelope"></i>
          <input type="email" name="email" placeholder="Masukan email aktif" autocomplete="off" required>
        </div>
      </div>

      <div class="form-group">
        <label><i class="fa-solid fa-lock"></i> Password</label>
        <div class="input-box">
          <i class="fa-solid fa-lock"></i>
          <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
          <i class="fa-regular fa-eye eye" onclick="togglePassword('password', this)"></i>
        </div>
      </div>

      <div class="form-group">
        <label><i class="fa-solid fa-lock"></i> Konfirmasi Password</label>
        <div class="input-box">
          <i class="fa-solid fa-lock"></i>
          <input type="password" id="confirmPassword" name="konfirmasi_password" placeholder="Ulangi password" required>
          <i class="fa-regular fa-eye eye" onclick="togglePassword('confirmPassword', this)"></i>
        </div>
      </div>

      <div class="check">
  <input type="checkbox" required>

  <span>
    Saya setuju dengan
    <a href="#" onclick="toggleSyarat(event)">syarat dan ketentuan</a>
  </span>
</div>

<div class="syarat-box" id="syaratBox">
  <ul>
    <li>Peserta wajib mengisi data dengan benar.</li>
    <li>Email yang digunakan harus aktif.</li>
    <li>Password minimal terdiri dari 8 karakter.</li>
    <li>Peserta wajib mengikuti seluruh jadwal kegiatan.</li>
    <li>Data digunakan untuk proses pendaftaran Olimpiade Sains.</li>
  </ul>
</div>

      <button type="submit" class="btn">Daftar</button>

    </form>

    <div class="login">
      Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>

  </div>

</div>

<script>
function togglePassword(id, icon){
  const input = document.getElementById(id);

  if(input.type === "password"){
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  }else{
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}

function toggleSyarat(event){

  event.preventDefault();

  const box = document.getElementById("syaratBox");

  if(box.style.display === "block"){

    box.style.display = "none";

  }else{

    box.style.display = "block";

  }
  
}
</script>

</body>
</html>