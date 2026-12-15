
<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$id = (int) ($_POST['id'] ?? 0);

// PROSES UPLOAD BUKTI PEMBAYARAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {

    $stmt = $pdo->prepare("
        SELECT id FROM pesanan
        WHERE id = ? AND customer_id = ?
    ");
    $stmt->execute([$id, $_SESSION['customer_id']]);
    $pesanan = $stmt->fetch();

    if (!$pesanan) {
        exit("Pesanan tidak ditemukan.");
    }

    if ($_FILES['bukti']['error'] !== UPLOAD_ERR_OK) {
        exit("Silakan pilih bukti pembayaran yang valid.");
    }

    if ($_FILES['bukti']['size'] > 5 * 1024 * 1024) {
        exit("Ukuran file maksimal 5 MB.");
    }

    $file = $_FILES['bukti']['tmp_name'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file);

    $format = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($format[$mime])) {
        exit("Format harus JPG, PNG, atau WEBP.");
    }

    $folder = __DIR__ . '/../assets/images/';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $namaFile = bin2hex(random_bytes(16)) . '.' . $format[$mime];

    if (!move_uploaded_file($file, $folder . $namaFile)) {
        exit("Gagal menyimpan bukti pembayaran.");
    }

    $path = 'assets/images/' . $namaFile;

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

    header("Location: my_bookings.php?sukses=1");
    exit;
}

// AMBIL RIWAYAT BOOKING
$stmt = $pdo->prepare("
    SELECT l.nama AS layanan, l.harga,
           p.id, p.tanggal, p.jam, p.status,
           p.metode_pembayaran, p.status_pembayaran,
           p.bukti_pembayaran
    FROM pesanan p
    JOIN layanan l ON l.id = p.layanan_id
    WHERE p.customer_id = ?
    ORDER BY p.tanggal DESC, p.jam DESC
");

$stmt->execute([$_SESSION['customer_id']]);
$riwayat = $stmt->fetchAll();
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
   RIWAYAT BOOKING
================================= */

.riwayat-list {
    max-width: 760px;
    margin: 0 auto;
    display: grid;
    gap: 12px;
}

.riwayat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    background: #fffdfd;
    padding: 22px 24px;
    border-radius: 20px;
    border: 1px solid #f3dde3;
    box-shadow: 0 8px 25px rgba(145,85,105,0.09);
}

.riwayat-item h3 {
    font-family: 'Playfair Display', serif;
    font-size: 18px;
    color: #70434d;
    margin-bottom: 4px;
}

.riwayat-item p {
    font-size: 13px;
    color: #94616c;
}

.riwayat-badge {
    padding: 7px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
}

.riwayat-pending {
    background: #fff4d6;
    color: #a07818;
}

.riwayat-dikonfirmasi {
    background: #e3efff;
    color: #3466a8;
}

.riwayat-selesai {
    background: #e5f6ea;
    color: #2f7a4a;
}

.riwayat-dibatalkan {
    background: #fdecef;
    color: #b0374f;
}

.riwayat-kosong {
    text-align: center;
    font-size: 13px;
    color: #94616c;
}

/* TOMBOL UPLOAD */
.btn-upload {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 18px;
    background: #c97891;
    color: white;
    text-decoration: none;
    border-radius: 25px;
    font-size: 13px;
    transition: 0.3s;
}

.btn-upload:hover {
    background: #ad5e75;
}

.form-upload {
    margin-top: 12px;
}

.btn-kirim {
    margin-top: 8px;
    padding: 10px 18px;
    border: none;
    border-radius: 25px;
    background: #80515f;
    color: white;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    cursor: pointer;
}

.btn-kirim:hover {
    background: #70434d;
}

.nama-file {
    display: block;
    margin-top: 7px;
    font-size: 11px;
    color: #94616c;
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

        <?php if (!$riwayat): ?>

            <p class="riwayat-kosong">
                You have no bookings yet.
            </p>

        <?php else: ?>

            <div class="riwayat-list">

                <?php foreach ($riwayat as $row): ?>

                    <div class="riwayat-item">

                        <div>
                            <h3><?= htmlspecialchars($row['layanan']) ?></h3>

                            <p>
                                <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                · <?= substr($row['jam'], 0, 5) ?>
                                · Rp<?= number_format($row['harga'], 0, ',', '.') ?>
                            </p>

                            <p>
                                Metode:
                                <?= htmlspecialchars($row['metode_pembayaran'] ?? '-') ?>
                            </p>

                            <p>
                                Pembayaran:
                                <strong>
                                    <?= htmlspecialchars($row['status_pembayaran'] ?? 'Belum Dibayar') ?>
                                </strong>
                            </p>

                            <?php if (empty($row['bukti_pembayaran']) || $row['status_pembayaran'] === 'Ditolak'): ?>

    <form action="my_bookings.php" method="POST"
          enctype="multipart/form-data" class="form-upload">

        <input type="hidden" name="id"
               value="<?= (int)$row['id'] ?>">

        <input type="file" name="bukti"
               id="bukti<?= (int)$row['id'] ?>"
               accept="image/jpeg,image/png,image/webp"
               hidden required>

        <button type="button" class="btn-upload"
                onclick="document.getElementById('bukti<?= (int)$row['id'] ?>').click()">
            <i class="fa-solid fa-camera"></i>
            Pilih Bukti Pembayaran
        </button>

        <span class="nama-file"
              id="nama<?= (int)$row['id'] ?>"></span>

        <button type="submit" class="btn-kirim"
                id="kirim<?= (int)$row['id'] ?>" hidden>
            Kirim Bukti
        </button>

    </form>

                            <?php else: ?>

                                <p>Bukti pembayaran sudah diunggah.</p>

                            <?php endif; ?>
                        </div>

                        <span class="riwayat-badge riwayat-<?= strtolower($row['status']) ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>
<script>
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
