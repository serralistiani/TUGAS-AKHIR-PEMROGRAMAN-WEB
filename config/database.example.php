<?php
// =====================================================
// KONEKSI DATABASE (Supabase / PostgreSQL) memakai PDO
// Salin file ini menjadi database.php lalu isi datanya
// dari Supabase > Connect > Session pooler
// =====================================================

$host = 'aws-0-ap-southeast-1.pooler.supabase.com'; // Host
$port = '5432';                                     // Port
$db   = 'postgres';                                 // Nama database
$user = 'postgres.xxxxxxxxxxxxxxxxxxxx';            // User
$pass = 'PASSWORD_DATABASE';                        // Password database

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$db;sslmode=require",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // error ditampilkan sebagai exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // hasil query berupa array asosiatif
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}
