

<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/storage_helper.php';

$pesanUpload = "";

// PROSES UPLOAD BUKTI PEMBAYARAN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id'] ?? 0);

    // Periksa kepemilikan booking dan metode pembayaran
    $stmt = $pdo->prepare("
        SELECT id, metode_pembayaran, status_pembayaran
        FROM pesanan
        WHERE id = ? AND customer_id = ?
    ");

    $stmt->execute([$id, $_SESSION['customer_id']]);
    $pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pesanan) {
        $pesanUpload = "Pesanan tidak ditemukan.";

    } elseif (!in_array($pesanan['metode_pembayaran'], [
        'QRIS',
        'Transfer Bank'
    ], true)) {
        $pesanUpload = "Metode pembayaran ini tidak memerlukan upload bukti.";

    } elseif ($pesanan['status_pembayaran'] === 'Sudah Dibayar') {
        $pesanUpload = "Pembayaran sudah dikonfirmasi.";

    } elseif (
        !in_array($pesanan['status_pembayaran'], [
            'Belum Dibayar',
            'Ditolak'
        ], true)
    ) {
        $pesanUpload = "Bukti pembayaran sedang menunggu verifikasi.";

    } elseif (
        !isset($_FILES['bukti']) ||
        $_FILES['bukti']['error'] !== UPLOAD_ERR_OK
    ) {
        $pesanUpload = "Silakan pilih bukti pembayaran yang valid.";

    } elseif ($_FILES['bukti']['size'] > 5 * 1024 * 1024) {
        $pesanUpload = "Ukuran file maksimal 5 MB.";

    } else {

        $file = $_FILES['bukti']['tmp_name'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file);

        $format = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($format[$mime])) {
            $pesanUpload = "Format harus JPG, PNG, atau WEBP.";

        } else {

            $folder = __DIR__ . '/../assets/images/payment_proofs/';

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaFile = bin2hex(random_bytes(16)) . '.' . $format[$mime];

            if (move_uploaded_file($file, $folder . $namaFile)) {

                $path = 'assets/images/payment_proofs/' . $namaFile;

                $stmt = $pdo->prepare("
                    UPDATE pesanan
                    SET bukti_pembayaran = ?,
                        status_pembayaran = 'Menunggu Verifikasi'
                    WHERE id = ? AND customer_id = ?
                ");

                $stmt->execute([
                    $path,
                    $id,
                    $_SESSION['customer_id']
                ]);

                $_SESSION['pesan_upload'] =
                    "Bukti pembayaran berhasil diunggah dan menunggu verifikasi.";

                header("Location: my_bookings.php");
                exit;

            } else {
                $pesanUpload = "Gagal menyimpan bukti pembayaran.";
            }
        }
    }
}

// PESAN HASIL UPLOAD
if (isset($_SESSION['pesan_upload'])) {
    $pesanUpload = $_SESSION['pesan_upload'];
    unset($_SESSION['pesan_upload']);
}

// AMBIL RIWAYAT BOOKING
$stmt = $pdo->prepare("
    SELECT
        l.nama AS layanan,
        COALESCE(p.total_harga, l.harga) AS harga,
        p.id,
        p.tanggal,
        p.jam,
        p.status,
        p.metode_pembayaran,
        p.status_pembayaran,
        p.bukti_pembayaran,
        p.jenis_desain,
        p.foto_referensi,
        p.desain_katalog_id,
        p.judul_desain,
        p.gambar_desain
    FROM pesanan p
    JOIN layanan l ON l.id = p.layanan_id
    WHERE p.customer_id = ?
    ORDER BY p.tanggal DESC, p.jam DESC
");
$stmt->execute([$_SESSION['customer_id']]);
$riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Bookings | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
     href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/home.css?v=6">

    <style>
       
/* =================================
   MY BOOKINGS - NAILE BEAUTY STUDIO
================================= */

body:has(#my-bookings) {
    margin: 0 !important;
    padding: 24px !important;
    box-sizing: border-box;
    background: #fff4f6 !important;
    font-family: 'Poppins', sans-serif;
}

/* NAVBAR */
body:has(#my-bookings) .booking-navbar {
    width: 100%;
    max-width: none;
    height: 132px;
    min-height: 132px;
    margin: 0 auto;
    padding: 15px 5.5%;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255, 249, 250, 0.97);
    border-radius: 28px 28px 0 0;
}

.booking-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    text-decoration: none;
}

.booking-logo .logo-bow {
    width: 45px;
    height: 52px;
    object-fit: contain;
}

.booking-logo span {
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    line-height: 1.05;
    font-style: italic;
    color: #70434d;
}

.booking-menu {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 25px;
    margin-left: auto;
}

.booking-menu > a:not(.logout-btn) {
    color: #70434d;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    white-space: nowrap;
    transition: 0.3s;
}

.booking-menu > a:not(.logout-btn):hover {
    color: #c97891;
}

/* PROFILE DROPDOWN */
.profile-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.profile-btn {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fbe8ed;
    color: #b87586;
    font-size: 21px;
    text-decoration: none;
    border: none;
}

.profile-btn:hover {
    background: #f3d4dd;
}

.profile-content {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    min-width: 160px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 18px #00000018;
    padding: 8px;
    z-index: 100;
}

.profile-content a {
    display: block;
    padding: 11px 14px;
    color: #70434d;
    text-decoration: none;
    border-radius: 8px;
}

.profile-content a:hover {
    background: #fbe8ed;
}

.profile-dropdown:hover .profile-content {
    display: block;
}

/* LOGOUT */
.booking-menu .logout-btn {
    min-width: 115px;
    padding: 13px 22px;
    border-radius: 30px;
    background: #c97891;
    color: white;
    text-decoration: none;
    text-align: center;
    font-size: 14px;
}

.booking-menu .logout-btn:hover {
    background: #ad5e75;
}

/* =================================
   BACKGROUND & WAVY DECORATION
================================= */

#my-bookings {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    margin: 0 auto;
    padding: 65px 25px 100px;
    box-sizing: border-box;
    border-radius: 0 0 28px 28px;

    background: linear-gradient(
        135deg,
        #fff0f3 0%,
        #fbdfe7 48%,
        #fff3f5 100%
    );
}

/* Gelombang atas */
#my-bookings::before {
    content: "";
    position: absolute;
    z-index: -1;
    top: -110px;
    left: -5%;
    width: 110%;
    height: 290px;

    background: linear-gradient(
        170deg,
        #fff9fa 5%,
        #f9dce5 48%,
        #fce9ee 75%,
        #fff5f6 100%
    );

    border-radius: 0 0 48% 52% / 0 0 32% 45%;
    transform: rotate(-2deg);
    box-shadow:
        0 18px 0 rgba(255,255,255,0.35),
        0 35px 0 rgba(246,202,216,0.22);
}

/* Gelombang bawah */
#my-bookings::after {
    content: "";
    position: absolute;
    z-index: -1;
    left: -8%;
    bottom: -175px;
    width: 116%;
    height: 330px;

    background: linear-gradient(
        175deg,
        #fff5f7 0%,
        #f8dce5 45%,
        #f4cbd9 100%
    );

    border-radius: 52% 48% 0 0 / 32% 42% 0 0;
    transform: rotate(2deg);
    box-shadow:
        0 -18px 0 rgba(255,255,255,0.45),
        0 -38px 0 rgba(248,215,225,0.35);
}

/* Isi halaman di atas gelombang */
#my-bookings > * {
    position: relative;
    z-index: 1;
}


/* =================================
   MY BOOKINGS - NEW DESIGN
================================= */

.booking-filters {
    max-width: 1250px;
    margin: 35px auto 28px;
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.filter-btn {
    min-width: 150px;
    padding: 14px 22px;
    border: 1px solid #f0d1da;
    border-radius: 35px;
    background: rgba(255,255,255,0.55);
    color: #80515f;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.filter-btn:hover,
.filter-btn.active {
    background: #c97891;
    color: white;
    border-color: #c97891;
}

.booking-list {
    max-width: 1250px;
    margin: 0 auto;
    display: grid;
    gap: 22px;
}

.booking-card {
    display: grid;
    grid-template-columns: minmax(220px, 0.9fr) minmax(280px, 1.15fr) minmax(220px, 0.85fr);
    gap: 25px;
    align-items: center;
    padding: 28px;
    background: rgba(255,253,253,0.96);
    border: 1px solid #f2d6df;
    border-radius: 28px;
    box-shadow: 0 10px 30px rgba(145,85,105,0.10);
}

.booking-detail {
    min-width: 0;
    padding-right: 22px;
    border-right: 1px solid #efcbd5;
}

.booking-detail h3 {
    margin: 0 0 16px;
    color: #70434d;
    font-family: 'Playfair Display', serif;
    font-size: 25px;
}

.booking-detail p {
    margin: 10px 0;
    color: #80515f;
    font-size: 14px;
    line-height: 1.6;
}

.booking-detail i {
    width: 25px;
    color: #a65e75;
}

.booking-payment {
    min-width: 0;
}

.payment-heading {
    margin-bottom: 15px;
    padding: 12px 16px;
    border-radius: 16px;
    background: #fce4eb;
    color: #70434d;
    font-size: 17px;
    font-weight: 600;
}

.payment-content {
    display: flex;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
}

.qris-placeholder {
    width: 145px;
    height: 145px;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid #edcbd5;
    border-radius: 18px;
    background:
        repeating-conic-gradient(#70434d 0% 25%, #fff 0% 50%) 50% / 12px 12px;
    box-shadow: inset 0 0 0 8px white;
    text-align: center;
}

.qris-placeholder span {
    padding: 5px 7px;
    background: white;
    color: #a34f69;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.4;
}

.qris-note {
    flex: 1;
    min-width: 130px;
}

.qris-note h4 {
    margin: 0 0 10px;
    color: #70434d;
    font-size: 15px;
}

.qris-note p,
.transfer-info p {
    margin: 7px 0;
    color: #80515f;
    font-size: 13px;
}

.total-price {
    color: #c97891 !important;
    font-size: 23px !important;
    font-weight: 700;
}

.transfer-info {
    padding: 15px;
    border: 1px solid #f0d1da;
    border-radius: 16px;
    background: #fff8fa;
}

.transfer-info strong {
    color: #70434d;
}

.simulation-note {
    margin-top: 10px;
    color: #a06c7b;
    font-size: 11px;
    font-style: italic;
}

.cash-info {
    padding: 18px;
    border-radius: 16px;
    background: #fff4e5;
    color: #805c35;
    font-size: 13px;
    line-height: 1.7;
}

.payment-actions {
    min-width: 0;
}

.booking-status {
    display: inline-block;
    margin-bottom: 15px;
    padding: 10px 16px;
    border-radius: 25px;
    background: #fff1cc;
    color: #936c16;
    font-size: 12px;
    font-weight: 600;
}

.booking-status.confirmed {
    background: #e4f3e7;
    color: #36764b;
}

.booking-status.completed {
    background: #e4f3e7;
    color: #36764b;
}

.booking-status.cancelled {
    background: #fde8ec;
    color: #b0374f;
}

.payment-instructions {
    padding: 17px;
    border-radius: 17px;
    background: #fce8ee;
    color: #70434d;
    font-size: 12px;
    line-height: 1.7;
}

.payment-instructions h4 {
    margin: 0 0 8px;
    font-size: 14px;
}

.payment-instructions ol {
    margin: 0;
    padding-left: 20px;
}

.payment-instructions li {
    margin-bottom: 5px;
}

.form-upload {
    margin-top: 14px;
}

.btn-upload {
    display: inline-block;
    width: 100%;
    padding: 12px 16px;
    border: none;
    border-radius: 28px;
    background: #c97891;
    color: white;
    text-align: center;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-upload:hover {
    background: #ad5e75;
}

.btn-kirim {
    width: 100%;
    margin-top: 9px;
    padding: 11px;
    border: none;
    border-radius: 25px;
    background: #80515f;
    color: white;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
}

.nama-file {
    display: block;
    margin-top: 8px;
    color: #94616c;
    font-size: 11px;
    overflow-wrap: anywhere;
}

.upload-success {
    margin-top: 12px;
    color: #36764b;
    font-size: 12px;
    font-weight: 600;
}

.upload-alert {
    max-width: 1250px;
    margin: 15px auto;
    padding: 13px 18px;
    border-radius: 14px;
    background: #e5f6ea;
    color: #36764b;
    font-size: 13px;
}

.no-booking {
    padding: 35px;
    text-align: center;
    color: #94616c;
    background: #fffdfd;
    border-radius: 20px;
}

.booking-card[hidden] {
    display: none;
}

/* RESPONSIVE BOOKING CARD */
@media (max-width: 1000px) {
    .booking-card {
        grid-template-columns: 1fr 1fr;
    }

    .booking-detail {
        border-right: none;
        border-bottom: 1px solid #efcbd5;
        padding: 0 0 18px;
        grid-column: 1 / -1;
    }

    .payment-actions {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .booking-card {
        grid-template-columns: 1fr;
        padding: 20px;
    }

    .booking-detail,
    .payment-actions {
        grid-column: auto;
    }

    .payment-content {
        align-items: flex-start;
    }

    .filter-btn {
        min-width: 125px;
        padding: 11px 14px;
        font-size: 12px;
    }
}

/* =================================
   RESPONSIVE
================================= */

@media (max-width: 1000px) {
    body:has(#my-bookings) {
        padding: 15px !important;
    }

    body:has(#my-bookings) .booking-navbar {
        height: auto;
        min-height: 132px;
        flex-direction: column;
        gap: 20px;
        padding: 25px;
    }

    .booking-menu {
        flex-wrap: wrap;
        justify-content: center;
        margin-left: 0;
        gap: 18px;
    }
}

@media (max-width: 600px) {
    body:has(#my-bookings) {
        padding: 10px !important;
    }

    body:has(#my-bookings) .booking-navbar {
        width: 100%;
        margin-top: 0;
    }

    .booking-logo span {
        font-size: 27px;
    }

    .booking-menu {
        gap: 14px;
    }

    #my-bookings {
        padding: 45px 15px 70px;
    }

    .riwayat-item {
        flex-direction: column;
        align-items: flex-start;
    }
}
/* FOTO DAN DETAIL BOOKING */
.booking-overview {
    display: flex;
    align-items: center;
    gap: 22px;
    min-width: 0;
}

.booking-image {
    width: 170px;
    min-width: 150px;
    height: 260px;
    object-fit: cover;
    border-radius: 20px;
    border: 1px solid #f3dde3;
    box-shadow: 0 5px 15px rgba(145, 85, 105, 0.10);
}

.booking-detail {
    flex: 1;
    min-width: 0;
}

/* RESPONSIVE */
@media (max-width: 1100px) {
    .booking-overview {
        align-items: flex-start;
    }

    .booking-image {
        width: 125px;
        min-width: 125px;
        height: 200px;
    }
}

@media (max-width: 600px) {
    .booking-overview {
        width: 100%;
        flex-direction: column;
        align-items: flex-start;
    }

    .booking-image {
        width: 100%;
        height: 220px;
    }
}
.nama-desain {
    font-size: 13px;
    color: #B87586;
    font-weight: 500;
    margin-top: 5px;
    margin-bottom: 12px;
}
</style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="booking-navbar">

        <a href="dashboard.php" class="booking-logo">
            <img src="../assets/images/about/nailé-ribbon.png"
                 alt="Nailé Bow"
                 class="logo-bow">

            <span>
                Nailé<br>
                Beauty Studio
            </span>
        </a>

        <div class="booking-menu">
            <a href="dashboard.php">Home</a>
            <a href="services.php">Services</a>
            <a href="gallery.php">Gallery</a>
            <a href="review.php">Reviews</a>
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

            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

    </nav>

    
<!-- MY BOOKINGS -->
<section class="naile-services" id="my-bookings">

    <div class="naile-section-heading">
        <h2>My Bookings</h2>
        <p>Your appointment history and status.</p>
    </div>

    <!-- FILTER BOOKING -->
    <div class="booking-filters">

        <button type="button" class="filter-btn active" data-filter="all">
            <i class="fa-regular fa-calendar"></i> All Bookings
        </button>

        <button type="button" class="filter-btn" data-filter="pending">
            <i class="fa-regular fa-clock"></i> Pending
        </button>

        <button type="button" class="filter-btn" data-filter="confirmed">
            <i class="fa-regular fa-circle-check"></i> Confirmed
        </button>

        <button type="button" class="filter-btn" data-filter="completed">
            <i class="fa-solid fa-check-double"></i> Completed
        </button>

        <button type="button" class="filter-btn" data-filter="cancelled">
            <i class="fa-regular fa-circle-xmark"></i> Cancelled
        </button>

    </div>

    <?php if ($pesanUpload): ?>
        <div class="upload-alert">
            <?= htmlspecialchars($pesanUpload) ?>
        </div>
    <?php endif; ?>

    <?php if (!$riwayat): ?>

        <div class="no-booking">
            You have no bookings yet.
        </div>

    <?php else: ?>

        <div class="booking-list">

            <?php foreach ($riwayat as $row): ?>

                <?php
                $statusAsli = strtolower(trim($row['status'] ?? ''));

                if (in_array($statusAsli, ['pending', 'menunggu konfirmasi'])) {
                    $filterStatus = 'pending';
                    $labelStatus = 'Pending';
                    $classStatus = '';
                } elseif (in_array($statusAsli, ['confirmed', 'dikonfirmasi', 'disetujui'])) {
                    $filterStatus = 'confirmed';
                    $labelStatus = 'Confirmed';
                    $classStatus = 'confirmed';
                } elseif (in_array($statusAsli, ['completed', 'selesai'])) {
                    $filterStatus = 'completed';
                    $labelStatus = 'Completed';
                    $classStatus = 'completed';
                } elseif (in_array($statusAsli, ['cancelled', 'canceled', 'dibatalkan'])) {
                    $filterStatus = 'cancelled';
                    $labelStatus = 'Cancelled';
                    $classStatus = 'cancelled';
                } else {
                    $filterStatus = 'pending';
                    $labelStatus = htmlspecialchars($row['status'] ?? 'Pending');
                    $classStatus = '';
                }

                $metode = $row['metode_pembayaran'] ?? '';
                $statusBayar = $row['status_pembayaran'] ?? 'Belum Dibayar';

                $bolehUpload =
                    in_array($metode, ['QRIS', 'Transfer Bank'], true) &&
                    in_array($statusBayar, ['Belum Dibayar', 'Ditolak'], true) &&
                    !in_array($filterStatus, ['cancelled', 'completed'], true);
                // FOTO BERDASARKAN JENIS LAYANAN
$daftarGambar = [
    'Nail Art' => '02-nail-art.jpg',
    'Manicure' => '03-manicure.jpg',
    'Pedicure' => '04-pedicure.jpg',
    'Eyelash'  => '05-eyelash.jpg'
];

// MENENTUKAN GAMBAR BOOKING
if (
    $row['jenis_desain'] === 'Katalog' &&
    !empty($row['gambar_desain'])
) {
    $gambarLayanan = $row['gambar_desain'];

} elseif (
    $row['jenis_desain'] === 'Custom' &&
    !empty($row['foto_referensi'])
) {
    // Mengambil gambar custom dari Supabase Storage
    $gambarLayanan = getCustomDesignUrl($row['foto_referensi']);

    // Jika gagal mengambil gambar, gunakan gambar default
    if (!$gambarLayanan) {
        $gambarLayanan = '../assets/images/' .
            ($daftarGambar[$row['layanan']] ?? '02-nail-art.jpg');
    }

} else {
    $gambarLayanan = '../assets/images/' .
        ($daftarGambar[$row['layanan']] ?? '02-nail-art.jpg');
}

                ?>
                

                <article class="booking-card"
                    data-status="<?= htmlspecialchars($filterStatus) ?>">

<!-- BOOKING OVERVIEW -->
<div class="booking-overview">

  <img
    src="<?= htmlspecialchars($gambarLayanan) ?>"
    alt="<?= htmlspecialchars($row['judul_desain'] ?: $row['layanan']) ?>"
    class="booking-image"
>

    <!-- BOOKING DETAILS -->
    <div class="booking-detail">

    <h3>
    <?= htmlspecialchars($row['layanan']) ?>
    <i class="fa-solid fa-ribbon"></i>
</h3>

<?php if (!empty($row['judul_desain'])): ?>
    <p class="nama-desain">
        Desain: <?= htmlspecialchars($row['judul_desain']) ?>
    </p>
<?php endif; ?>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            <?= date('d M Y', strtotime($row['tanggal'])) ?>
                        </p>

                        <p>
                            <i class="fa-regular fa-clock"></i>
                            <?= substr($row['jam'], 0, 5) ?>
                        </p>

                        <p>
                            <i class="fa-regular fa-credit-card"></i>
                            Metode Pembayaran:<br>
                            <strong>
                                <?= htmlspecialchars($metode ?: '-') ?>
                            </strong>
                        </p>

                        <p>
                            <i class="fa-solid fa-receipt"></i>
                            Total:
                            <strong>
                                Rp<?= number_format($row['harga'], 0, ',', '.') ?>
                            </strong>
                        </p>

                        </div>
                        <!-- END BOOKING DETAILS -->

                    </div>
                    <!-- END BOOKING OVERVIEW -->

                    <!-- PAYMENT INFORMATION -->
                    <div class="booking-payment">

                        <div class="payment-heading">
                            <i class="fa-regular fa-credit-card"></i>
                            Payment Information
                        </div>

                        <?php if ($metode === 'QRIS'): ?>

                            <div class="payment-content">

                                <div class="qris-placeholder">
                                    <span>
                                        QRIS<br>
                                        SIMULASI<br>
                                        TIDAK DAPAT DIPINDAI
                                    </span>
                                </div>

                                <div class="qris-note">
                                    <h4>QRIS Payment</h4>

                                    <p>Total Pembayaran:</p>

                                    <p class="total-price">
                                        Rp<?= number_format($row['harga'], 0, ',', '.') ?>
                                    </p>

                                    <p class="simulation-note">
                                        QR hanya ilustrasi tampilan, bukan kode pembayaran aktif.
                                    </p>
                                </div>

                            </div>

                        <?php elseif ($metode === 'Transfer Bank'): ?>

                            <div class="transfer-info">

                                <p><strong>Transfer ke:</strong></p>

                                <p>
                                    <strong>Bank BCA (Simulasi)</strong><br>
                                    1234 5678 90<br>
                                    a.n. Nailé Beauty Studio
                                </p>

                                <p>Total Pembayaran:</p>

                                <p class="total-price">
                                    Rp<?= number_format($row['harga'], 0, ',', '.') ?>
                                </p>

                                <p class="simulation-note">
                                    Informasi rekening hanya contoh, bukan rekening aktif.
                                </p>

                            </div>

                        <?php elseif ($metode === 'Tunai di Studio'): ?>

                            <div class="cash-info">
                                <strong>
                                    <i class="fa-solid fa-money-bill-wave"></i>
                                    Cash Payment
                                </strong>

                                <p>
                                    Silakan lakukan pembayaran secara tunai
                                    langsung di Nailé Beauty Studio saat kunjungan.
                                </p>

                                <strong>
                                    Total: Rp<?= number_format($row['harga'], 0, ',', '.') ?>
                                </strong>
                            </div>

                        <?php else: ?>

                            <p class="qris-note">
                                Informasi metode pembayaran belum tersedia.
                            </p>

                        <?php endif; ?>

                    </div>

                    <!-- PAYMENT STATUS & ACTIONS -->
                    <div class="payment-actions">

                        <span class="booking-status <?= $classStatus ?>">
                            <?= htmlspecialchars($labelStatus) ?>
                        </span>

                        <div class="payment-instructions">

                            <h4>Payment Instructions:</h4>

                            <?php if ($metode === 'QRIS'): ?>

                                <ol>
                                    <li>Gunakan QRIS pembayaran resmi dari studio.</li>
                                    <li>Lakukan pembayaran sesuai total tagihan.</li>
                                    <li>Unggah bukti pembayaran di bawah ini.</li>
                                </ol>

                            <?php elseif ($metode === 'Transfer Bank'): ?>

                                <ol>
                                    <li>Transfer ke rekening yang diberikan studio.</li>
                                    <li>Pastikan nominal sesuai total tagihan.</li>
                                    <li>Unggah bukti transfer di bawah ini.</li>
                                </ol>

                            <?php elseif ($metode === 'Tunai di Studio'): ?>

                                <ol>
                                    <li>Datang ke studio sesuai jadwal booking.</li>
                                    <li>Lakukan pembayaran tunai kepada admin.</li>
                                </ol>

                            <?php endif; ?>

                        </div>

                        <p>
                            <strong>Pembayaran:</strong>
                            <?= htmlspecialchars($statusBayar) ?>
                        </p>

                        <?php if ($bolehUpload): ?>

                            <form action="my_bookings.php"
                                method="POST"
                                enctype="multipart/form-data"
                                class="form-upload">

                                <input type="hidden" name="id"
                                    value="<?= (int)$row['id'] ?>">

                                <input type="file" name="bukti"
                                    id="bukti<?= (int)$row['id'] ?>"
                                    accept="image/jpeg,image/png,image/webp"
                                    hidden required>

                                <button type="button" class="btn-upload"
                                    onclick="document.getElementById('bukti<?= (int)$row['id'] ?>').click()">

                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    Upload Bukti Pembayaran

                                </button>

                                <span class="nama-file"
                                    id="nama<?= (int)$row['id'] ?>"></span>

                                <button type="submit" class="btn-kirim"
                                    id="kirim<?= (int)$row['id'] ?>" hidden>
                                    Kirim Bukti Pembayaran
                                </button>

                            </form>

                        <?php elseif ($statusBayar === 'Menunggu Verifikasi'): ?>

                            <p class="upload-success">
                                <i class="fa-regular fa-circle-check"></i>
                                Bukti pembayaran sudah diunggah. Menunggu verifikasi.
                            </p>

                        <?php elseif ($statusBayar === 'Sudah Dibayar'): ?>

                            <p class="upload-success">
                                <i class="fa-solid fa-circle-check"></i>
                                Pembayaran telah dikonfirmasi.
                            </p>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <p class="no-booking" id="filterEmpty" hidden>
            No bookings found in this category.
        </p>

    <?php endif; ?>

</section>

<script>

// FILTER BOOKING
const filterButtons = document.querySelectorAll('.filter-btn');
const bookingCards = document.querySelectorAll('.booking-card');
const filterEmpty = document.getElementById('filterEmpty');

filterButtons.forEach(button => {

    button.addEventListener('click', function () {

        filterButtons.forEach(item => item.classList.remove('active'));
        this.classList.add('active');

        const filter = this.dataset.filter;
        let jumlahTampil = 0;

        bookingCards.forEach(card => {

            const status = card.dataset.status;

            if (filter === 'all' || filter === status) {
                card.hidden = false;
                jumlahTampil++;
            } else {
                card.hidden = true;
            }

        });

        if (filterEmpty) {
            filterEmpty.hidden = jumlahTampil !== 0;
        }

    });

});

// PILIH FILE BUKTI PEMBAYARAN
document.querySelectorAll('.form-upload input[type="file"]').forEach(input => {

    input.addEventListener('change', function () {

        const id = this.id.replace('bukti', '');

        const namaFile = document.getElementById('nama' + id);
        const tombolKirim = document.getElementById('kirim' + id);

        if (this.files.length > 0) {

            namaFile.textContent = this.files[0].name;
            tombolKirim.hidden = false;

        } else {

            namaFile.textContent = '';
            tombolKirim.hidden = true;

        }

    });

});

</script>
</body>
</html>
