```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About | Nailé Beauty Studio</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff0f2, #fbdfe5);
            color: #75434d;
        }

        /* NAVBAR */

        .services-navbar {
            width: 100%;
            min-height: 90px;
            padding: 0 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #F9E3E8;
            box-shadow: 0 2px 15px rgba(100, 60, 60, 0.08);
        }

        .services-logo {
            color: #70404D;
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: 700;
            text-decoration: none;
        }

        .services-logo span {
            color: #C8758C;
        }

        .services-logo small {
            display: block;
            margin-top: 7px;
            color: #80666B;
            font-family: Arial, sans-serif;
            font-size: 9px;
            letter-spacing: 3px;
            text-align: center;
        }

        .services-navbar nav {
            display: flex;
            align-items: center;
            gap: 36px;
        }

        .services-navbar nav a {
            color: #70404D;
            font-size: 16px;
            text-decoration: none;
            padding: 9px 0;
            transition: 0.3s;
        }

        .services-navbar nav a.active,
        .services-navbar nav a:hover {
            color: #C65F7D;
            border-bottom: 2px solid #C8758C;
        }

        .navbar-book-btn {
            padding: 11px 23px;
            background: #C8758C;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-size: 14px;
        }

        /* ABOUT */

        .about-main {
            padding: 50px 6%;
        }

        .about-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .about-heading h1 {
            font-family: Georgia, serif;
            font-size: 40px;
            font-style: italic;
            font-weight: normal;
            margin-bottom: 10px;
        }

        .about-heading p {
            font-family: Georgia, serif;
            font-style: italic;
            color: #965b67;
        }

        .about-container {
            max-width: 1100px;
            margin: auto;
            display: flex;
            align-items: center;
            gap: 45px;
            background: #fce9ed;
            padding: 35px;
            border-radius: 20px;
            border: 1px solid #f2d1d9;
            box-shadow: 0 5px 18px rgba(155, 91, 105, 0.10);
        }

        .about-image {
            flex: 1;
        }

        .about-image img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 15px;
        }

        .about-content {
            flex: 1;
        }

        .about-content h2 {
            font-family: Georgia, serif;
            font-size: 29px;
            font-style: italic;
            font-weight: normal;
            color: #75434d;
        }

        .about-content p {
            font-size: 14px;
            line-height: 1.9;
            color: #895d65;
            text-align: justify;
        }

        /* VISION MISSION */

        .about-values {
            max-width: 1100px;
            margin: 40px auto 0;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .value-card {
            background: #fce9ed;
            padding: 28px;
            text-align: center;
            border-radius: 18px;
            border: 1px solid #f2d1d9;
            box-shadow: 0 5px 14px rgba(155, 91, 105, 0.08);
        }

        .value-card h2 {
            font-family: Georgia, serif;
            font-style: italic;
            color: #75434d;
        }

        .value-card p {
            font-size: 14px;
            line-height: 1.8;
            color: #895d65;
        }

        /* FOOTER */

        .about-footer {
            text-align: center;
            padding: 25px;
            background: #F9E3E8;
            color: #80666B;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .services-navbar {
                padding: 15px 5%;
                flex-wrap: wrap;
                gap: 15px;
            }

            .services-navbar nav {
                gap: 18px;
                flex-wrap: wrap;
            }

            .about-container {
                flex-direction: column;
            }

            .about-image,
            .about-content {
                width: 100%;
            }
        }

        @media (max-width: 600px) {
            .services-navbar nav {
                order: 3;
                width: 100%;
                justify-content: center;
            }

            .about-heading h1 {
                font-size: 30px;
            }

            .about-container {
                padding: 20px;
            }

            .about-values {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <header class="services-navbar">

        <a href="../index.php" class="services-logo">
            Nailé<span>.</span>
            <small>BEAUTY STUDIO</small>
        </a>

        <nav>
            <a href="../index.php">Home</a>
            <a href="services.php">Services</a>
            <a href="gallery.php">Gallery</a>
            <a href="booking.php">Booking</a>
            <a href="about.php" class="active">About</a>
        </nav>

        <a href="booking.php" class="navbar-book-btn">Book Now</a>

    </header>

    <!-- ABOUT CONTENT -->

    <main class="about-main">

        <div class="about-heading">
            <h1>About Us</h1>
            <p>Discover The Beauty Behind Nailé Beauty Studio ♡</p>
        </div