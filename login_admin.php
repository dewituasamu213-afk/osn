<?php
include 'config.php';
session_start();

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users 
                                  WHERE email='$email' 
                                  AND role='admin' 
                                  LIMIT 1");

    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard_admin.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Akun admin tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin</title>

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    min-height:100vh;
    background:#f7f1ff;
}

.container{
    display:flex;
    min-height:100vh;
}

.left{
    width:45%;
    background:linear-gradient(160deg,#e9d5ff,#f8f0ff);
    display:flex;
    align-items:center;
    justify-content:center;
    padding:30px;
}

.left img{
    width:100%;
    max-width:620px;
}

.right{
    width:55%;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px;
}

.login-box{
    width:100%;
    max-width:560px;
    background:white;
    padding:45px 55px;
    border-radius:35px;
    box-shadow:0 8px 25px rgba(0,0,0,0.06);
}

.admin-icon{
    width:65px;
    height:65px;
    border-radius:50%;
    background:linear-gradient(135deg,#8b00ff,#6d28d9);
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
    margin:0 auto 18px;
}

.login-box h1{
    text-align:center;
    font-size:32px;
    margin-bottom:8px;
}

.login-box .subtitle{
    text-align:center;
    color:#999;
    font-size:20px;
    margin-bottom:45px;
}

.form-group{
    margin-bottom:28px;
}

.form-group label{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:21px;
    margin-bottom:8px;
}

.form-group label i{
    font-size:25px;
}

.input-box{
    display:flex;
    align-items:center;
    border:2px solid #999;
    border-radius:8px;
    height:52px;
    padding:0 14px;
}

.password-box{
    position:relative;
}

.toggle-password{
    cursor:pointer;
    font-size:24px;
    color:#777;
    margin-left:10px;
}

.input-box i{
    font-size:24px;
    color:#777;
    margin-right:10px;
}

.input-box input{
    width:100%;
    border:none;
    outline:none;
    font-size:18px;
}

.input-box input::placeholder{
    color:#999;
}

.forgot{
    text-align:right;
    margin-top:-10px;
    margin-bottom:35px;
}

.forgot a{
    color:#1d7cff;
    text-decoration:none;
    font-size:18px;
}

.btn-login{
    width:100%;
    height:48px;
    border:none;
    border-radius:7px;
    background:linear-gradient(90deg,#6d36c9,#7c3aed);
    color:white;
    font-size:22px;
    font-weight:bold;
    cursor:pointer;
}

.register{
    text-align:center;
    margin-top:18px;
    font-size:18px;
}

.register a{
    color:#1d7cff;
    text-decoration:none;
}

.error{
    background:#ffe5e5;
    color:#d60000;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    text-align:center;
}

@media(max-width:850px){
    .container{
        display:block;
    }

    .left{
        display:none;
    }

    .right{
        width:100%;
        min-height:100vh;
        padding:25px;
    }

    .login-box{
        padding:35px 25px;
        border-radius:25px;
    }

    .login-box h1{
        font-size:28px;
    }

    .login-box .subtitle{
        font-size:17px;
    }

    .form-group label{
        font-size:18px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="left">
        <img src="admin-login.png" alt="Ilustrasi Admin">
    </div>

    <div class="right">
        <div class="login-box">

            <div class="admin-icon">
                <i class='bx bx-shield'></i>
            </div>

            <h1>Login Admin</h1>
            <p class="subtitle">Masuk untuk mengelola sistem</p>

            <?php if($error != ""){ ?>
                <div class="error"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST" autocomplete="off">

                <div class="form-group">
                    <label>
                        <i class='bx bx-envelope'></i>
                        Email atau Username
                    </label>

                    <div class="input-box">
                        <i class='bx bx-envelope'></i>
                        <input type="email" name="email" placeholder="Masukan email atau Username" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <i class='bx bx-lock-alt'></i>
                        Password
                    </label>

                    <div class="input-box password-box">
                        <i class='bx bx-lock-alt'></i>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukan password"
                            required
                        >

                        <i class='bx bx-hide toggle-password'
                        id="togglePassword"></i>
                    </div>
                </div>

                <div class="forgot">
                    <a href="lupa_password.php">Lupa Password?</a>
                </div>

                <button type="submit" name="login" class="btn-login">
                    Login
                </button>

                <div class="register">
                    Belum punya akun?
                    <a href="registrasi.php">Registrasi di sini</a>
                </div>

            </form>

        </div>
    </div>

</div>
<script>

const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");

togglePassword.addEventListener("click", function(){

    if(password.type === "password"){
        password.type = "text";
        this.classList.remove("bx-hide");
        this.classList.add("bx-show");
    }else{
        password.type = "password";
        this.classList.remove("bx-show");
        this.classList.add("bx-hide");
    }

});

</script> 

</body>
</html>