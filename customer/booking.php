
<?php
session_start();

// Booking hanya untuk customer yang sudah login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/storage_helper.php';
// AMBIL DESAIN NAIL ART DARI GALLERY
$stmtKatalog = $pdo->prepare(
    "SELECT id, judul
     FROM galeri
     WHERE kategori = ?
     ORDER BY id DESC"
);

$stmtKatalog->execute(['nail-art']);

$katalogNailArt = $stmtKatalog->fetchAll(PDO::FETCH_ASSOC);
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil data dari form
    $nama = trim($_POST["nama"] ?? "");
    $telepon = trim($_POST["telepon"] ?? "");
    $layanan = trim($_POST["layanan"] ?? "");
    $tanggal = trim($_POST["tanggal"] ?? "");
    $jam = trim($_POST["jam"] ?? "");
    $catatan = trim($_POST["catatan"] ?? "");
    $metodePembayaran = trim($_POST["metode_pembayaran"] ?? "");

    // Pilihan desain hanya berlaku untuk layanan Nail Art
    $jenisDesain = ($layanan === "Nail Art")
        ? ($_POST["jenis_desain"] ?? "Katalog")
        : "Katalog";

    $deskripsiCustom = trim($_POST["deskripsi_custom"] ?? "");
    $fotoReferensi = null;

    $jamTersedia = [
        "09:00", "10:00", "11:00",
        "13:00", "14:00", "15:00",
        "16:00", "17:00"
    ];

    // VALIDASI DATA BOOKING
    if (
        !$nama || !$telepon || !$layanan ||
        !$tanggal || !$jam || !$metodePembayaran
    ) {
        $pesan = "Mohon lengkapi semua data booking.";

    } elseif (!in_array($metodePembayaran, [
        "Transfer Bank", "QRIS", "Tunai"
    ])) {
        $pesan = "Metode pembayaran tidak valid.";

    } elseif ($tanggal < date("Y-m-d")) {
        $pesan = "Tanggal booking tidak boleh tanggal yang sudah lewat.";

    } elseif (!in_array($jam, $jamTersedia)) {
        $pesan = "Jam booking tidak valid.";

    } elseif (
        $layanan === "Nail Art" &&
        !in_array($jenisDesain, ["Katalog", "Custom"])
    ) {
        $pesan = "Jenis desain tidak valid.";

    } elseif (
        $layanan !== "Nail Art" &&
        $jenisDesain !== "Katalog"
    ) {
        $pesan = "Pilihan desain tidak valid.";

    } elseif (
        $layanan === "Nail Art" &&
        $jenisDesain === "Custom" &&
        $deskripsiCustom === ""
    ) {
        $pesan = "Silakan isi deskripsi desain custom.";

    } elseif (
        $layanan === "Nail Art" &&
        $jenisDesain === "Custom" &&
        (
            !isset($_FILES["foto_referensi"]) ||
            $_FILES["foto_referensi"]["error"] !== UPLOAD_ERR_OK
        )
    ) {
        $pesan = "Silakan unggah foto referensi desain.";

    } else {

        try {

            // Mencari ID layanan
            $stmt = $pdo->prepare(
                "SELECT id FROM layanan WHERE nama = ?"
            );
            $stmt->execute([$layanan]);
            $layananId = $stmt->fetchColumn();

            if (!$layananId) {

                $pesan = "Layanan tidak ditemukan.";

            } else {

                // Upload foto jika memilih Nail Art Custom
                if (
                    $layanan === "Nail Art" &&
                    $jenisDesain === "Custom"
                ) {
                    $fotoReferensi = uploadCustomDesign(
                        $_FILES["foto_referensi"]
                    );
                }

                // Menyimpan data booking ke database
                $stmt = $pdo->prepare(
                    "INSERT INTO pesanan (
                        customer_id,
                        layanan_id,
                        nama,
                        telepon,
                        tanggal,
                        jam,
                        catatan,
                        metode_pembayaran,
                        jenis_desain,
                        foto_referensi,
                        deskripsi_custom
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $_SESSION["customer_id"],
                    $layananId,
                    $nama,
                    $telepon,
                    $tanggal,
                    $jam,
                    $catatan,
                    $metodePembayaran,
                    $jenisDesain,
                    $fotoReferensi,
                    ($jenisDesain === "Custom")
                        ? $deskripsiCustom
                        : null
                ]);

                $pesan = "Booking berhasil dibuat! Terima kasih, "
                    . htmlspecialchars($nama) . ".";
            }

        } catch (PDOException $e) {

            // Jika jadwal sudah dipesan
            if ($e->getCode() == "23505") {
                $pesan = "Maaf, jam tersebut sudah dibooking. Silakan pilih jam lain.";
            } else {
                $pesan = "Terjadi kesalahan saat menyimpan booking. Silakan coba lagi.";
            }

        } catch (Exception $e) {

           // Menampilkan penyebab upload gagal sementara untuk debugging
            $pesan = "Gagal mengunggah foto: " . $e->getMessage();
        }
    }
}
// DESAIN YANG DIPILIH DARI GALLERY
$judulDesainDipilih = trim($_GET['judul_desain'] ?? '');
$kategoriDesainDipilih = trim($_GET['kategori_desain'] ?? '');
$gambarDesainDipilih = trim($_GET['gambar_desain'] ?? '');

$kategoriValid = ['nail-art', 'manicure', 'pedicure', 'eyelash'];

if (!in_array($kategoriDesainDipilih, $kategoriValid, true)) {
    $judulDesainDipilih = '';
    $kategoriDesainDipilih = '';
    $gambarDesainDipilih = '';
}

$namaCustomer = $_SESSION['customer_name'] ?? "";
$teleponCustomer = $_SESSION['customer_whatsapp'] ?? "";
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
      
/* =====================================
   NAILE BEAUTY STUDIO - BOOKING
===================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    color: #70434d;
    background: #fbe7eb;
    min-height: 100vh;
}

/* BACKGROUND */

.booking-page {
    width: 100%;
    min-height: 100vh;
    padding: 18px;
    background:
        radial-gradient(circle at 15% 35%, #fff7f8, transparent 30%),
        radial-gradient(circle at 85% 65%, #f7cbd5, transparent 35%),
        linear-gradient(135deg, #fff3f5, #f7d5dd, #fff0f2);
    position: relative;
    overflow: hidden;
}

.booking-container {
    max-width: 1250px;
    min-height: 680px;
    margin: auto;
    background: rgba(255, 245, 247, .85);
    border: 1px solid #f4d2da;
    border-radius: 22px;
    box-shadow: 0 8px 25px rgba(158, 91, 108, .15);
    position: relative;
    overflow: hidden;
}

/* DEKORASI */

.wave {
    position: absolute;
    width: 120%;
    height: 150px;
    left: -10%;
    border-radius: 50%;
    background: rgba(244, 190, 204, .25);
    pointer-events: none;
}

.wave-top {
    top: 80px;
    transform: rotate(-4deg);
}

.wave-bottom {
    bottom: -90px;
    background: rgba(238, 174, 190, .3);
    transform: rotate(-5deg);
}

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
}

.bow-one img {
    width: 120px;
    height: auto;
    object-fit: contain;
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

.booking-navbar {
    min-height: 95px;
    padding: 15px 5%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255, 247, 248, .8);
    position: relative;
    z-index: 2;
}

.booking-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 27px;
    color: #784451;
    text-decoration: none;
}

.booking-logo .logo-bow {
    width: 55px;
    height: 55px;
    object-fit: contain;
}

.booking-menu {
    display: flex;
    align-items: center;
    gap: 28px;
}

.booking-menu a {
    color: #70434d;
    font-size: 13px;
    text-decoration: none;
    transition: .3s;
}

.booking-menu a:hover,
.booking-menu a.active {
    color: #c46d83;
    border-bottom: 2px solid #c46d83;
    padding-bottom: 6px;
}

.booking-now {
    background: #c9788d;
    color: white !important;
    padding: 11px 23px;
    border-radius: 30px;
}

/* PROFILE */

.booking-menu .profile-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.booking-menu .profile-btn {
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

.booking-menu .profile-content {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    min-width: 160px;
    padding: 8px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 18px #00000018;
    z-index: 9999;
}

.booking-menu .profile-content a {
    display: block;
    padding: 11px 14px;
    border-radius: 8px;
    white-space: nowrap;
}

.booking-menu .profile-content a:hover {
    background: #fbe8ed;
}

.booking-menu .profile-dropdown:hover .profile-content,
.booking-menu .profile-dropdown:focus-within .profile-content {
    display: block;
}

/* JUDUL */

.booking-heading {
    text-align: center;
    padding: 15px 15px 35px;
    position: relative;
    z-index: 1;
}

.booking-heading h1 {
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 42px;
    color: #75434d;
    margin-bottom: 5px;
}

.booking-heading p {
    font-size: 13px;
    color: #94616c;
}

/* LAYOUT BOOKING */

.booking-content {
    display: grid;
    grid-template-columns: 1fr 1.35fr 1.2fr;
    grid-template-areas:
        "service design calendar"
        "time design calendar";
    align-items: start;
    gap: 25px;
    padding: 0 5% 55px;
    position: relative;
    z-index: 1;
}

.service-section { grid-area: service; }
#designSection { grid-area: design; }
.calendar-section { grid-area: calendar; }
.time-section { grid-area: time; }

.section-title {
    font-size: 15px;
    font-weight: 600;
    color: #70434d;
    margin-bottom: 15px;
}


/* SELECT SERVICE */

.service-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.service-option {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 7px;
    border: 1px solid #f0d5dc;
    border-radius: 17px;
    background: rgba(255, 255, 255, .7);
    color: #70434d;
    font-family: inherit;
    text-align: left;
    cursor: pointer;
    transition: .3s;
}

.service-option:hover {
    background: #fff0f3;
    transform: translateY(-2px);
}

.service-option.selected {
    border: 2px solid #c9788d;
    background: #fbe4e9;
    box-shadow: 0 3px 10px rgba(201, 120, 141, .12);
}

.service-option img {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid white;
}

.service-name {
    flex: 1;
    font-size: 12px;
    font-weight: 500;
}

.service-check {
    display: none;
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #c9788d;
    color: white;
    font-size: 11px;
}

.service-option.selected .service-check {
    display: flex;
}

/* CHOOSE YOUR DESIGN */

#designSection {
    margin-top: 0 !important;
    padding: 25px;
    background: rgba(255, 250, 250, .9);
    border: 1px solid #f0d2da;
    border-radius: 24px;
    box-shadow: 0 8px 22px rgba(184, 117, 134, .10);
    position: relative;
    overflow: hidden;
}

#designSection::before {
    content: "✧";
    position: absolute;
    top: 12px;
    right: 20px;
    color: #d99baa;
    font-size: 35px;
    opacity: .6;
}

#designSection .section-title {
    font-family: 'Playfair Display', serif;
    font-size: 23px;
    font-style: italic;
    color: #784451;
}

#designSection > p {
    margin-bottom: 18px !important;
    color: #94616c;
    font-size: 13px !important;
    line-height: 1.8;
}

.btn-pilih-katalog {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 85%;
    margin: 18px auto;
    padding: 13px 18px;
    border-radius: 30px;
    background: linear-gradient(135deg, #d58b9e, #b96880);
    color: white !important;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
    box-shadow: 0 5px 13px rgba(185, 104, 128, .2);
    transition: .3s;
}

.btn-pilih-katalog:hover {
    background: linear-gradient(135deg, #bd7186, #a95770);
    transform: translateY(-2px);
}

/* PILIHAN KATALOG DAN CUSTOM */

#customChoice {
    margin-top: 20px !important;
    padding-top: 15px;
    border-top: 1px solid #f0dce1;
}

#customChoice label {
    display: flex !important;
    align-items: center;
    gap: 9px;
    margin-bottom: 13px !important;
    color: #70434d;
    font-size: 13px;
    cursor: pointer;
}

#customChoice input[type="radio"] {
    width: 17px;
    height: 17px;
    accent-color: #c9788d;
}

/* DESAIN TERPILIH */

.desain-terpilih {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 15px;
    margin-top: 18px !important;
    border: 1px solid #f0d2da;
    border-radius: 18px;
    background: linear-gradient(135deg, #fff5f7, #fbe8ed);
}

.desain-terpilih p:first-child {
    margin-bottom: 12px;
    color: #784451;
    font-size: 13px;
}

.desain-terpilih img {
    width: 100% !important;
    max-width: 210px;
    height: 190px !important;
    object-fit: cover;
    border: 4px solid white;
    border-radius: 16px !important;
    box-shadow: 0 5px 15px rgba(112, 67, 77, .13);
}

.desain-terpilih p:last-child {
    margin-top: 12px;
    color: #784451;
    font-family: 'Playfair Display', serif;
    font-size: 17px;
    font-style: italic;
}

/* FORM CUSTOM */

#customDesignFields {
    padding: 16px;
    background: #fff7f8;
    border: 1px solid #f0d2da;
    border-radius: 16px;
}

#customDesignFields label {
    display: block !important;
    margin: 12px 0 8px !important;
    font-size: 13px;
    font-weight: 600;
}

#customDesignFields input,
#customDesignFields textarea {
    width: 100%;
    padding: 11px;
    border: 1px solid #e9c6d0;
    border-radius: 10px;
    background: white;
    color: #70434d;
    font-family: inherit;
}

#customDesignFields textarea {
    min-height: 95px;
    resize: vertical;
}

#customDesignFields small {
    display: block;
    margin-top: 8px;
    color: #a47b85;
    font-size: 11px;
}

/* KATALOG */

.katalog-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-top: 12px;
}

.katalog-option {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 9px;
    border: 1px solid #ead2d8;
    border-radius: 12px;
    background: white;
    cursor: pointer;
    transition: .2s;
}

.katalog-option:has(input:checked) {
    border: 2px solid #b87586;
    background: #fff4f6;
}

.katalog-option img {
    width: 100%;
    height: 120px;
    border-radius: 8px;
    object-fit: cover;
}

.katalog-option span {
    color: #493b3b;
    font-size: 12px;
    text-align: center;
}

/* KALENDER */

.calendar-box {
    padding: 18px;
    background: rgba(255, 255, 255, .7);
    border: 1px solid #f1d4db;
    border-radius: 22px;
    box-shadow: 0 4px 12px rgba(180, 115, 132, .06);
}

.calendar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
}

.calendar-header h3 {
    font-size: 15px;
    font-weight: 600;
}

.calendar-header button {
    border: none;
    background: transparent;
    color: #70434d;
    font-size: 24px;
    cursor: pointer;
}

.calendar-days,
.calendar-dates {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 7px 3px;
    text-align: center;
}

.calendar-days span {
    padding-bottom: 8px;
    font-size: 11px;
    font-weight: 600;
}

.calendar-dates button {
    width: 32px;
    height: 32px;
    margin: auto;
    border: none;
    border-radius: 50%;
    background: transparent;
    color: #70434d;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
}

.calendar-dates button:hover:not(:disabled) {
    background: #f4d4dc;
}

.calendar-dates button.selected {
    background: #c9788d;
    color: white;
}

.calendar-dates button:disabled {
    color: #d9c5ca;
    cursor: not-allowed;
}

.calendar-dates button.today {
    border: 1px solid #c9788d;
}

/* PILIH JAM */

.time-options {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.time-option {
    padding: 12px 5px;
    border: 1px solid #efcbd3;
    border-radius: 30px;
    background: rgba(255, 255, 255, .7);
    color: #70434d;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
    transition: .3s;
}

.time-option:hover {
    background: #f8dce3;
}

.time-option.selected {
    background: #c9788d;
    border-color: #c9788d;
    color: white;
}

/* TOMBOL BOOKING */

.confirm-button {
    width: 100%;
    margin-top: 25px;
    padding: 15px;
    border: none;
    border-radius: 35px;
    background: #c9788d;
    color: white;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 5px 12px rgba(190, 110, 132, .2);
    transition: .3s;
}

.confirm-button:hover {
    background: #ad5e75;
    transform: translateY(-2px);
}

.message {
    margin: 15px 5%;
    padding: 13px;
    border-radius: 12px;
    background: #f8dce3;
    color: #75434d;
    font-size: 13px;
    text-align: center;
    position: relative;
    z-index: 2;
}

/* RESPONSIVE */

@media (max-width: 850px) {
    .booking-content {
        grid-template-columns: 1fr 1fr;
        grid-template-areas:
            "service design"
            "time calendar";
    }

    .katalog-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .booking-page {
        padding: 8px;
    }

    .booking-navbar {
        flex-direction: column;
        gap: 15px;
    }

    .booking-menu {
        gap: 12px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .booking-menu a {
        font-size: 11px;
    }

    .booking-heading h1 {
        font-size: 29px;
    }

    .booking-content {
        grid-template-columns: 1fr;
        grid-template-areas:
            "service"
            "design"
            "calendar"
            "time";
        gap: 22px;
    }

    #designSection {
        padding: 20px;
    }

    .btn-pilih-katalog {
        width: 100%;
    }

    .bow-one {
        display: none;
    }

    .katalog-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
    </style>
</head>

<body>

<div class="booking-page">

    <div class="booking-container">

        <div class="wave wave-top"></div>
        <div class="wave wave-bottom"></div>

        <div class="decoration bow-one">
    <img src="../assets/images/about/nailé-ribbon.png"
         alt="Nailé Ribbon">
</div>
        <div class="decoration sparkle-one">✧</div>
        <div class="decoration sparkle-two">✧</div>

        <!-- NAVBAR -->

        <nav class="booking-navbar">

           <a href="../index.php" class="booking-logo">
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
    <a href="booking.php" class="active">Booking</a>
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

    <a href="logout.php" class="booking-now">Logout</a>
</div>

        </nav>

        <!-- JUDUL -->

        <div class="booking-heading">

            <h1>Book Your Appointment</h1>

            <p>Choose your preferred service and time ♡</p>

        </div>

        <?php if ($pesan != ""): ?>
            <div class="message">
                <?php echo $pesan; ?>
            </div>
        <?php endif; ?>

        <!-- FORM -->

        <form method="POST" action="booking.php" id="bookingForm" enctype="multipart/form-data">

            <input type="hidden" name="layanan" id="selectedService">
            <input type="hidden" name="tanggal" id="selectedDate">
            <input type="hidden" name="jam" id="selectedTime">

            <div class="booking-content">

<!-- PILIH LAYANAN -->
<div class="service-section">
    <h3 class="section-title">Select Service</h3>

    <div class="service-options">

        <button type="button" class="service-option" data-service="Nail Art">
            <img src="../assets/images/02-nail-art.jpg" alt="Nail Art">
            <span class="service-name">Nail Art</span>
            <span class="service-check">✓</span>
        </button>

        <button type="button" class="service-option" data-service="Manicure">
            <img src="../assets/images/03-manicure.jpg" alt="Manicure">
            <span class="service-name">Manicure</span>
            <span class="service-check">✓</span>
        </button>

        <button type="button" class="service-option" data-service="Pedicure">
            <img src="../assets/images/04-pedicure.jpg" alt="Pedicure">
            <span class="service-name">Pedicure</span>
            <span class="service-check">✓</span>
        </button>

        <button type="button" class="service-option" data-service="Eyelash">
            <img src="../assets/images/05-eyelash.jpg" alt="Eyelash">
            <span class="service-name">Eyelash</span>
            <span class="service-check">✓</span>
        </button>

    </div>
</div>

<!-- PILIHAN DESAIN -->
<div id="designSection" style="display:none; margin-top:20px;">

    <h3 class="section-title">Choose Your Design</h3>

    <p style="font-size:13px; margin-bottom:12px;">
        Silakan pilih referensi desain sesuai layanan yang kamu inginkan.
    </p>

    <a
        href="gallery.php?mode=pilih&kategori=nail-art"
        id="btnPilihKatalog"
        class="btn-pilih-katalog"
    >
        <i class="fas fa-images"></i>
        Lihat Katalog Gallery
    </a>
    
<?php if ($judulDesainDipilih !== ''): ?>

    <div class="desain-terpilih" style="margin-top:15px;">

        <p><strong>Desain yang kamu pilih:</strong></p>

        <img
            src="<?= htmlspecialchars($gambarDesainDipilih) ?>"
            alt="<?= htmlspecialchars($judulDesainDipilih) ?>"
            style="width:150px; height:150px; object-fit:cover; border-radius:12px;"
        >

        <p>
            <?= htmlspecialchars($judulDesainDipilih) ?>
        </p>

    </div>

<?php endif; ?>

<input type="hidden" name="judul_desain"
       value="<?= htmlspecialchars($judulDesainDipilih, ENT_QUOTES) ?>">

<input type="hidden" name="kategori_desain"
       value="<?= htmlspecialchars($kategoriDesainDipilih, ENT_QUOTES) ?>">

<input type="hidden" name="gambar_desain"
       value="<?= htmlspecialchars($gambarDesainDipilih, ENT_QUOTES) ?>">


    <!-- CUSTOM KHUSUS NAIL ART -->
    <div id="customChoice" style="display:none; margin-top:20px;">

        <label style="display:block; margin-bottom:10px;">
            <input type="radio" name="jenis_desain" value="Katalog" checked>
            Pilih dari Katalog
        </label>

        <label style="display:block; margin-bottom:10px;">
            <input type="radio" name="jenis_desain" value="Custom">
            Custom Design (Request Sendiri)
        </label>

        <div id="customDesignFields" style="display:none; margin-top:15px;">

            <label>Upload Foto Referensi</label>

            <input
                type="file"
                name="foto_referensi"
                id="fotoReferensi"
                accept="image/jpeg,image/png,image/webp"
            >

            <label>Deskripsikan Desain yang Diinginkan</label>

            <textarea
                name="deskripsi_custom"
                id="deskripsiCustom"
            ></textarea>

            <small>JPG, PNG, atau WebP · Maks. 5 MB</small>

        </div>
    </div>

</div>

                <!-- KALENDER -->

                <div class="calendar-section">

                    <h3 class="section-title">Select Date</h3>

                    <div class="calendar-box">

                        <div class="calendar-header">

                            <button type="button" id="prevMonth">‹</button>

                            <h3 id="monthYear"></h3>

                            <button type="button" id="nextMonth">›</button>

                        </div>

                        <div class="calendar-days">
                            <span>Su</span>
                            <span>Mo</span>
                            <span>Tu</span>
                            <span>We</span>
                            <span>Th</span>
                            <span>Fr</span>
                            <span>Sa</span>
                        </div>

                        <div class="calendar-dates" id="calendarDates"></div>

                    </div>

                </div>

                <!-- PILIH JAM -->

                <div class="time-section">

                    <h3 class="section-title">Select Time</h3>

                    <div class="time-options">

                        <button type="button" class="time-option" data-time="09:00">09.00</button>
                        <button type="button" class="time-option" data-time="10:00">10.00</button>
                        <button type="button" class="time-option" data-time="11:00">11.00</button>
                        <button type="button" class="time-option" data-time="13:00">13.00</button>
                        <button type="button" class="time-option" data-time="14:00">14.00</button>
                        <button type="button" class="time-option" data-time="15:00">15.00</button>
                        <button type="button" class="time-option" data-time="16:00">16.00</button>
                        <button type="button" class="time-option" data-time="17:00">17.00</button>

                    </div>

                    <button type="button" class="confirm-button" id="openBooking">
                        Confirm Booking →
                    </button>

                </div>

            </div>

            <!-- DATA PELANGGAN -->

            <div id="customerData" style="display:none; padding: 0 5% 35px; position:relative; z-index:2;">

                <h3 class="section-title">Your Information</h3>

                <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px;">

                    <input type="text" name="nama" placeholder="Full Name" value="<?= htmlspecialchars($namaCustomer) ?>" required
                        style="padding:13px; border:1px solid #efcbd3; border-radius:12px; font-family:inherit;">

                    <input type="tel" name="telepon" placeholder="Phone Number" value="<?= htmlspecialchars($teleponCustomer) ?>" required
                        style="padding:13px; border:1px solid #efcbd3; border-radius:12px; font-family:inherit;">
                    <select name="metode_pembayaran" required
                       style="padding:13px; border:1px solid #efcbd3; border-radius:12px; font-family:inherit; color:#70434d;">

                        <option value="">Select Payment Method</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Tunai">Tunai (Bayar di Studio)</option>

                   </select>

                    <input type="text" name="catatan" placeholder="Additional Notes (Optional)"
                        style="padding:13px; border:1px solid #efcbd3; border-radius:12px; font-family:inherit;">

                </div>

                <button type="submit" class="confirm-button">
                    Submit Booking →
                </button>

            </div>

        </form>

    </div>

</div>

<script>

// PILIH LAYANAN

const serviceButtons = document.querySelectorAll(".service-option");
const selectedService = document.getElementById("selectedService");

function pilihLayanan(namaLayanan) {

    serviceButtons.forEach(button => {
        button.classList.remove("selected");

        if (button.dataset.service === namaLayanan) {
            button.classList.add("selected");
        }
    });

    selectedService.value = namaLayanan;

    updateDesignSection();
}

serviceButtons.forEach(button => {

    button.addEventListener("click", function() {
        pilihLayanan(this.dataset.service);
    });

});

// PILIHAN DESAIN
const designSection = document.getElementById("designSection");
const customChoice = document.getElementById("customChoice");
const customDesignFields = document.getElementById("customDesignFields");

const btnPilihKatalog = document.getElementById("btnPilihKatalog");

const designRadios = document.querySelectorAll(
    'input[name="jenis_desain"]'
);

const fotoReferensi = document.getElementById("fotoReferensi");
const deskripsiCustom = document.getElementById("deskripsiCustom");

function updateDesignSection() {
    const layanan = selectedService.value;

    const kategori = {
        "Nail Art": "nail-art",
        "Manicure": "manicure",
        "Pedicure": "pedicure",
        "Eyelash": "eyelash"
    };

    const adaLayanan = kategori[layanan] !== undefined;
    const isNailArt = layanan === "Nail Art";

    designSection.style.display = adaLayanan ? "block" : "none";

    customChoice.style.display = isNailArt ? "block" : "none";

    btnPilihKatalog.href =
        "gallery.php?mode=pilih&kategori=" + (kategori[layanan] || "nail-art");

    const selectedRadio = document.querySelector(
        'input[name="jenis_desain"]:checked'
    );

    const isCustom = isNailArt &&
        selectedRadio &&
        selectedRadio.value === "Custom";

    customDesignFields.style.display = isCustom ? "block" : "none";

    fotoReferensi.required = isCustom;
    deskripsiCustom.required = isCustom;
}

designRadios.forEach(radio => {
    radio.addEventListener("change", updateDesignSection);
});

updateDesignSection();
// LAYANAN AWAL
pilihLayanan("Nail Art");

// KEMBALI DARI GALLERY

const kategoriTerpilih = <?= json_encode($kategoriDesainDipilih) ?>;

const layananBerdasarkanKategori = {
    "nail-art": "Nail Art",
    "manicure": "Manicure",
    "pedicure": "Pedicure",
    "eyelash": "Eyelash"
};

if (kategoriTerpilih && layananBerdasarkanKategori[kategoriTerpilih]) {
    pilihLayanan(layananBerdasarkanKategori[kategoriTerpilih]);
}

// KALENDER

    const monthYear = document.getElementById("monthYear");
    const calendarDates = document.getElementById("calendarDates");

    const today = new Date();

    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();

    let chosenDate = "";

    function renderCalendar() {

        calendarDates.innerHTML = "";

        const firstDay = new Date(currentYear, currentMonth, 1).getDay();

        const lastDate = new Date(currentYear, currentMonth + 1, 0).getDate();

        const monthNames = [
            "January", "February", "March", "April",
            "May", "June", "July", "August",
            "September", "October", "November", "December"
        ];

        monthYear.textContent = monthNames[currentMonth] + " " + currentYear;

        for (let i = 0; i < firstDay; i++) {

            const empty = document.createElement("span");

            calendarDates.appendChild(empty);

        }

        for (let day = 1; day <= lastDate; day++) {

            const button = document.createElement("button");

            button.type = "button";
            button.textContent = day;

            const dateValue = new Date(currentYear, currentMonth, day);

            const formattedDate =
                currentYear + "-" +
                String(currentMonth + 1).padStart(2, "0") + "-" +
                String(day).padStart(2, "0");

            if (dateValue < new Date(today.getFullYear(), today.getMonth(), today.getDate())) {
                button.disabled = true;
            }

            if (dateValue.toDateString() === today.toDateString()) {
                button.classList.add("today");
            }

            if (chosenDate === formattedDate) {
                button.classList.add("selected");
            }

            button.addEventListener("click", function() {

                chosenDate = formattedDate;

                document.getElementById("selectedDate").value = formattedDate;

                renderCalendar();

            });

            calendarDates.appendChild(button);

        }

    }

    document.getElementById("prevMonth").addEventListener("click", function() {

        const previousMonth = new Date(currentYear, currentMonth - 1, 1);

        if (previousMonth >= new Date(today.getFullYear(), today.getMonth(), 1)) {
            currentMonth = previousMonth.getMonth();
            currentYear = previousMonth.getFullYear();
            renderCalendar();
        }

    });

    document.getElementById("nextMonth").addEventListener("click", function() {

        currentMonth++;

        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }

        renderCalendar();

    });

    renderCalendar();
    // PILIH JAM

    const timeButtons = document.querySelectorAll(".time-option");
    const selectedTime = document.getElementById("selectedTime");

    timeButtons.forEach(button => {

        button.addEventListener("click", function() {

            timeButtons.forEach(item => item.classList.remove("selected"));

            this.classList.add("selected");

            selectedTime.value = this.dataset.time;

        });

    });
    // TAMPILKAN FORM DATA PELANGGAN

    document.getElementById("openBooking").addEventListener("click", function() {

        if (!selectedService.value || !chosenDate || !selectedTime.value) {

            alert("Silakan pilih layanan, tanggal, dan jam booking terlebih dahulu.");

            return;

        }

        document.getElementById("customerData").style.display = "block";

        document.getElementById("customerData").scrollIntoView({
            behavior: "smooth"
        });

    });

</script>

</body>
</html>