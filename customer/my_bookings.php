
<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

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

                                <a class="btn-upload"
                                   href="upload_bukti.php?id=<?= (int)$row['id'] ?>">
                                    Upload Bukti Pembayaran
                                </a>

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

</body>
</html>
