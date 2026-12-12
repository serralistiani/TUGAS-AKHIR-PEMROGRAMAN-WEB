
<?php
session_start();

// Memastikan customer sudah login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['customer_name'] ?? "Customer";

require __DIR__ . '/../config/database.php';

$stmt = $pdo->prepare("
    SELECT l.nama AS layanan, l.harga, p.tanggal, p.jam, p.status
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

    <title>Dashboard | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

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

        @media (max-width: 600px) {
            .riwayat-item {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="home-page">

    <div class="booking-container">

        <!-- DEKORASI -->
        <div class="wave wave-top"></div>
        <div class="wave wave-mid"></div>
        <div class="wave wave-bottom"></div>
    

        <div class="decoration sparkle-one">✧</div>
        <div class="decoration sparkle-two">♡</div>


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
</a>    <div class="booking-menu">
                <a href="dashboard.php" class="active">Home</a>
                <a href="services.php">Services</a>
                <a href="gallery.php">Gallery</a>
                <a href="booking.php">Booking</a>
                <a href="about.php">About</a>
               <a href="logout.php" class="logout-btn">Logout</a>
            </div>

        </nav>
        


        <main>

            <!-- HERO SECTION -->
            <section class="naile-hero">

                <div class="naile-hero-photo"></div>

                <div class="naile-hero-content">

                    <h1>
                        Let Your Beauty Shine Brighter
                        <span class="hero-sparkle">✧</span>
                    </h1>

                    <p>
                        Welcome back, <?php echo htmlspecialchars($nama); ?>!
                        Discover your beauty with our professional
                        nail art, manicure, pedicure, and eyelash services.
                    </p>

                    <div class="naile-hero-buttons">
                        <a href="booking.php" class="naile-button-primary">
                            Book Your Appointment
                        </a>
                    </div>

                </div>

                <svg class="hero-outline-heart" viewBox="0 0 50 50">
                    <path d="M25 43 C20 37 5 27 5 16 C5 5 19 3 25 15 C31 3 45 5 45 16 C45 27 30 37 25 43 Z"/>
                </svg>

            </section>


            <!-- KEUNGGULAN -->
            <section class="home-features">

                <div class="feature-item">
                    <svg class="feature-icon" viewBox="0 0 30 30">
                        <path d="M15 3 L18 11 L27 12 L20 18 L22 27 L15 22 L8 27 L10 18 L3 12 L12 11 Z"/>
                    </svg>
                    <span>Premium Quality</span>
                </div>

                <div class="feature-item">
                    <svg class="feature-icon" viewBox="0 0 30 30">
                        <circle cx="15" cy="10" r="6"/>
                        <path d="M4 27 C4 18 26 18 26 27"/>
                    </svg>
                    <span>Professional Staff</span>
                </div>

                <div class="feature-item">
                    <svg class="feature-icon" viewBox="0 0 30 30">
                        <path d="M15 3 L26 9 V17 C26 23 20 27 15 29 C10 27 4 23 4 17 V9 Z"/>
                    </svg>
                    <span>Relaxing Studio</span>
                </div>

                <div class="feature-item">
                    <svg class="feature-icon" viewBox="0 0 30 30">
                        <path d="M15 3 L25 7 V15 C25 22 20 26 15 28 C10 26 5 22 5 15 V7 Z"/>
                        <path d="M10 15 L14 19 L21 11"/>
                    </svg>
                    <span>Safe & Hygienic</span>
                </div>

            </section>


            <!-- SERVICES -->
            <section class="naile-services" id="services">

                <div class="naile-section-heading">
                    <h2>Our Beauty Services</h2>
                    <p>
                        Discover our beauty treatments designed just for you.
                    </p>
                </div>

                <div class="naile-service-grid">

                    <div class="naile-service-card">
                        <img src="../assets/images/02-nail-art.jpg" alt="Nail Art">

                        <div class="naile-service-info">
                            <div>
                                <h3>Nail Art</h3>
                                <p>Beautiful nail designs for every style.</p>
                            </div>

                            <a href="services.php" class="naile-service-arrow">→</a>
                        </div>
                    </div>


                    <div class="naile-service-card">
                        <img src="../assets/images/03-manicure.jpg" alt="Manicure">

                        <div class="naile-service-info">
                            <div>
                                <h3>Manicure</h3>
                                <p>Keep your hands beautiful and healthy.</p>
                            </div>

                            <a href="services.php" class="naile-service-arrow">→</a>
                        </div>
                    </div>


                    <div class="naile-service-card">
                        <img src="../assets/images/04-pedicure.jpg" alt="Pedicure">

                        <div class="naile-service-info">
                            <div>
                                <h3>Pedicure</h3>
                                <p>Give your feet the care they deserve.</p>
                            </div>

                            <a href="services.php" class="naile-service-arrow">→</a>
                        </div>
                    </div>


                    <div class="naile-service-card">
                        <img src="../assets/images/05-eyelash.jpg" alt="Eyelash">

                        <div class="naile-service-info">
                            <div>
                                <h3>Eyelash</h3>
                                <p>Enhance your eyes with beautiful lashes.</p>
                            </div>

                            <a href="services.php" class="naile-service-arrow">→</a>
                        </div>
                    </div>

                </div>

            </section>


            <!-- GALLERY -->
            <section class="naile-services" id="gallery">

                <div class="naile-section-heading">
                    <h2>Our Gallery</h2>
                    <p>
                        Explore our beauty work and get inspired.
                    </p>
                </div>

                <div class="naile-service-grid">

                    <div class="naile-service-card">
                        <img src="../assets/images/02-nail-art.jpg" alt="Nail Art Gallery">

                        <div class="naile-service-info">
                            <div>
                                <h3>Nail Art</h3>
                                <p>Creative nail designs.</p>
                            </div>
                            <a href="gallery.php" class="naile-service-arrow">→</a>
                        </div>
                    </div>


                    <div class="naile-service-card">
                        <img src="../assets/images/03-manicure.jpg" alt="Manicure Gallery">

                        <div class="naile-service-info">
                            <div>
                                <h3>Manicure</h3>
                                <p>Elegant hand treatments.</p>
                            </div>
                            <a href="gallery.php" class="naile-service-arrow">→</a>
                        </div>
                    </div>


                    <div class="naile-service-card">
                        <img src="../assets/images/04-pedicure.jpg" alt="Pedicure Gallery">

                        <div class="naile-service-info">
                            <div>
                                <h3>Pedicure</h3>
                                <p>Beautiful foot treatments.</p>
                            </div>
                            <a href="gallery.php" class="naile-service-arrow">→</a>
                        </div>
                    </div>


                    <div class="naile-service-card">
                        <img src="../assets/images/05-eyelash.jpg" alt="Eyelash Gallery">

                        <div class="naile-service-info">
                            <div>
                                <h3>Eyelash</h3>
                                <p>Beautiful eyelash styles.</p>
                            </div>
                            <a href="gallery.php" class="naile-service-arrow">→</a>
                        </div>
                    </div>

                </div>

            </section>


            <!-- BOOKING -->
            <section class="naile-services" id="booking">

                <div class="naile-section-heading">
                    <h2>Book Your Appointment</h2>

                    <p>
                        Ready to enjoy your favorite beauty treatment?
                        Schedule your appointment with us.
                    </p>

                    <a href="booking.php" class="naile-button-primary">
                        Book Now
                    </a>
                </div>

            </section>


            <section class="naile-services" id="my-bookings">

                <div class="naile-section-heading">
                    <h2>My Bookings</h2>
                    <p>Your appointment history and status.</p>
                </div>

                <?php if (!$riwayat): ?>
                    <p class="riwayat-kosong">You have no bookings yet.</p>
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
                                </div>
                                <span class="riwayat-badge riwayat-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </section>


            <!-- ABOUT -->
            <section class="naile-services" id="about">

                <div class="naile-section-heading">
                    <h2>About Nailé Beauty Studio</h2>

                    <p class="about-text">
                        Nailé Beauty Studio is a beauty studio that
                        provides professional nail and eyelash
                        treatments to help you look beautiful
                        and feel confident.
                    </p>

                    <br>

                    <a href="about.php" class="naile-button-primary">
                        Learn More
                    </a>
                </div>

            </section>

        </main>


        <!-- FOOTER -->
        <footer class="footer">
            <p>
                © <?php echo date("Y"); ?> Nailé Beauty Studio.
                All Rights Reserved.
            </p>

            <p>Your Beauty, Our Passion ♡</p>
        </footer>

    </div>

</div>

</body>
</html>
