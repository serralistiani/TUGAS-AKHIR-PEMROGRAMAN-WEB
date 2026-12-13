
<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #70434d;
            background: #fbe7eb;
        }

        /* BACKGROUND */

        .about-page {
            min-height: 100vh;
            padding: 18px;
            background:
                radial-gradient(circle at 15% 35%, #fff7f8 0, transparent 30%),
                radial-gradient(circle at 85% 65%, #f7cbd5 0, transparent 35%),
                linear-gradient(135deg, #fff3f5, #f7d5dd, #fff0f2);
        }

        .about-container {
            max-width: 1250px;
            margin: auto;
            background: rgba(255, 245, 247, 0.85);
            border: 1px solid #f4d2da;
            border-radius: 22px;
            box-shadow: 0 8px 25px rgba(158, 91, 108, 0.15);
            overflow: hidden;
            position: relative;
        }

        /* NAVBAR */

        .about-navbar {
            min-height: 95px;
            padding: 15px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 247, 248, 0.8);
        }
        .about-logo {
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 27px;
    line-height: 1.1;
    color: #784451;
    text-decoration: none;

    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.about-logo img {
    width: 55px !important;
    height: 55px !important;
    max-width: 55px !important;
    object-fit: contain;
    display: block;
    flex-shrink: 0;
}

.hero-image {
    position: relative;
}

.hero-decoration {
    position: absolute;
    top: -50px;
    right: -40px;
    z-index: 10;
    width: 175px;
    pointer-events: none;
    transform: rotate(15deg);
}

.hero-decoration img {
    width: 175px !important;
    height: auto !important;
    max-width: none !important;
    object-fit: contain;
    display: block;
    background: transparent !important;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}
        .about-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .about-menu a {
            text-decoration: none;
            color: #70434d;
            font-size: 13px;
            transition: 0.3s;
        }

        .about-menu a:hover,
        .about-menu a.active {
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

        /* HERO SECTION */

        .about-hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 45px;
            padding: 65px 7%;
            position: relative;
        }

        .hero-text span {
            color: #c9788d;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 49px;
            line-height: 1.2;
            margin: 15px 0;
            color: #75434d;
        }

        .hero-text h1 em {
            color: #c9788d;
        }

        .hero-text p {
            font-size: 14px;
            line-height: 2;
            color: #89616b;
            margin-bottom: 25px;
        }

        .hero-button {
            display: inline-block;
            padding: 13px 28px;
            background: #c9788d;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-size: 13px;
            transition: 0.3s;
        }

        .hero-button:hover {
            background: #ad5e75;
            transform: translateY(-3px);
        }

        .hero-image {
            position: relative;
        }

        .hero-image img {
            width: 100%;
            height: 370px;
            object-fit: cover;
            border-radius: 25px;
            border: 8px solid #fff7f8;
            box-shadow: 0 8px 20px rgba(158, 91, 108, 0.15);
        }

        .hero-decoration {
            position: absolute;
            right: -15px;
            top: -30px;
            font-size: 65px;
            color: #d58c9f;
        }
        .hero-decoration img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    display: block;
}

        /* SECTION TITLE */

        .section-title {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-title span {
            color: #c9788d;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: #75434d;
            margin-top: 8px;
        }

        .section-title p {
            font-size: 13px;
            color: #98717a;
            margin-top: 10px;
        }

        /* OUR STORY */

        .our-story {
            padding: 65px 8%;
            background: rgba(248, 222, 229, 0.45);
        }

        .story-content {
            max-width: 850px;
            margin: auto;
            text-align: center;
        }

        .story-content p {
            font-size: 14px;
            line-height: 2;
            color: #89616b;
            margin-bottom: 15px;
        }

        /* VISION MISSION */

        .vision-mission {
            padding: 65px 7%;
        }

        .vm-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .vm-card {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid #efd0d8;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 5px 15px rgba(158, 91, 108, 0.07);
            transition: 0.3s;
        }

        .vm-card:hover {
            transform: translateY(-5px);
        }

   .vm-icon {
    background: transparent;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 15px;
}

.vm-icon img {
    width: 150px;
    height: 150px;
    object-fit: contain;
    display: block;
    mix-blend-mode: multiply;
}

        .vm-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin-bottom: 15px;
            color: #75434d;
        }

        .vm-card p,
        .vm-card li {
            font-size: 13px;
            line-height: 2;
            color: #89616b;
        }

        .vm-card ul {
            padding-left: 20px;
        }

        /* WHY CHOOSE US */

        .why-us {
            padding: 65px 7%;
            background: rgba(248, 222, 229, 0.45);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .feature-card {
            text-align: center;
            padding: 28px 15px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid #efd0d8;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            background: #fff5f7;
        }

       .feature-icon {
    margin-bottom: 15px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.feature-icon img {
    width: 115px;
    height: 115px;
    object-fit: contain;
    display: block;
}

        .feature-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 12px;
            line-height: 1.8;
            color: #98717a;
        }

        /* CONTACT */

        .contact-section {
            padding: 65px 20px;
            text-align: center;
        }

        .contact-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin-bottom: 12px;
        }

        .contact-section p {
            font-size: 13px;
            color: #89616b;
            margin-bottom: 25px;
        }

        /* FOOTER */

        .about-footer {
            background: #f3d6de;
            padding: 25px;
            text-align: center;
            font-size: 12px;
            color: #80515d;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-style: italic;
            margin-bottom: 8px;
        }

/* PROFILE DROPDOWN */
.about-menu .profile-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.about-menu .profile-btn {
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
}

.about-menu .profile-content {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    min-width: 160px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 5px 18px #00000018;
    padding: 8px;
    z-index: 9999;
}

.about-menu .profile-content a {
    display: block;
    padding: 11px 14px;
    color: #70434d;
    text-decoration: none;
    border-radius: 8px;
    white-space: nowrap;
}

.about-menu .profile-content a:hover {
    background: #fbe8ed;
}

.about-menu .profile-dropdown:hover .profile-content,
.about-menu .profile-dropdown:focus-within .profile-content {
    display: block;
}


        /* RESPONSIVE */

        @media (max-width: 850px) {

            .about-hero {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-image img {
                height: 300px;
            }

            .features {
                grid-template-columns: 1fr 1fr;
            }

        }

        @media (max-width: 600px) {

            .about-navbar {
                flex-direction: column;
                gap: 15px;
            }

            .about-menu {
                gap: 12px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .about-menu a {
                font-size: 11px;
            }

            .hero-text h1 {
                font-size: 35px;
            }

            .vm-container {
                grid-template-columns: 1fr;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .section-title h2 {
                font-size: 29px;
            }

        }

    </style>

</head>

<body>

<div class="about-page">

    <div class="about-container">

        <!-- NAVBAR -->

        <nav class="about-navbar">

            <a href="../index.php" class="about-logo">
    <img src="../assets/images/about/nailé-ribbon.png"
         alt="Nailé Bow"
         class="logo-bow">

    <span>
        Nailé<br>
        Beauty Studio
    </span>
</a>

            
<div class="about-menu">

    <a href="dashboard.php">Home</a>
    <a href="services.php">Services</a>
    <a href="gallery.php">Gallery</a>
    <a href="review.php">Reviews</a>
    <a href="booking.php">Booking</a>
    <a href="about.php" class="active">About</a>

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


        <!-- HERO SECTION -->

        <section class="about-hero">

            <div class="hero-text">

                <span>Welcome to Nailé</span>

                <h1>
                    Beauty Begins<br>
                    With <em>Every Detail</em>
                </h1>

                <p>
                    Welcome to Nailé Beauty Studio, tempat di mana
                    keindahan dan kreativitas bertemu. Kami hadir untuk
                    memberikan pengalaman perawatan kuku yang nyaman,
                    menyenangkan, dan membuat setiap pelanggan tampil
                    lebih percaya diri.
                </p>

                <a href="services.php" class="hero-button">
                    Explore Our Services →
                </a>

            </div>

            <div class="hero-image">

              <div class="hero-decoration">
    <img src="../assets/images/about/nailé-ribbon.png" alt="Pink Ribbon">
</div>
                <img src="../assets/images/02-nail-art.jpg"
                     alt="Nail Art Nailé Beauty Studio">

            </div>

        </section>


        <!-- OUR STORY -->

        <section class="our-story">

            <div class="section-title">

                <span>Our Story</span>

                <h2>Get to Know Us</h2>

                <p>A little story behind Nailé Beauty Studio ♡</p>

            </div>

            <div class="story-content">

                <p>
                    Nailé Beauty Studio hadir sebagai tempat bagi setiap
                    orang untuk mengekspresikan keindahan dan kreativitas
                    melalui perawatan kuku. Kami percaya bahwa kecantikan
                    dapat dimulai dari hal-hal kecil, termasuk detail
                    sederhana pada penampilan kuku.
                </p>

                <p>
                    Dengan berbagai pilihan layanan seperti Nail Art,
                    Manicure, Pedicure, dan Eyelash, kami ingin memberikan
                    pengalaman kecantikan yang menyenangkan dengan suasana
                    yang nyaman serta pelayanan yang ramah.
                </p>

                <p>
                    Bagi kami, setiap detail memiliki keindahannya sendiri.
                    Karena itu, Nailé Beauty Studio berkomitmen untuk
                    menghadirkan layanan yang memperhatikan kenyamanan
                    dan kepuasan pelanggan.
                </p>

            </div>

        </section>


        <!-- VISION & MISSION -->

        <section class="vision-mission">

            <div class="section-title">

                <span>Our Purpose</span>

                <h2>Vision & Mission</h2>

                <p>Our commitment to beauty and satisfaction ♡</p>

            </div>

            <div class="vm-container">

                <div class="vm-card">

                    <div class="vm-icon">
                <img src="../assets/images/about/vision-bunga.png" alt="Our Vision">
            </div>

                    <h3>Our Vision</h3>

                    <p>
                        Menjadi studio kecantikan yang dikenal melalui
                        kreativitas, kualitas pelayanan, dan kenyamanan
                        dalam memberikan pengalaman perawatan kecantikan
                        kepada setiap pelanggan.
                    </p>

                </div>

                <div class="vm-card">

                    <div class="vm-icon">
    <img src="../assets/images/about/mission-pita.png" alt="Our Mission">
</div>

                    <h3>Our Mission</h3>

                    <ul>

                        <li>Memberikan pelayanan yang ramah dan profesional.</li>

                        <li>Menghadirkan desain nail art yang kreatif dan menarik.</li>

                        <li>Memperhatikan kebersihan dan kenyamanan pelanggan.</li>

                        <li>Mengutamakan kualitas dalam setiap layanan.</li>

                    </ul>

                </div>

            </div>

        </section>


        <!-- WHY CHOOSE US -->

        <section class="why-us">

            <div class="section-title">

                <span>Why Choose Us</span>

                <h2>Why You'll Love Nailé</h2>

                <p>Little details, beautiful experiences ♡</p>

            </div>

            <div class="features">

                <div class="feature-card">

                    <div class="feature-icon">
    <img src="../assets/images/about/creative-designs.png" alt="Creative Designs">
</div>

                    <h3>Creative Designs</h3>

                    <p>
                        Pilihan desain nail art yang menarik
                        untuk berbagai gaya dan kesempatan.
                    </p>

                </div>

                <div class="feature-card">

                   <div class="feature-icon">
    <img src="../assets/images/about/friendly-service.png" alt="Friendly Service">
</div>

                    <h3>Friendly Service</h3>

                    <p>
                        Pelayanan yang ramah agar pelanggan
                        merasa nyaman selama perawatan.
                    </p>

                </div>

                <div class="feature-card">

                    <div class="feature-icon">
    <img src="../assets/images/about/quality-care.png" alt="Quality Care">
</div>

                    <h3>Quality Care</h3>

                    <p>
                        Mengutamakan kualitas dan perhatian
                        terhadap detail setiap layanan.
                    </p>

                </div>

                <div class="feature-card">

                    <div class="feature-icon">
    <img src="../assets/images/about/comfortable-place.png" alt="Comfortable Place">
</div>

                    <h3>Comfortable Place</h3>

                    <p>
                        Menghadirkan pengalaman perawatan
                        yang menyenangkan dan berkesan.
                    </p>

                </div>

            </div>

        </section>


        <!-- CONTACT -->

        <section class="contact-section">

            <h2>Let's Make You Beautiful!</h2>

            <p>
                Ready to treat yourself? Book your appointment
                and enjoy your beauty moment with Nailé.
            </p>

            <a href="booking.php" class="hero-button">
                Book Your Appointment →
            </a>

        </section>


        <!-- FOOTER -->

        <footer class="about-footer">

            <div class="footer-logo">
                Nailé Beauty Studio ♡
            </div>

            <p>
                Beauty Begins With Every Detail.
            </p>

            <br>

            <p>
                &copy; 2026 Nailé Beauty Studio. All Rights Reserved.
            </p>

        </footer>

    </div>

</div>

</body>
</html>