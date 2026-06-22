<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial, Helvetica, sans-serif;
}

body{
  min-height:100vh;
  background:
  linear-gradient(rgba(255,255,255,.65), rgba(255,255,255,.65)),
  url('bg.jpg');
  background-size:cover;
  background-position:center;
  background-repeat:no-repeat;
}

.container{
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  padding:30px 20px;
}

.login-box{
  width:100%;
  max-width:650px;
  text-align:center;
}

/* ICON */

.icon-lock{
  width:120px;
  height:120px;
  background:#c9def7;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  margin:0 auto 15px;
}

.icon-lock i{
  font-size:55px;
  color:#2f80ed;
}

/* TITLE */

.title{
  font-size:38px;
  font-weight:900;
  margin-bottom:10px;
}

.subtitle{
  font-size:20px;
  color:#666;
  margin-bottom:30px;
}

/* CARD */

.card{
  width:100%;
  height:120px;
  border:4px solid #666;
  border-radius:10px;
  background:rgba(255,255,255,.70);
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:20px 28px;
  margin-bottom:25px;
  text-decoration:none;
  color:black;
  transition:0.3s;
}

.card:hover{
  transform:translateY(-3px);
  border-color:#2f80ed;
}

.card-left{
  display:flex;
  align-items:center;
  gap:20px;
  text-align:left;
}

.card-icon{
  font-size:58px;
}

.user-icon{
  color:#2f80ed;
}

.admin-icon{
  color:#7c4dff;
}

.card-text h2{
  font-size:24px;
  margin-bottom:6px;
}

.card-text p{
  font-size:17px;
  color:#777;
}

.arrow{
  font-size:38px;
  color:#666;
}

/* REGISTER */

.register{
  margin-top:15px;
  font-size:18px;
}

.register a{
  color:#1f7aff;
  text-decoration:none;
  margin-left:5px;
}

/* TABLET */

@media(max-width:900px){

  .login-box{
    max-width:100%;
  }

}

/* HP */

@media(max-width:600px){

  .container{
    padding:20px 15px;
  }

  .icon-lock{
    width:90px;
    height:90px;
  }

  .icon-lock i{
    font-size:40px;
  }

  .title{
    font-size:28px;
  }

  .subtitle{
    font-size:16px;
    margin-bottom:22px;
  }

  .card{
    height:auto;
    padding:16px;
  }

  .card-left{
    gap:14px;
  }

  .card-icon{
    font-size:42px;
  }

  .card-text h2{
    font-size:18px;
  }

  .card-text p{
    font-size:13px;
  }

  .arrow{
    font-size:25px;
  }

  .register{
    font-size:15px;
  }

}

</style>
</head>

<body>

<div class="container">

  <div class="login-box">

    <div class="icon-lock">
      <i class="fa-solid fa-lock"></i>
    </div>

    <h1 class="title">Login</h1>

    <p class="subtitle">
      Pilih akun yang ingin anda gunakan
    </p>

    <!-- LOGIN PESERTA -->

    <a href="login_peserta.php" class="card">

      <div class="card-left">

        <i class="fa-solid fa-user card-icon user-icon"></i>

        <div class="card-text">
          <h2>Login Peserta</h2>
          <p>Masuk sebagai peserta</p>
        </div>

      </div>

      <i class="fa-solid fa-chevron-right arrow"></i>

    </a>

    <!-- LOGIN ADMIN -->

    <a href="login_admin.php" class="card">

      <div class="card-left">

        <i class="fa-solid fa-shield-halved card-icon admin-icon"></i>

        <div class="card-text">
          <h2>Login Admin</h2>
          <p>Masuk sebagai administrator</p>
        </div>

      </div>

      <i class="fa-solid fa-chevron-right arrow"></i>

    </a>

    <!-- REGISTER -->

    <div class="register">
      Belum punya akun?
      <a href="registrasi.php">Registrasi di sini</a>
    </div>

  </div>

</div>

</body>
</html>