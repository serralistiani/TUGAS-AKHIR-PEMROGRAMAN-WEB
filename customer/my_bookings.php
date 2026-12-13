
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
            background: white;
            padding: 16px 20px;
            border-radius: 16px;
            border: 1px solid #f3dde3;
            box-shadow: 0 4px 14px rgba(117, 67, 77, 0.06);
        }

        .riwayat-item h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #75434d;
            margin-bottom: 4px;
        }

        .riwayat-item p {
            font-size: 12px;
            color: #94616c;
        }

        .riwayat-badge {
            padding: 6px 14px;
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

        .btn-upload {
            display: inline-block;
            margin-top: 10px;
            padding: 9px 18px;
            background: #c9788d;
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 13px;
        }
        .form-upload {
    margin-top: 12px;
}

.btn-kirim {
    margin-top: 8px;
    padding: 9px 18px;
    border: none;
    border-radius: 20px;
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

        .btn-upload:hover {
            background: #ad5e75;
        }

        @media (max-width: 600px) {
            .riwayat-item {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        .profile-dropdown {
            position: relative;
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
        /* Background My Bookings */
body {
    background: #fff4f6 !important;
}


#my-bookings {
    width: 100%;
    max-width: none;
    min-height: 100vh;
    box-sizing: border-box;
    padding: 70px 25px 100px;

    background-image:
        linear-gradient(rgba(255,255,255,0.12),
                        rgba(255,255,255,0.12)),
        url('../assets/images/profiles/profile-background.png');

    background-size: 100% 100%;
    background-position: center;
    background-repeat: no-repeat;
}


/* IKON PROFILE */
.booking-menu .profile-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.booking-menu .profile-dropdown .profile-btn {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fbe8ed;
    color: #b87586;
    font-size: 18px;
    text-decoration: none;
    padding: 0;
    border: none;
}

.booking-menu .profile-dropdown .profile-btn:hover {
    background: #f3d4dd;
    color: #b87586;
    border: none;
    padding: 0;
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
