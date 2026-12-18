<?php
// Kalau koneksi sudah dibuat di request ini, tidak perlu konek lagi
if (isset($pdo) && $pdo instanceof PDO) {
    return;
}

// Di laptop (XAMPP): kalau ada config/database.local.php, file itu yang dipakai.
//   (file .local tidak ikut ke GitHub, jadi password tetap aman)
// Di Vercel: data koneksi diisi di Settings > Environment Variables
if (is_file(__DIR__ . '/database.local.php')) {
    require __DIR__ . '/database.local.php';
    if (isset($pdo) && $pdo instanceof PDO) {
        return;
    }
}

$host = getenv('SUPABASE_DB_HOST');
$port = getenv('SUPABASE_DB_PORT') ?: '5432';
$db   = getenv('SUPABASE_DB_NAME') ?: 'postgres';
$user = getenv('SUPABASE_DB_USER');
$pass = getenv('SUPABASE_DB_PASSWORD');

if (!$host || !$user || !$pass) {
    error_log('Supabase database environment variables are incomplete.');
    http_response_code(500);
    exit('Database configuration error.');
}

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$db;sslmode=require",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection error.');
}
