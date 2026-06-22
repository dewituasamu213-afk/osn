<?php
include 'config.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $email = mysqli_real_escape_string($conn, trim($_POST['email']));
  $password = trim($_POST['password']);

  $query = mysqli_query($conn, "SELECT * FROM users 
  WHERE email='$email' AND role='peserta'");

  if (mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);

    if (password_verify($password, $user['password'])) {
      $_SESSION['id'] = $user['id'];
      $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
      $_SESSION['email'] = $user['email'];
      $_SESSION['role'] = $user['role'];

      header("Location: dashboard_peserta.php");
      exit;
    } else {
      $error = "Password salah!";
    }

  } else {
    $error = "Email tidak ditemukan!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Peserta</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial, Helvetica, sans-serif;
}

body{
  background:#eef5ff;
}

.container{
  min-height:100vh;
  display:flex;
}

/* GAMBAR KIRI */
.left{
  width:45%;
}

.left img{
  width:100%;
  height:100vh;
  object-fit:cover;
  display:block;
}

/* BAGIAN KANAN */
.right{
  width:55%;
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  padding:40px;
  background:
    linear-gradient(rgba(255,255,255,.75),rgba(255,255,255,.75)),
    linear-gradient(135deg,#ffffff,#dcecff);
}

.login-card{
  width:100%;
  max-width:720px;
  min-height:720px;
  background:white;
  border-radius:40px;
  padding:60px 90px;
  display:flex;
  flex-direction:column;
  justify-content:center;
}

.user-icon{
  width:58px;
  height:58px;
  background:#2f80ed;
  color:white;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:30px;
  margin:0 auto 10px;
}

.title{
  text-align:center;
  font-size:34px;
  font-weight:900;
  margin-bottom:5px;
}

.subtitle{
  text-align:center;
  font-size:22px;
  color:#999;
  margin-bottom:38px;
}

.form-group{
  margin-bottom:32px;
}

label{
  font-size:22px;
  display:flex;
  align-items:center;
  gap:14px;
  margin-bottom:8px;
}

.input-box{
  height:55px;
  border:3px solid #999;
  border-radius:8px;
  display:flex;
  align-items:center;
  padding:0 14px;
}

.input-box i{
  font-size:20px;
  color:#777;
  margin-right:14px;
}

.input-box input{
  width:100%;
  border:none;
  outline:none;
  font-size:21px;
  color:#333;
}

.input-box input::placeholder{
  color:#777;
}

.eye{
  cursor:pointer;
}

.forgot{
  text-align:right;
  margin-top:-18px;
  margin-bottom:45px;
}

.forgot a{
  color:#1f7aff;
  text-decoration:none;
  font-size:20px;
}

.btn{
  width:100%;
  height:55px;
  border:none;
  border-radius:8px;
  background:#0057e7;
  color:white;
  font-size:24px;
  font-weight:bold;
  cursor:pointer;
}

.btn{
  display:flex;
  align-items:center;
  justify-content:center;
  text-decoration:none;
}
.register{
  text-align:center;
  margin-top:18px;
  font-size:22px;
}

.register a{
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
    min-height:auto;
    padding:35px;
  }

  .login-card{
    max-width:100%;
    min-height:auto;
    padding:45px 55px;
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
    padding:22px;
  }

  .login-card{
    border-radius:25px;
    padding:30px 22px;
  }

  .user-icon{
    width:48px;
    height:48px;
    font-size:24px;
  }

  .title{
    font-size:26px;
  }

  .subtitle{
    font-size:16px;
    margin-bottom:28px;
  }

  .form-group{
    margin-bottom:24px;
  }

  label{
    font-size:16px;
  }

  .input-box{
    height:48px;
    border:2px solid #999;
  }

  .input-box i{
    font-size:16px;
  }

  .input-box input{
    font-size:15px;
  }

  .forgot{
    margin-top:-10px;
    margin-bottom:30px;
  }

  .forgot a{
    font-size:15px;
  }

  .btn{
    height:50px;
    font-size:18px;
  }

  .register{
    font-size:16px;
  }
}
</style>
</head>

<body>

<div class="container">

  <div class="left">
    <img src="ilustrasi.png" alt="Ilustrasi Login">
  </div>

  <div class="right">

    <div class="login-card">

      <div class="user-icon">
        <i class="fa-solid fa-user"></i>
      </div>

      <h1 class="title">Login peserta</h1>
      <p class="subtitle">Masuk untuk melanjutkan</p>
      
      <?php if($error): ?>
  <div style="background:#ffecec; color:red; padding:12px; border-radius:8px; margin-bottom:20px; text-align:center;">
    <?= $error ?>
  </div>
<?php endif; ?>

      <form method="POST" autocomplete="off">

        <div class="form-group">
          <label><i class="fa-regular fa-envelope"></i> Email atau Username</label>
          <div class="input-box">
            <i class="fa-regular fa-envelope"></i>
            <input type="email" name="email" placeholder="Masukan email" autocomplete="username" value="" required>
          </div>
        </div>

        <div class="form-group">
          <label><i class="fa-solid fa-lock"></i> Password</label>
          <div class="input-box">
            <i class="fa-solid fa-lock"></i>
            <input type="password" id="password" name="password" placeholder="Masukan password" autocomplete="current-password" value="" required>
            <i class="fa-regular fa-eye eye" onclick="togglePassword('password', this)"></i>
          </div>
        </div>

        <div class="forgot">
          <a href="lupa_password.php">Lupa Password?</a>
        </div>

        <button type="submit" class="btn">Login</button>

      </form>

      <div class="register">
        Belum punya akun?<a href="registrasi.php">Registrasi di sini</a>
      </div>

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

window.addEventListener("load", function(){
  setTimeout(function(){
    document.querySelector('input[name="email"]').value = "";
    document.querySelector('input[name="password"]').value = "";
  }, 300);
});

</script>

</body>
</html>