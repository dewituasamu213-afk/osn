<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Olimpiade Sains</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial, Helvetica, sans-serif;
  scroll-behavior:smooth;
}

body{
  background:#eef3fb;
  overflow-x:hidden;
}

/* NAVBAR */
.navbar{
  width:100%;
  background:white;
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:18px 6%;
  position:sticky;
  top:0;
  z-index:1000;
  gap:30px;
}

.logo{
  display:flex;
  align-items:center;
  gap:12px;
}

.logo img{
  width:70px;
}

.logo-text{
  font-size:20px;
  font-weight:900;
  line-height:1.2;
  letter-spacing:3px;
}

.menu{
  display:flex;
  gap:45px;
  flex-wrap:wrap;
  justify-content:center;
}

.menu a{
  text-decoration:none;
  color:black;
  font-size:22px;
  font-weight:500;
  position:relative;
  padding-bottom:8px;
}

.menu a::after{
  content:'';
  width:0%;
  height:3px;
  background:black;
  position:absolute;
  left:0;
  bottom:0;
  transition:0.3s;
}

.menu a.active::after{
  width:100%;
}

.menu a:hover{
  color:#2f80ed;
}

/* BERANDA */
.hero{
  min-height:100vh;
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:40px;
  padding:50px 6%;
  background:
  linear-gradient(rgba(255,255,255,.75),rgba(255,255,255,.75)),
  linear-gradient(135deg,#d8e8ff,#ffffff,#dcecff);
}

.hero-text{
  flex:1;
}

.hero-text h1{
  font-size:65px;
  line-height:1.15;
  font-weight:900;
  margin-bottom:20px;
}

.hero-text span{
  color:#2f80ed;
}

.hero-text p{
  font-size:28px;
  color:#8e8e8e;
  line-height:1.5;
  margin-bottom:50px;
}

.buttons{
  display:flex;
  gap:25px;
  flex-wrap:wrap;
}

.btn{
  text-decoration:none;
  width:240px;
  height:75px;
  border-radius:12px;
  display:flex;
  justify-content:center;
  align-items:center;
  font-size:28px;
  font-weight:bold;
  transition:0.3s;
}

.btn-login{
  background:#2f80ed;
  color:white;
}

.btn-login:hover{
  background:#1768d1;
}

.btn-daftar{
  border:4px solid #2f80ed;
  color:black;
  background:white;
  text-align:center;
}

.btn-daftar:hover{
  background:#2f80ed;
  color:white;
}

.hero-image{
  flex:1;
  display:flex;
  justify-content:center;
}

.hero-image img{
  width:100%;
  max-width:650px;
  border-radius:5px;
  opacity:0.8;
}

/* TENTANG */
.tentang{
  padding:90px 6%;
  background:white;
}

.section-title{
  font-size:45px;
  font-weight:900;
  margin-bottom:30px;
  color:#2f80ed;
}

.tentang p{
  font-size:22px;
  line-height:1.8;
  color:#555;
  max-width:1100px;
}

/* JADWAL */
.jadwal{
  padding:90px 6%;
  background:#eef3fb;
}

.table-box{
  overflow-x:auto;
}

table{
  width:100%;
  border-collapse:collapse;
  background:white;
  border-radius:10px;
  overflow:hidden;
}

table th{
  background:#2f80ed;
  color:white;
  padding:18px;
  font-size:20px;
}

table td{
  padding:18px;
  text-align:center;
  font-size:18px;
  border-bottom:1px solid #ddd;
}

/* FOOTER */
.footer{
  background:#2f80ed;
  color:white;
  text-align:center;
  padding:25px;
  font-size:16px;
}

/* LAPTOP KECIL / LAYAR DIBAGI DUA */
@media(max-width:1100px){

  .navbar{
    flex-direction:column;
    gap:20px;
    padding:18px 20px;
  }

  .menu{
    gap:35px;
  }

  .menu a{
    font-size:24px;
  }

  .hero{
    flex-direction:column;
    text-align:center;
    padding:45px 30px;
  }

  .hero-text h1{
    font-size:48px;
  }

  .hero-text p{
    font-size:22px;
  }

  .buttons{
    justify-content:center;
  }

  .hero-image img{
    max-width:500px;
  }
}

/* HP */
@media(max-width:600px){

  .navbar{
    padding:16px 10px;
  }

  .logo img{
    width:55px;
  }

  .logo-text{
    font-size:15px;
    letter-spacing:2px;
  }

  .menu{
    gap:20px;
  }

  .menu a{
    font-size:16px;
  }

  .hero{
    padding:35px 5%;
    text-align:center;
  }

  .hero-text h1{
    font-size:34px;
  }

  .hero-text p{
    font-size:17px;
  }

  .btn{
    width:100%;
    height:60px;
    font-size:20px;
  }

  .section-title{
    font-size:32px;
  }

  .tentang,
  .jadwal{
    padding:60px 5%;
  }

  .tentang p{
    font-size:16px;
  }

  table th,
  table td{
    font-size:14px;
    padding:12px;
  }
}
</style>
</head>

<body>

<nav class="navbar">

  <div class="logo">
    <img src="logo.jpeg" alt="Logo Universitas">
    <div class="logo-text">
      UNIVERSITAS <br>
      PATTIMURA
    </div>
  </div>

  <div class="menu">
    <a href="#beranda" class="nav-link active">Beranda</a>
    <a href="#tentang" class="nav-link">Tentang</a>
    <a href="#jadwal" class="nav-link">Jadwal</a>
  </div>

</nav>

<section class="hero" id="beranda">

  <div class="hero-text">
    <h1>
      SELAMAT DATANG DI <br>
      <span>OLIMPIADE SAINS</span>
    </h1>

    <p>
      Sistem pendaftaran dan pengelolaan peserta
      Olimpiade Sains Universitas Pattimura
    </p>

    <div class="buttons">
      <a href="login.php" class="btn btn-login">Login</a>
      <a href="registrasi.php" class="btn btn-daftar">Daftar Sekarang</a>
    </div>
  </div>

  <div class="hero-image">
    <img src="image.png" alt="Gedung Universitas">
  </div>

</section>

<section class="tentang" id="tentang">

  <h2 class="section-title">Tentang</h2>

  <p>
    Olimpiade Sains Universitas Pattimura merupakan kegiatan kompetisi akademik
    yang bertujuan untuk meningkatkan kemampuan, kreativitas, dan semangat belajar
    peserta dalam bidang ilmu pengetahuan dan teknologi.
    Sistem ini dibuat untuk memudahkan peserta dalam melakukan pendaftaran,
    melihat jadwal, dan mendapatkan informasi terbaru mengenai kegiatan
    Olimpiade Sains.
  </p>

</section>

<section class="jadwal" id="jadwal">

  <h2 class="section-title">Jadwal Kegiatan</h2>

  <div class="table-box">
    <table>
      <tr>
        <th>Kegiatan</th>
        <th>Tanggal</th>
      </tr>

      <tr>
        <td>Pendaftaran Peserta</td>
        <td>10 Juni 2026</td>
      </tr>

      <tr>
        <td>Seleksi Administrasi</td>
        <td>15 Juni 2026</td>
      </tr>

      <tr>
        <td>Pelaksanaan Olimpiade</td>
        <td>20 Juni 2026</td>
      </tr>

      <tr>
        <td>Pengumuman Pemenang</td>
        <td>25 Juni 2026</td>
      </tr>
    </table>
  </div>

</section>

<footer class="footer">
  © 2026 Olimpiade Sains Universitas Pattimura
</footer>

<script>
const navLinks = document.querySelectorAll('.nav-link');

navLinks.forEach(link => {
  link.addEventListener('click', function(){
    navLinks.forEach(item => {
      item.classList.remove('active');
    });

    this.classList.add('active');
  });
});
</script>

</body>
</html>