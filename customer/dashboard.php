
<?php
session_start();

// Memastikan customer sudah login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['customer_name'] ?? "Customer";
// Menghubungkan database Supabase
require_once __DIR__ . '/../config/database.php';

// Mengambil 3 review terbaru yang sudah disetujui
$reviews = [];

try {
    $queryReviews = "
        SELECT
            r.rating,
            r.komentar,
            r.created_at,
            r.foto,
            c.nama AS nama_customer
        FROM reviews r
        JOIN customers c ON c.id = r.customer_id
        WHERE r.status = 'Disetujui'
        ORDER BY r.created_at DESC
        LIMIT 3
    ";

    $stmtReviews = $pdo->query($queryReviews);
    $reviews = $stmtReviews->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $reviews = [];
}

require __DIR__ . '/../config/database.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
     href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/home.css?v=6">

    <style>

/* CUSTOMER REVIEWS */
.customer-reviews {
    padding: 75px 7%;
    text-align: center;
}

.review-subtitle {
    color: #98717d;
    margin-top: 10px;
    margin-bottom: 35px;
}


.review-card {
    background: rgba(255, 245, 248, 0.95);
    border: 1px solid #f1d5de;
    border-radius: 20px;
    padding: 25px;
    text-align: left;
    box-shadow: 0 7px 22px rgba(158, 91, 108, 0.10);
    transition: 0.3s;
    flex: 0 1 350px;
    max-width: 100%;
    box-sizing: border-box;
}

.review-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(158, 91, 108, 0.16);
}

.review-stars {
    color: #e5ad55;
    font-size: 20px;
    letter-spacing: 3px;
    margin-bottom: 15px;
}

.review-customer {
    color: #8e5267;
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    margin-bottom: 8px;
}

.review-service {
    color: #a7838e;
    font-size: 12px;
    margin-bottom: 12px;
}

.review-comment {
    color: #765c65;
    font-size: 14px;
    line-height: 1.8;
    min-height: 75px;
    overflow-wrap: anywhere;
}

.review-date {
    color: #ad8c96;
    font-size: 11px;
    margin-top: 15px;
}

.review-photo {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 13px;
    margin-top: 15px;
}

.review-empty {
    color: #98717d;
    padding: 30px;
    background: #fff5f8;
    border-radius: 15px;
}

.review-button {
    display: inline-block;
    margin-top: 35px;
    padding: 13px 30px;
    border-radius: 30px;
    background: #c77d96;
    color: white;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.review-button:hover {
    background: #a85e79;
}

@media (max-width: 768px) {
    .review-grid {
        flex-direction: column;
        align-items: center;
    }

    .review-card {
        width: 100%;
        max-width: 400px;
    }

    .customer-reviews {
        padding: 50px 6%;
    }
}

/* ==============================
   PROFILE & LOGOUT NAVBAR
============================== */


/* PROFILE ICON */
.profile-dropdown {
    position: relative;
    display: flex;
    align-items: center;
    margin: 0 5px;
    flex-shrink: 0;
}

.profile-btn {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fbe8ed;
    color: #b87586;
    font-size: 19px;
    text-decoration: none;
    transition: 0.3s ease;
}

.profile-btn:hover {
    background: #f3d4dd;
}

/* PROFILE DROPDOWN */
.profile-content {
    display: none;
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    min-width: 165px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 5px 18px #00000018;
    padding: 8px;
    z-index: 1000;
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

.profile-dropdown:hover .profile-content,
.profile-dropdown:focus-within .profile-content {
    display: block;
}

/* LOGOUT BUTTON */

.booking-menu > a.logout-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 24px;
    min-width: unset;
    border-radius: 50px;
    background: #c9788d;
    color: #fff;
    font-size: 15px;
    text-decoration: none;
    white-space: nowrap;
    border: none;
    transition: 0.3s;
}

.booking-menu > a.logout-btn:hover {
    background: #b9657b;
    color: #fff;
    border: none;
    padding: 10px 24px;
}
/* CUSTOMER REVIEWS */
.customer-reviews {
    padding: 75px 7%;
    text-align: center;
}

.review-subtitle {
    color: #98717d;
    margin-top: 10px;
    margin-bottom: 35px;
}

.review-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-top: 35px;
}

.review-card {
    background: rgba(255, 245, 248, 0.95);
    border: 1px solid #f1d5de;
    border-radius: 20px;
    padding: 25px;
    text-align: left;
    box-shadow: 0 7px 22px rgba(158, 91, 108, 0.10);
    transition: 0.3s;
}

.review-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(158, 91, 108, 0.16);
}

.review-stars {
    color: #e5ad55;
    font-size: 20px;
    letter-spacing: 3px;
    margin-bottom: 15px;
}

.review-customer {
    color: #8e5267;
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    margin-bottom: 8px;
}

.review-service {
    color: #a7838e;
    font-size: 12px;
    margin-bottom: 12px;
}

.review-comment {
    color: #765c65;
    font-size: 14px;
    line-height: 1.8;
    min-height: 75px;
    overflow-wrap: anywhere;
}

.review-date {
    color: #ad8c96;
    font-size: 11px;
    margin-top: 15px;
}

.review-photo {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 13px;
    margin-top: 15px;
}

.review-empty {
    color: #98717d;
    padding: 30px;
    background: #fff5f8;
    border-radius: 15px;
}

.review-button {
    display: inline-block;
    margin-top: 35px;
    padding: 13px 30px;
    border-radius: 30px;
    background: #c77d96;
    color: white;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.review-button:hover {
    background: #a85e79;
}

@media (max-width: 768px) {
    .review-grid {
        grid-template-columns: 1fr;
    }

    .customer-reviews {
        padding: 50px 6%;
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
    </a>

    <div class="booking-menu">
        <a href="dashboard.php" class="active">Home</a>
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

       <a href="logout.php" class="logout-btn">
    Logout
</a>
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

<!-- CUSTOMER REVIEWS -->
<section class="customer-reviews" id="reviews">

    <div class="naile-section-heading">

        <h2>Words of Love ♡</h2>

        <p class="review-subtitle">
            See what our lovely customers say about their
            experience at Nailé Beauty Studio.
        </p>

    </div>

    <?php if (!empty($reviews)): ?>

        <div class="review-grid">

            <?php foreach ($reviews as $review): ?>

                <div class="review-card">

                    <div class="review-stars">
                        <?php
                        echo str_repeat('★', (int)$review['rating']);
                        echo str_repeat('☆', 5 - (int)$review['rating']);
                        ?>
                    </div>

                    <h3 class="review-customer">
                        <?php
                        echo htmlspecialchars($review['nama_customer']);
                        ?>
                    </h3>

                    <p class="review-comment">
                        "<?php
                        echo htmlspecialchars($review['komentar']);
                        ?>"
                    </p>

                    <?php if (!empty($review['foto'])): ?>

                        <img
                            src="../<?php echo htmlspecialchars($review['foto']); ?>"
                            alt="Customer Review"
                            class="review-photo"
                        >

                    <?php endif; ?>

                    <p class="review-date">
                        <?php
                        echo date(
                            'd M Y',
                            strtotime($review['created_at'])
                        );
                        ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="review-empty">
            <p>♡ No customer reviews yet. Be the first to share your experience!</p>
        </div>

    <?php endif; ?>

    <a href="review.php" class="review-button">
        See All Customer Reviews ♡
    </a>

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
