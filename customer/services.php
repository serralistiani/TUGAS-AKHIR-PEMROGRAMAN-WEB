
<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION["customer_name"] ?? "Customer";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Services | Nailé Beauty Studio</title>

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
            min-height: 100vh;
        }

        /* BACKGROUND */

        .services-page {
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

        .services-container {
            max-width: 1250px;
            min-height: 680px;
            margin: auto;
            background: rgba(255, 245, 247, 0.82);
            border: 1px solid #f4d2da;
            border-radius: 22px;
            box-shadow: 0 8px 25px rgba(158, 91, 108, 0.15);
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

        .decoration {
    position: absolute;
    font-size: 35px;
    color: #d58c9f;
    opacity: 0.7;
    pointer-events: none;
}

.bow-one {
    top: 115px;
    right: 65px;
    width: 120px;
    font-size: 0;
    z-index: 1;
    transform: rotate(15deg);
}

.bow-one img {
    display: block;
    width: 120px;
    max-width: 120px;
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

        .services-navbar {
            min-height: 95px;
            padding: 15px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 247, 248, 0.8);
            position: relative;
            z-index: 2;
        }

    .services-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 27px;
    line-height: 1.1;
    color: #784451;
    text-decoration: none;
}

.services-logo .logo-bow {
    width: 55px;
    height: 55px;
    object-fit: contain;
    flex-shrink: 0;
}

        .services-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .services-menu a {
            text-decoration: none;
            color: #70434d;
            font-size: 13px;
            transition: 0.3s;
        }

        .services-menu a:hover,
        .services-menu a.active {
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

        /* HEADER */

        .services-heading {
            text-align: center;
            padding: 35px 15px 35px;
            position: relative;
            z-index: 1;
        }

        .services-heading h1 {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 42px;
            color: #75434d;
            margin-bottom: 8px;
        }

        .services-heading p {
            font-size: 13px;
            color: #94616c;
        }

        .welcome {
            margin-top: 12px;
            font-size: 12px;
            color: #c46d83;
        }

        /* DAFTAR LAYANAN */

        .service-content {
            padding: 15px 5% 65px;
            position: relative;
            z-index: 1;
        }

        .section-title {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 27px;
            color: #75434d;
            margin-bottom: 10px;
        }

        .section-description {
            text-align: center;
            font-size: 12px;
            color: #94616c;
            margin-bottom: 32px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .service-card {
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid #f1d4db;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(180, 115, 132, 0.10);
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 9px 20px rgba(180, 115, 132, 0.18);
        }

        .service-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }

        .service-info {
            padding: 19px 16px 20px;
            text-align: center;
        }

        .service-info h3 {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 21px;
            color: #784451;
            margin-bottom: 9px;
        }

        .service-info p {
            font-size: 11px;
            line-height: 1.8;
            color: #94616c;
            min-height: 60px;
        }

        .service-price {
            font-size: 14px;
            font-weight: 600;
            color: #70434d;
            margin: 14px 0;
        }

        .service-button {
            display: block;
            text-decoration: none;
            background: #c9788d;
            color: white;
            padding: 10px;
            border-radius: 30px;
            font-size: 12px;
            transition: 0.3s;
        }

        .service-button:hover {
            background: #ad5e75;
        }

        /* FOOTER */

        .services-footer {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 20px;
            font-size: 11px;
            color: #94616c;
            background: rgba(255, 247, 248, 0.65);
        }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            .service-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .services-navbar {
                flex-direction: column;
                gap: 15px;
            }

            .services-menu {
                gap: 12px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .services-menu a {
                font-size: 11px;
            }

            .services-heading h1 {
                font-size: 30px;
            }

            .service-grid {
                grid-template-columns: 1fr;
            }

            .service-card img {
                height: 220px;
            }
}

/* PROFILE DROPDOWN */
.services-menu .profile-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.services-menu .profile-btn {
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

.services-menu .profile-content {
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

.services-menu .profile-content a {
    display: block;
    padding: 11px 14px;
    color: #70434d;
    text-decoration: none;
    border-radius: 8px;
    white-space: nowrap;
}

.services-menu .profile-content a:hover {
    background: #fbe8ed;
}

.services-menu .profile-dropdown:hover .profile-content,
.services-menu .profile-dropdown:focus-within .profile-content {
    display: block;
}

    </style>
</head>

<body>

<div class="services-page">

   <div class="services-container">

    <div class="wave wave-top"></div>
    <div class="wave wave-bottom"></div>

    <div class="decoration bow-one">
        <img src="../assets/images/about/nailé-ribbon.png"
             alt="Nailé Ribbon">
    </div>

    <div class="decoration sparkle-one">✧</div>
    <div class="decoration sparkle-two">✧</div>
        <!-- NAVBAR -->

        <nav class="services-navbar">

           <a href="dashboard.php" class="services-logo">
    <img src="../assets/images/about/nailé-ribbon.png"
         alt="Nailé Bow"
         class="logo-bow">

    <span>
        Nailé<br>
        Beauty Studio
    </span>
</a>

           
<div class="services-menu">
    <a href="dashboard.php">Home</a>
    <a href="services.php" class="active">Services</a>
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

    <a href="logout.php" class="booking-now">Logout</a>
</div>


        </nav>

        <!-- HEADER -->

        <section class="services-heading">

            <h1>Our Beauty Services</h1>

            <p>
                Discover our beauty treatments and find your perfect style.
            </p>

            <div class="welcome">
                Welcome back, <?php echo htmlspecialchars($nama); ?> ♡
            </div>

        </section>

        <!-- DAFTAR LAYANAN -->

        <section class="service-content">

            <h2 class="section-title">Explore Our Services</h2>

            <p class="section-description">
                A little beauty treatment can make your day more special.
            </p>

            <div class="service-grid">

                <!-- NAIL ART -->

                <div class="service-card">

                    <img src="../assets/images/02-nail-art.jpg" alt="Nail Art">

                    <div class="service-info">

                        <h3>Nail Art</h3>

                        <p>
                            Beautiful nail designs with various colors
                            and styles to make your nails look more attractive.
                        </p>

                        <div class="service-price">Rp150.000</div>

                        <a href="booking.php" class="service-button">
                            Book Now
                        </a>

                    </div>

                </div>

                <!-- MANICURE -->

                <div class="service-card">

                    <img src="../assets/images/03-manicure.jpg" alt="Manicure">

                    <div class="service-info">

                        <h3>Manicure</h3>

                        <p>
                            Nail care treatment to keep your hands clean,
                            healthy, and beautifully maintained.
                        </p>

                        <div class="service-price">Rp100.000</div>

                        <a href="booking.php" class="service-button">
                            Book Now
                        </a>

                    </div>

                </div>

                <!-- PEDICURE -->

                <div class="service-card">

                    <img src="../assets/images/04-pedicure.jpg" alt="Pedicure">

                    <div class="service-info">

                        <h3>Pedicure</h3>

                        <p>
                            Relaxing foot and toenail care to make your feet
                            feel fresh, soft, and comfortable.
                        </p>

                        <div class="service-price">Rp120.000</div>

                        <a href="booking.php" class="service-button">
                            Book Now
                        </a>

                    </div>

                </div>

                <!-- EYELASH -->

                <div class="service-card">

                    <img src="../assets/images/05-eyelash.jpg" alt="Eyelash">

                    <div class="service-info">

                        <h3>Eyelash</h3>

                        <p>
                            Enhance your eyes with beautiful eyelash treatments
                            for a natural or glamorous look.
                        </p>

                        <div class="service-price">Rp200.000</div>

                        <a href="booking.php" class="service-button">
                            Book Now
                        </a>

                    </div>

                </div>

            </div>

        </section>

        <!-- FOOTER -->

        <footer class="services-footer">
            © 2026 Nailé Beauty Studio. All Rights Reserved.
        </footer>

    </div>

</div>

</body>
</html>
