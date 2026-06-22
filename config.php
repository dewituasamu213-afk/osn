<?php
// ==================== CONFIG.PHP ====================
// File pengaturan utama Website Olimpiade

$host       = 'localhost';
$dbname     = 'db_olimpiade';     // Nama database yang kamu buat
$username   = 'root';             // Default XAMPP/Laragon
$password   = '';                 // Kosongkan kalau default

// Membuat Koneksi
$conn = mysqli_connect($host, $username, $password, $dbname);

// Cek Koneksi
if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Setting Waktu Indonesia
date_default_timezone_set('Asia/Jakarta');

// Definisi URL (sesuaikan dengan nama folder project kamu)
define('BASE_URL', 'http://localhost/pendaftaran/'); // Ganti "olimpiade" sesuai nama folder

// Agar tidak error karakter spesial
mysqli_set_charset($conn, "utf8mb4");

echo "";
?>