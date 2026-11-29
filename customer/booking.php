
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST["nama"]);
    $telepon = htmlspecialchars($_POST["telepon"]);
    $layanan = htmlspecialchars($_POST["layanan"]);
    $tanggal = htmlspecialchars($_POST["tanggal"]);
    $jam = htmlspecialchars($_POST["jam"]);
    $catatan = htmlspecialchars($_POST["catatan"]);

    $pesan = "Terima kasih, " . $nama . 
             "! Form booking kamu berhasil dikirim.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking | Nailé Beauty Studio</title>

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

        /* BOOKING */

        .booking-main {
            padding: 45px 20px 60px;
        }

        .booking-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .booking-heading h1 {
            font-family: Georgia, serif;
            font-size: 38px;
            font-style: italic;
            font-weight: normal;
            margin-bottom: 10px;
        }

        .booking-heading p {
            font-family: Georgia, serif;
            font-style: italic;
            color: #965b67;
        }

        .booking-container {
            max-width: 650px;
            margin: auto;
            padding: 35px;
            background: #fce9ed;
            border: 1px solid #f2d1d9;
            border-radius: 20px;
            box-shadow: 0 5px 18px rgba(155, 91, 105, 0.10);
        }

        .booking-container h2 {
            text-align: center;
            font-family: Georgia, serif;
            font-weight: normal;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e5b9c4;
            border-radius: 10px;
            background: #fffafa;
            color: #75434d;
            font-family: Arial, sans-serif;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #C8758C;
        }

        .form-group textarea {
            height: 100px;
            resize: vertical;
        }

        .booking-submit {
            width: 100%;
            padding: 14px;
            background: #C8758C;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .booking-submit:hover {
            background: #a95469;
        }

        .booking-message {
            padding: 14px;
            margin-bottom: 20px;
            background: #f7dce4;
            border-radius: 10px;
            text-align: center;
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
        }

        @media (max-width: 600px) {
            .services-navbar nav {
                order: 3;
                width: 100%;
                justify-content: center;
            }

            .booking-container {
                padding: 22px;
            }

            .booking-heading h1 {
                font-size: 30px;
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
            <a href="booking.php" class="active">Booking</a>
            <a href="about.php">About</a>
        </nav>

        <a href="booking.php" class="navbar-book-btn">Book Now</a>

    </header>

    <!-- BOOKING FORM -->

    <main class="booking-main">

        <div class="booking-heading">
            <h1>Make Your Booking</h1>
            <p>Reserve Your Beauty Treatment With Us ♡</p>
        </div>

        <div class="booking-container">

            <h2>Appointment Form</h2>

            <?php if ($pesan != ""): ?>
                <div class="booking-message">
                    <?php echo $pesan; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="nama"
                           placeholder="Enter your full name"
                           required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="telepon"
                           placeholder="Enter your phone number"
                           required>
                </div>

                <div class="form-group">
                    <label>Select Service</label>
                    <select name="layanan" required>
                        <option value="">Choose your service</option>
                        <option value="Nail Art">Nail Art - Rp150.000</option>
                        <option value="Manicure">Manicure - Rp100.000</option>
                        <option value="Pedicure">Pedicure - Rp120.000</option>
                        <option value="Eyelash">Eyelash - Rp200.000</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Booking Date</label>
                    <input type="date" name="tanggal" required>
                </div>

                <div class="form-group">
                    <label>Booking Time</label>
                    <input type="time" name="jam" required>
                </div>

                <div class="form-group">
                    <label>Additional Notes</label>
                    <textarea name="catatan"
                              placeholder="Write your notes here..."></textarea>
                </div>

                <button type="submit" class="booking-submit">
                    Confirm Booking
                </button>

            </form>

        </div>

    </main>

</body>
</html>
