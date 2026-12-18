<?php
// Tahan output dulu, supaya baris kosong sebelum <?php di file halaman
// tidak membuat session_start() dan header() error
ob_start();
// =====================================================
// PINTU MASUK DI VERCEL
// Semua alamat (/admin/login.php, /customer/booking.php, dst)
// diarahkan ke sini, lalu file PHP aslinya dijalankan.
// File ini tidak dipakai di XAMPP.
// =====================================================

$root = dirname(__DIR__);
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

if (substr($path, -1) === '/') {
    $path .= 'index.php';
}

function tidak_ditemukan(): void
{
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

// Folder config/api dan file tersembunyi tidak boleh dibuka dari browser
if (preg_match('#(^|/)\.|^/(config|api)(/|$)|\.\.#', $path)) {
    tidak_ditemukan();
}

$file = realpath($root . $path);
if ($file === false || !is_file($file) || strpos($file, $root . DIRECTORY_SEPARATOR) !== 0) {
    // "/admin" tanpa garis miring -> coba admin/index.php
    if ($file !== false && is_dir($file) && is_file($file . '/index.php')) {
        header('Location: ' . rtrim($path, '/') . '/');
        exit;
    }
    tidak_ditemukan();
}

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

// Cadangan untuk gambar/css/js kalau tidak dilayani langsung oleh Vercel
$mime = [
    'css' => 'text/css', 'js' => 'application/javascript', 'png' => 'image/png',
    'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif',
    'webp' => 'image/webp', 'svg' => 'image/svg+xml', 'ico' => 'image/x-icon',
    'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf',
];
if (isset($mime[$ext])) {
    header('Content-Type: ' . $mime[$ext]);
    header('Cache-Control: public, max-age=86400');
    readfile($file);
    exit;
}
if ($ext !== 'php') {
    tidak_ditemukan();
}

// ---------- Session disimpan di Supabase (tabel php_sessions) ----------
require $root . '/config/database.php';

class SupabaseSessionHandler implements SessionHandlerInterface
{
    public function __construct(private PDO $pdo, private int $lifetime) {}

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string|false
    {
        $stmt = $this->pdo->prepare('SELECT data FROM php_sessions WHERE id = ? AND expires_at > now()');
        $stmt->execute([$id]);
        $data = $stmt->fetchColumn();
        return $data === false ? '' : $data;
    }

    public function write(string $id, string $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO php_sessions (id, data, expires_at) VALUES (?, ?, ?)
             ON CONFLICT (id) DO UPDATE SET data = excluded.data, expires_at = excluded.expires_at'
        );
        return $stmt->execute([$id, $data, gmdate('Y-m-d H:i:s', time() + $this->lifetime) . '+00']);
    }

    public function destroy(string $id): bool
    {
        return $this->pdo->prepare('DELETE FROM php_sessions WHERE id = ?')->execute([$id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        return $this->pdo->exec('DELETE FROM php_sessions WHERE expires_at < now()');
    }
}

$lifetime = 60 * 60 * 4; // login bertahan 4 jam
ini_set('session.gc_maxlifetime', (string) $lifetime);
ini_set('session.gc_probability', '1');
ini_set('session.gc_divisor', '100');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_set_save_handler(new SupabaseSessionHandler($pdo, $lifetime), true);

// ---------- Jalankan halaman aslinya ----------
$_SERVER['SCRIPT_NAME']     = $path;
$_SERVER['PHP_SELF']        = $path;
$_SERVER['SCRIPT_FILENAME'] = $file;
chdir(dirname($file));
unset($root, $ext, $mime, $lifetime);

require $file;
