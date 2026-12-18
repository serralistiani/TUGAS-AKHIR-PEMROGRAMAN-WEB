<?php
session_start();

// Memastikan customer sudah login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/storage_helper.php';

$customerId = (int) $_SESSION['customer_id'];
$uploadDir = __DIR__ . '/../assets/images/reviews/';
$uploadPathForDatabase = 'assets/images/reviews/';
$maxFileSize = 5 * 1024 * 1024; // 5 MB

// Token keamanan form
if (empty($_SESSION['csrf_review'])) {
    $_SESSION['csrf_review'] = bin2hex(random_bytes(32));
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Mengambil pesanan yang sudah selesai dan belum pernah direview
$stmt = $pdo->prepare("
    SELECT p.id, p.tanggal, p.jam, l.nama AS layanan
    FROM pesanan p
    JOIN layanan l ON l.id = p.layanan_id
    WHERE p.customer_id = ?
      AND p.status = 'Selesai'
      AND NOT EXISTS (
          SELECT 1
          FROM reviews r
          WHERE r.pesanan_id = p.id
      )
    ORDER BY p.tanggal DESC, p.jam DESC
");
$stmt->execute([$customerId]);
$pesananSelesai = $stmt->fetchAll();

// Memproses pengiriman review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_review'])) {
    $pesananId = filter_input(INPUT_POST, 'pesanan_id', FILTER_VALIDATE_INT);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $komentar = trim($_POST['komentar'] ?? '');
    $csrfToken = $_POST['csrf_token'] ?? '';
    $fotoRelatif = null;
    $fotoTersimpan = null;

    if (!hash_equals($_SESSION['csrf_review'], $csrfToken)) {
        header("Location: review.php?pesan=csrf");
        exit;
    }

    if (!$pesananId || !$rating || $rating < 1 || $rating > 5 || $komentar === '') {
        header("Location: review.php?pesan=gagal");
        exit;
    }

    // Pastikan pesanan benar-benar milik customer dan berstatus selesai
    $stmt = $pdo->prepare("
        SELECT id
        FROM pesanan
        WHERE id = ? AND customer_id = ? AND status = 'Selesai'
    ");
    $stmt->execute([$pesananId, $customerId]);

    if (!$stmt->fetch()) {
        header("Location: review.php?pesan=tidak_valid");
        exit;
    }

    // Cek ulang agar satu pesanan hanya dapat diberi satu review
    $stmt = $pdo->prepare("SELECT id FROM reviews WHERE pesanan_id = ?");
    $stmt->execute([$pesananId]);

    if ($stmt->fetch()) {
        header("Location: review.php?pesan=sudah");
        exit;
    }
    
   
    // Foto bersifat opsional. Jika diunggah, simpan ke assets/images/reviews/
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['foto'];

        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > $maxFileSize) {
            header("Location: review.php?pesan=foto_gagal");
            exit;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($allowedTypes[$mimeType]) || @getimagesize($file['tmp_name']) === false) {
            header("Location: review.php?pesan=format_foto");
            exit;
        }

        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            header("Location: review.php?pesan=folder_gagal");
            exit;
        }

        $fileName = 'review_' . bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
        $destination = $uploadDir . $fileName;

try {
    $fotoRelatif = uploadCustomDesign($file, 'reviews');
} catch (Exception $e) {
    error_log('Gagal upload foto review: ' . $e->getMessage());

    header("Location: review.php?pesan=foto_gagal");
    exit;
}
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO reviews
                (customer_id, pesanan_id, rating, komentar, status, foto)
            VALUES (?, ?, ?, ?, 'Disetujui', ?)
        ");

        $stmt->execute([
            $customerId,
            $pesananId,
            $rating,
            $komentar,
            $fotoRelatif
        ]);

        header("Location: review.php?pesan=berhasil");
        exit;
    } catch (PDOException $e) {
        // Hapus file jika penyimpanan review ke database gagal
        if ($fotoTersimpan && is_file($fotoTersimpan)) {
            unlink($fotoTersimpan);
        }

        // Jangan tampilkan detail error database kepada pengunjung
        error_log('Gagal menyimpan review: ' . $e->getMessage());
        header("Location: review.php?pesan=gagal");
        exit;
    }
}

// Mengambil ringkasan rating dari review yang disetujui
$stmt = $pdo->query("
    SELECT COUNT(*) AS total_review, COALESCE(AVG(rating), 0) AS rata_rating
    FROM reviews
    WHERE status = 'Disetujui'
");
$ringkasan = $stmt->fetch();

// Mengambil semua review yang sudah disetujui
$stmt = $pdo->query("
    SELECT r.rating, r.komentar, r.foto, r.created_at,
           c.nama, l.nama AS layanan
    FROM reviews r
    JOIN customers c ON c.id = r.customer_id
    JOIN pesanan p ON p.id = r.pesanan_id
    JOIN layanan l ON l.id = p.layanan_id
    WHERE r.status = 'Disetujui'
    ORDER BY r.created_at DESC
");
$semuaReview = $stmt->fetchAll();

// Mengambil review milik customer yang sedang login
$stmt = $pdo->prepare("
    SELECT r.*, l.nama AS layanan
    FROM reviews r
    JOIN pesanan p ON p.id = r.pesanan_id
    JOIN layanan l ON l.id = p.layanan_id
    WHERE r.customer_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$customerId]);
$reviewSaya = $stmt->fetchAll();

$pesan = $_GET['pesan'] ?? '';
$notifikasi = [
    'berhasil'    => ['success', 'Terima kasih! Review kamu berhasil dikirim.'],
    'gagal'       => ['error', 'Review belum berhasil dikirim. Periksa kembali data yang kamu masukkan.'],
    'tidak_valid' => ['error', 'Pesanan tidak valid atau bukan milik akun kamu.'],
    'sudah'       => ['warning', 'Pesanan ini sudah pernah kamu review.'],
    'csrf'        => ['error', 'Sesi formulir berakhir. Silakan coba kirim kembali.'],
    'foto_gagal'  => ['error', 'Foto gagal diunggah. Coba pilih foto lain.'],
    'format_foto' => ['error', 'Format foto harus JPG, PNG, atau WEBP.'],
    'folder_gagal'=> ['error', 'Folder penyimpanan foto belum dapat dibuat.'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Words of Love | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --pink: #c77d96;
    --pink-dark: #87515f;
    --pink-soft: #fff5f7;
    --pink-line: #f0dce2;
    --text: #514247;
    --muted: #987d85;
    --gold: #d9ad62;
    --white: #fff;
}

/* ==============================
   BODY & BACKGROUND
============================== */

body {
    font-family: 'Poppins', sans-serif;
    color: var(--text);
    background:
        radial-gradient(ellipse at 8% 12%, rgba(247, 207, 220, .75), transparent 36%),
        radial-gradient(ellipse at 90% 35%, rgba(255, 225, 232, .75), transparent 38%),
        linear-gradient(135deg, #fff8f8 0%, #fce9ee 48%, #fffaf7 100%);
    background-attachment: fixed;
    line-height: 1.6;
    overflow-x: hidden;
    isolation: isolate;
    position: relative;
}

/* Gelombang pink bagian atas */
body::before {
    content: "";
    position: fixed;
    width: 120vw;
    height: 58vh;
    top: 18vh;
    left: -15vw;
    border-radius: 48% 52% 60% 40% / 45% 40% 60% 55%;
    background: linear-gradient(
        135deg,
        rgba(246, 202, 216, .30),
        rgba(255, 240, 243, .12),
        rgba(255, 255, 255, .18)
    );
    transform: rotate(-9deg);
    filter: blur(2px);
    pointer-events: none;
    z-index: 0;
}

/* Gelombang cream-pink bagian bawah */
body::after {
    content: "";
    position: fixed;
    width: 115vw;
    height: 52vh;
    right: -20vw;
    bottom: -25vh;
    border-radius: 55% 45% 35% 65% / 50% 55% 45% 50%;
    background: linear-gradient(
        120deg,
        rgba(255, 255, 255, .25),
        rgba(244, 195, 210, .28),
        rgba(255, 239, 241, .15)
    );
    transform: rotate(-12deg);
    filter: blur(3px);
    pointer-events: none;
    z-index: 0;
}

/* Pastikan konten berada di atas gelombang */
.booking-navbar,
.review-container {
    position: relative;
    z-index: 1;
}
/* ==============================
   NAVBAR NAILÉ
============================== */

.booking-navbar {
    min-height: 95px;
    padding: 15px 5%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    background: rgba(255, 248, 249, .82);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-bottom: 1px solid rgba(240, 220, 226, .65);
    position: relative;
    z-index: 10;
}

.booking-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 27px;
    line-height: 1.1;
    color: #784451;
    text-decoration: none;
    flex-shrink: 0;
}

.booking-logo .logo-bow {
    width: 55px;
    height: 55px;
    object-fit: contain;
}

.booking-menu {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 28px;
}

.booking-menu > a:not(.logout-btn) {
    color: #70434d;
    font-size: 13px;
    text-decoration: none;
    transition: .3s;
}

.booking-menu > a:not(.logout-btn):hover,
.booking-menu > a:not(.logout-btn).active {
    color: #c46d83;
    border-bottom: 2px solid #c46d83;
    padding-bottom: 6px;
}

/* PROFILE */

.profile-dropdown {
    position: relative;
    display: flex;
    align-items: center;
    flex-shrink: 0;
}

.profile-btn {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fbe8ed;
    color: #b87586;
    font-size: 18px;
    text-decoration: none;
    transition: .3s;
}

.profile-btn:hover {
    background: #f3d4dd;
}

.profile-content {
    display: none;
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    min-width: 165px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 18px #00000018;
    padding: 8px;
    z-index: 1000;
}

.profile-content a {
    display: block;
    padding: 11px 14px;
    color: #70434d;
    font-size: 13px;
    text-decoration: none;
    border-radius: 8px;
}

.profile-content a:hover {
    background: #fbe8ed;
}

.profile-dropdown:hover .profile-content,
.profile-dropdown:focus-within .profile-content {
    display: block;
}

/* LOGOUT */
.logout-btn {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    padding: 12px 25px !important;
    border-radius: 50px !important;
    background: #c9788d !important;
    color: #ffffff !important;
    font-size: 13px;
    text-decoration: none !important;
    white-space: nowrap;
    border: none !important;
    transition: .3s ease;
}

.logout-btn:hover {
    background: #b9657b !important;
    color: #ffffff !important;
    text-decoration: none !important;
    transform: translateY(-2px);
}
/* ==============================
   REVIEW CONTAINER
============================== */

.review-container {
    width: min(1250px, calc(100% - 60px));
    margin: 0 auto;
    padding: 65px 0 90px;
}

/* ==============================
   HERO REVIEW
============================== */

.hero {
    position: relative;
    overflow: hidden;
    text-align: center;
    padding: 75px 25px 70px;
    margin-bottom: 30px;
    border-radius: 28px;
    background: linear-gradient(
        110deg,
        rgba(250, 225, 232, .96),
        rgba(255, 248, 246, .94)
    );
    border: 1px solid #f2dce2;
    box-shadow: 0 10px 30px rgba(184, 117, 134, .08);
}

.hero::before,
.hero::after {
    content: "✧";
    position: absolute;
    color: #c77d96;
    opacity: .45;
    font-size: 75px;
    font-family: Georgia, serif;
}

.hero::before {
    left: 8%;
    top: 15px;
    transform: rotate(-15deg);
}

.hero::after {
    right: 8%;
    bottom: 5px;
    transform: rotate(15deg);
}

.eyebrow {
    color: #b87586;
    text-transform: uppercase;
    letter-spacing: 4px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 15px;
}

.hero h1 {
    font-family: 'Playfair Display', serif;
    color: #784451;
    font-size: clamp(42px, 6vw, 60px);
    font-weight: 600;
    line-height: 1.2;
    margin-bottom: 15px;
}

.hero p {
    color: #846b73;
    max-width: 650px;
    margin: auto;
    font-size: 15px;
    line-height: 1.8;
}

/* ==============================
   RINGKASAN RATING
============================== */

.summary {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px;
    background: rgba(255, 255, 255, .88);
    border: 1px solid #f1dce2;
    border-radius: 22px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 8px 28px rgba(137, 82, 97, .07);
}

.summary-score {
    text-align: center;
    min-width: 110px;
}

.summary-score strong {
    display: block;
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    color: var(--pink-dark);
    line-height: 1.1;
}

.summary-stars {
    color: var(--gold);
    letter-spacing: 3px;
    font-size: 15px;
}

.summary-caption {
    color: var(--muted);
    font-size: 12px;
    margin-top: 4px;
}

.summary-divider {
    height: 58px;
    width: 1px;
    background: var(--pink-line);
}

.summary-note {
    color: var(--muted);
    font-size: 14px;
    max-width: 330px;
}

/* ==============================
   SECTION
============================== */

.section {
    background: rgba(255, 255, 255, .9);
    border: 1px solid #f1dce2;
    border-radius: 24px;
    padding: 35px;
    margin-bottom: 30px;
    box-shadow: 0 8px 28px rgba(137, 82, 97, .07);
}

.section-heading {
    margin-bottom: 22px;
}

.section-heading h2 {
    font-family: 'Playfair Display', serif;
    color: #784451;
    font-size: 30px;
    font-weight: 600;
}

.section-heading p {
    color: #98717d;
    font-size: 13px;
    margin-top: 5px;
}

/* ==============================
   REVIEW CARD
============================== */

.review-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.review-card {
    background: #fff8fa;
    border: 1px solid #f0dce2;
    border-radius: 20px;
    padding: 24px;
    min-width: 0;
    box-shadow: 0 5px 18px rgba(158, 91, 108, .06);
    transition: .3s ease;
}

.review-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 24px rgba(158, 91, 108, .13);
}

.review-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 10px;
}

.review-card h3 {
    color: #694b54;
    font-size: 15px;
    font-weight: 700;
}

.review-service {
    color: var(--muted);
    font-size: 12px;
    margin-top: 2px;
}

.review-stars {
    color: var(--gold);
    letter-spacing: 2px;
    font-size: 13px;
    white-space: nowrap;
}

.verified {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #8b7180;
    background: #f8edf1;
    border-radius: 30px;
    padding: 5px 9px;
    font-size: 10px;
    margin: 7px 0 10px;
}

.review-comment {
    color: #75666b;
    font-size: 13px;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.review-date {
    color: #aa999d;
    font-size: 11px;
    margin-top: 13px;
}

.review-photo {
    display: block;
    width: 100%;
    max-height: 260px;
    object-fit: cover;
    border-radius: 12px;
    margin-top: 14px;
    border: 1px solid #f0e2e5;
}

/* ==============================
   EMPTY STATE
============================== */

.empty {
    text-align: center;
    color: var(--muted);
    background: #fff8fa;
    border: 1px dashed #e9cfd6;
    border-radius: 15px;
    padding: 30px 18px;
    font-size: 13px;
}

.empty i {
    display: block;
    color: #d4a5b1;
    font-size: 27px;
    margin-bottom: 10px;
}

/* ==============================
   NOTIFICATION
============================== */

.notice {
    padding: 13px 16px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 13px;
}

.notice.success {
    background: #edf8f0;
    color: #39764b;
}

.notice.error {
    background: #fff0f0;
    color: #a34f58;
}

.notice.warning {
    background: #fff7e8;
    color: #916c2e;
}

/* ==============================
   FORM REVIEW
============================== */

.review-form {
    display: grid;
    gap: 8px;
}

.review-form label {
    color: #704c57;
    font-size: 13px;
    font-weight: 700;
    margin-top: 9px;
}

.review-form select,
.review-form textarea,
.review-form input[type="file"] {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #ead3d9;
    border-radius: 11px;
    background: #fffdfd;
    color: var(--text);
    font: inherit;
    font-size: 13px;
    outline: none;
}

.review-form select:focus,
.review-form textarea:focus,
.review-form input[type="file"]:focus {
    border-color: var(--pink);
    box-shadow: 0 0 0 3px rgba(184, 117, 134, .10);
}

.review-form textarea {
    min-height: 125px;
    resize: vertical;
}

.field-help {
    color: #a18d92;
    font-size: 11px;
    margin-top: -3px;
}

.btn-review {
    justify-self: start;
    margin-top: 15px;
    padding: 14px 27px;
    color: white;
    background: #c77d96;
    border: 0;
    border-radius: 50px;
    font: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s ease;
}

.btn-review:hover {
    background: #a85e79;
    transform: translateY(-2px);
}

/* STATUS REVIEW */

.review-status {
    display: inline-block;
    margin-top: 10px;
    padding: 5px 11px;
    border-radius: 30px;
    background: #f8edf1;
    color: var(--pink-dark);
    font-size: 11px;
}

/* ==============================
   RESPONSIVE
============================== */

@media (max-width: 900px) {
    .booking-navbar {
        padding: 15px 3%;
    }

    .booking-menu {
        gap: 17px;
    }

    .booking-logo {
        font-size: 23px;
    }

    .booking-logo .logo-bow {
        width: 45px;
        height: 45px;
    }
}

@media (max-width: 700px) {
    .review-container {
        width: calc(100% - 24px);
        padding-top: 30px;
    }

    .hero {
        padding: 50px 18px;
        border-radius: 21px;
    }

    .hero h1 {
        font-size: 38px;
    }

    .hero::before,
    .hero::after {
        font-size: 48px;
    }

    .summary {
        gap: 15px;
        padding: 18px 12px;
    }

    .summary-note {
        font-size: 12px;
    }

    .section {
        padding: 22px 17px;
        border-radius: 18px;
    }

    .review-grid {
        grid-template-columns: 1fr;
    }

    .section-heading h2 {
        font-size: 25px;
    }

    .booking-navbar {
        flex-wrap: wrap;
        justify-content: center;
    }

    .booking-menu {
        width: 100%;
        margin-left: 0;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
    }
}

@media (max-width: 390px) {
    .summary {
        flex-direction: column;
        text-align: center;
    }

    .summary-divider {
        width: 65px;
        height: 1px;
    }

    .hero h1 {
        font-size: 32px;
    }
}
/* HERO WORDS OF LOVE */
.hero {
    background: linear-gradient(
        115deg,
        rgba(250, 224, 233, .88),
        rgba(255, 250, 248, .88)
    );
    backdrop-filter: blur(8px);
    border: 1px solid rgba(242, 220, 226, .85);
    box-shadow: 0 12px 35px rgba(184, 117, 134, .09);
}

/* KARTU RATING DAN REVIEW */
.summary,
.section {
    background: rgba(255, 255, 255, .82);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(241, 220, 226, .85);
    box-shadow: 0 10px 30px rgba(137, 82, 97, .07);
}

/* KARTU REVIEW */
.review-card {
    background: rgba(255, 248, 250, .88);
}

/* INPUT FORM */
.review-form select,
.review-form textarea,
.review-form input[type="file"] {
    background: rgba(255, 253, 253, .92);
}

/* JUDUL SECTION */
.section-heading h2 {
    font-family: 'Playfair Display', serif;
}

/* =================================
   REVIEW PAGE - GALLERY STYLE
================================= */

body {
    background: #fbe7eb;
    color: #70434d;
    min-height: 100vh;
}

.review-page {
    width: 100%;
    min-height: 100vh;
    padding: 18px;
    background:
        radial-gradient(circle at 15% 35%, #fff7f8 0, transparent 30%),
        radial-gradient(circle at 85% 65%, #f7cbd5 0, transparent 35%),
        linear-gradient(135deg, #fff3f5, #f7d5dd, #fff0f2);
    position: relative;
    overflow: hidden;
}

.review-shell {
    max-width: 1250px;
    min-height: 100vh;
    margin: auto;
    background: rgba(255, 245, 247, 0.82);
    border: 1px solid #f4d2da;
    border-radius: 22px;
    box-shadow: 0 8px 25px rgba(158, 91, 108, 0.15);
    position: relative;
    overflow: hidden;
}

/* WAVE */
.wave {
    position: absolute;
    width: 120%;
    height: 150px;
    left: -10%;
    border-radius: 50%;
    background: rgba(244, 190, 204, 0.25);
    pointer-events: none;
}

.wave-top {
    top: 80px;
    transform: rotate(-4deg);
}

.wave-bottom {
    bottom: -90px;
    background: rgba(238, 174, 190, 0.3);
    transform: rotate(-5deg);
}

/* DEKORASI */
.decoration {
    position: absolute;
    font-size: 35px;
    color: #d58c9f;
    opacity: .7;
    pointer-events: none;
}

.bow-one {
    top: 115px;
    right: 65px;
    width: 120px;
    z-index: 3;
}

.bow-one img {
    width: 120px;
    height: auto;
    display: block;
}

.sparkle-one {
    top: 125px;
    left: 23%;
}

.sparkle-two {
    top: 135px;
    right: 30%;
}

/* NAVBAR */
.gallery-navbar {
    min-height: 95px;
    padding: 15px 5%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255, 247, 248, .8);
    position: relative;
    z-index: 5;
}

.gallery-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 27px;
    line-height: 1.1;
    color: #784451;
    text-decoration: none;
    flex-shrink: 0;
}

.gallery-logo .logo-bow {
    width: 55px;
    height: 55px;
    object-fit: contain;
}

.gallery-menu {
    display: flex;
    align-items: center;
    gap: 28px;
}

.gallery-menu a {
    text-decoration: none;
    color: #70434d;
    font-size: 13px;
    transition: .3s;
}

.gallery-menu a:hover,
.gallery-menu a.active {
    color: #c46d83;
    border-bottom: 2px solid #c46d83;
    padding-bottom: 6px;
}

.gallery-menu .logout-button {
    background: #c9788d;
    color: white !important;
    padding: 11px 23px;
    border-radius: 30px;
    border-bottom: none;
}

/* PROFILE */
.gallery-menu .profile-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.gallery-menu .profile-btn {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fbe8ed;
    color: #b87586;
    font-size: 18px;
}

.gallery-menu .profile-content {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    min-width: 160px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 18px #00000018;
    padding: 8px;
    z-index: 9999;
}

.gallery-menu .profile-content a {
    display: block;
    padding: 11px 14px;
    border-radius: 8px;
    white-space: nowrap;
}

.gallery-menu .profile-dropdown:hover .profile-content,
.gallery-menu .profile-dropdown:focus-within .profile-content {
    display: block;
}

/* HEADER REVIEW */
.gallery-heading {
    text-align: center;
    padding: 35px 15px 25px;
    position: relative;
    z-index: 1;
}

.gallery-heading h1 {
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 42px;
    color: #75434d;
    margin-bottom: 8px;
}

.gallery-heading p {
    font-size: 13px;
    color: #94616c;
    max-width: 650px;
    margin: auto;
}

/* KONTEN REVIEW */
.review-content {
    padding: 20px 5% 65px;
    position: relative;
    z-index: 1;
}

/* RESPONSIVE */
@media (max-width: 950px) {
    .gallery-menu {
        gap: 16px;
    }
}

@media (max-width: 650px) {
    .review-page {
        padding: 10px;
    }

    .gallery-navbar {
        flex-direction: column;
        gap: 15px;
    }

    .gallery-menu {
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
    }

    .gallery-menu a {
        font-size: 11px;
    }

    .gallery-heading h1 {
        font-size: 30px;
    }

    .review-content {
        padding: 20px 4% 45px;
    }

    .bow-one {
        right: 15px;
        width: 75px;
    }

    .bow-one img {
        width: 75px;
    }
}

</style>
</head>

<body>

<div class="review-page">
    <div class="review-shell">

        <!-- DEKORASI -->
        <div class="wave wave-top"></div>
        <div class="wave wave-bottom"></div>

        <div class="decoration bow-one">
            <img src="../assets/images/about/nailé-ribbon.png"
                 alt="Nailé Ribbon">
        </div>

        <div class="decoration sparkle-one">✧</div>
        <div class="decoration sparkle-two">✧</div>

        <!-- NAVBAR -->
        <nav class="gallery-navbar">

            <a href="dashboard.php" class="gallery-logo">
                <img src="../assets/images/about/nailé-ribbon.png"
                     alt="Nailé Bow"
                     class="logo-bow">

                <span>Nailé<br>Beauty Studio</span>
            </a>

            <div class="gallery-menu">
                <a href="dashboard.php">Home</a>
                <a href="services.php">Services</a>
                <a href="gallery.php">Gallery</a>
                <a href="review.php" class="active">Reviews</a>
                <a href="booking.php">Booking</a>
                <a href="about.php">About</a>

                <div class="profile-dropdown">
                    <a href="#" class="profile-btn" title="My Account">
                        <i class="fa-regular fa-user"></i>
                    </a>

                    <div class="profile-content">
                        <a href="my_profile.php">My Profile</a>
                        <a href="my_bookings.php">My Bookings</a>
                    </div>
                </div>

                <a href="logout.php" class="logout-button">Logout</a>
            </div>

        </nav>

<main class="review-content">

    
<section class="gallery-heading">
    <h1>Words of Love ♡</h1>

    <p>
        Every little detail matters. Thank you for sharing
        your beautiful moments and experiences with us.
    </p>
</section>

    <section class="summary" aria-label="Ringkasan rating">
        <div class="summary-score">
            <strong><?= number_format((float) $ringkasan['rata_rating'], 1) ?></strong>
            <div class="summary-stars">★★★★★</div>
            <div class="summary-caption">Customer rating</div>
        </div>
        <div class="summary-divider"></div>
        <p class="summary-note">
            Berdasarkan <?= (int) $ringkasan['total_review'] ?> review pelanggan yang telah dibagikan untuk Nailé Beauty Studio.
        </p>
    </section>

    <?php if (isset($notifikasi[$pesan])): ?>
        <div class="notice <?= e($notifikasi[$pesan][0]) ?>">
            <?= e($notifikasi[$pesan][1]) ?>
        </div>
    <?php endif; ?>

    <section class="section">
        <div class="section-heading">
            <h2>Customer Reviews</h2>
            <p>Cerita dan pengalaman dari pelanggan Nailé Beauty Studio.</p>
        </div>

        <?php if (count($semuaReview) > 0): ?>
            <div class="review-grid">
                <?php foreach ($semuaReview as $review): ?>
                    <article class="review-card">
                        <div class="review-top">
                            <div>
                                <h3><?= e($review['nama']) ?></h3>
                                <div class="review-service"><?= e($review['layanan']) ?></div>
                            </div>
                            <div class="review-stars" aria-label="<?= (int) $review['rating'] ?> dari 5 bintang">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa-solid fa-star" style="opacity: <?= $i <= (int) $review['rating'] ? '1' : '.22' ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <span class="verified"><i class="fa-solid fa-circle-check"></i> Verified Booking</span>
                        <p class="review-comment"><?= nl2br(e($review['komentar'])) ?></p>

                        <?php if (!empty($review['foto'])): ?>

    <?php
    $fotoReview = $review['foto'];

    if (strpos($fotoReview, 'reviews/') === 0) {
        $urlFotoReview = getCustomDesignUrl($fotoReview);
    } else {
        $urlFotoReview = '../' . $fotoReview;
    }
    ?>

    <?php if (!empty($urlFotoReview)): ?>
        <img class="review-photo"
             src="<?= e($urlFotoReview) ?>"
             alt="Foto review pelanggan"
             loading="lazy">
    <?php endif; ?>

<?php endif; ?>

                        <div class="review-date">
                            <?= !empty($review['created_at']) ? e(date('d M Y', strtotime($review['created_at']))) : '' ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">
                <i class="fa-regular fa-heart"></i>
                Belum ada review yang tersedia. Jadilah pelanggan pertama yang berbagi cerita!
            </div>
        <?php endif; ?>
    </section>

    <section class="section">
        <div class="section-heading">
            <h2>Write a Review</h2>
            <p>Ceritakan pengalamanmu setelah menikmati layanan kami.</p>
        </div>

        <?php if (count($pesananSelesai) > 0): ?>
            <form method="POST" class="review-form" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_review']) ?>">

                <label for="pesanan_id">Pilih Pesanan</label>
                <select name="pesanan_id" id="pesanan_id" required>
                    <option value="">-- Pilih layanan yang sudah selesai --</option>
                    <?php foreach ($pesananSelesai as $pesanan): ?>
                        <option value="<?= (int) $pesanan['id'] ?>">
                            <?= e($pesanan['layanan']) ?> — <?= e($pesanan['tanggal']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="rating">Rating</label>
                <select name="rating" id="rating" required>
                    <option value="">-- Berikan penilaian --</option>
                    <option value="5">★★★★★ — Sangat Puas</option>
                    <option value="4">★★★★ — Puas</option>
                    <option value="3">★★★ — Cukup</option>
                    <option value="2">★★ — Kurang Puas</option>
                    <option value="1">★ — Tidak Puas</option>
                </select>

                <label for="komentar">Komentar</label>
                <textarea name="komentar" id="komentar"
                          placeholder="Ceritakan pengalaman kamu di Nailé Beauty Studio..."
                          maxlength="2000" required></textarea>

                <label for="foto">Foto Pengalaman (Opsional)</label>
                <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <small class="field-help">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</small>

                <button type="submit" name="kirim_review" class="btn-review">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Review
                </button>
            </form>
        <?php else: ?>
            <div class="empty">
                <i class="fa-regular fa-calendar-check"></i>
                Kamu belum memiliki pesanan selesai yang bisa direview, atau semua pesanan selesai sudah kamu review.
            </div>
        <?php endif; ?>
    </section>

    <section class="section">
        <div class="section-heading">
            <h2>My Reviews</h2>
            <p>Ulasan yang pernah kamu bagikan kepada kami.</p>
        </div>

        <?php if (count($reviewSaya) > 0): ?>
            <div class="review-grid">
                <?php foreach ($reviewSaya as $review): ?>
                    <article class="review-card">
                        <div class="review-top">
                            <div>
                                <h3><?= e($review['layanan']) ?></h3>
                                <div class="review-service">Review pribadi kamu</div>
                            </div>
                            <div class="review-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa-solid fa-star" style="opacity: <?= $i <= (int) $review['rating'] ? '1' : '.22' ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <p class="review-comment"><?= nl2br(e($review['komentar'])) ?></p>

                        <?php if (!empty($review['foto'])): ?>

    <?php
    $fotoReview = $review['foto'];

    // Foto baru dari Supabase Storage
    if (strpos($fotoReview, 'reviews/') === 0) {
        $urlFotoReview = getCustomDesignUrl($fotoReview);
        if (!$urlFotoReview) {
        error_log("Gagal membuat URL foto review: " . $fotoReview);
    }

    } else {
        // Foto lama dari folder lokal
        $urlFotoReview = '../' . $fotoReview;
    }

    ?>

  <?php if (!empty($review['foto'])): ?>

    <?php
    $fotoReview = $review['foto'];

    if (strpos($fotoReview, 'reviews/') === 0) {
        $urlFotoReview = getCustomDesignUrl($fotoReview);
    } else {
        $urlFotoReview = '../' . $fotoReview;
    }
    ?>

    <?php if (!empty($urlFotoReview)): ?>
        <img class="review-photo"
             src="<?= e($urlFotoReview) ?>"
             alt="Foto review pelanggan"
             loading="lazy">
    <?php endif; ?>

<?php endif; ?>
<?php endif; ?>

                        <span class="review-status"><?= e($review['status']) ?></span>
                        <div class="review-date">
                            <?= !empty($review['created_at']) ? e(date('d M Y', strtotime($review['created_at']))) : '' ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">
                <i class="fa-regular fa-comment-dots"></i>
                Kamu belum memberikan review.
            </div>
        <?php endif; ?>
    </section>
        </div>
</div>

</main>

</body>
</html>
