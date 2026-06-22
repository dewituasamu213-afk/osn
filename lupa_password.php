<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password</title>
</head>

<body style="font-family:Arial; background:#eaf4ff; display:flex; justify-content:center; align-items:center; min-height:100vh;">

<div style="background:white; padding:35px; border-radius:20px; width:400px; text-align:center;">

  <h1>Lupa Password</h1>

  <p>Masukkan email anda untuk reset password</p>

  <form action="login_peserta.php" method="POST">
    <input type="email" placeholder="Masukkan email aktif" required
    style="width:100%; padding:12px; margin:15px 0; font-size:16px;">

    <button type="submit"
    style="width:100%; padding:12px; background:#0057e7; color:white; border:none; border-radius:8px; font-size:18px;">
      Kirim
    </button>
  </form>

  <br>

  <a href="login_peserta.php">Kembali ke Login</a>

</div>

</body>
</html>