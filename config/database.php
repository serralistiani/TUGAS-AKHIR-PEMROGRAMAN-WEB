<?php
// Koneksi database Nailé Beauty Studio (XAMPP: user root tanpa password)
// Database dan tabel dibuat otomatis, jadi tidak perlu import manual.

$host    = "localhost";
$user    = "root";
$pass    = "";
$nama_db = "naile_beauty";

// supaya error MySQL tidak menghentikan halaman, kita cek manual
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = @mysqli_connect($host, $user, $pass);

if ($koneksi) {
    mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS $nama_db CHARACTER SET utf8mb4");
    mysqli_select_db($koneksi, $nama_db);

    mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS customers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(120) NOT NULL UNIQUE,
        whatsapp VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
}

// dikembalikan ke halaman yang memanggil: $koneksi = include "../config/database.php";
return $koneksi;