
<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$stmt = $pdo->prepare("
    SELECT id, nama, email, whatsapp
    FROM customers
    WHERE id = ?
");
$stmt->execute([$_SESSION['customer_id']]);
$customer = $stmt->fetch();

if (!$customer) {
    exit("Data customer tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/home.css?v=6">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .profile-card {
            max-width: 550px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border: 1px solid #f3dde3;
            border-radius: 20px;
            box-shadow: 0 5px 18px rgba(117, 67, 77, 0.07);
        }

        .profile-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fbe8ed;
            color: #b87586;
            border-radius: 50%;
            font-size: 30px;
        }

        .profile-info {
            padding: 15px 0;
            border-bottom: 1px solid #f3dde3;
        }

        .profile-info label {
            display: block;
            font-size: 12px;
            color: #94616c;
        }

        .profile-info p {
            margin-top: 5px;
            color: #75434d;
            font-weight: 500;
        }

.profile-dropdown {
    position: relative;
}

.profile-btn {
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

    </style>
</head>

<body>

<nav class="booking-navbar">
    <a href="dashboard.php" class="booking-logo">
        <img src="../assets/images/about/nailé-ribbon.png"
             alt="Nailé Bow" class="logo-bow">
        <span>Nailé<br>Beauty Studio</span>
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

<section class="naile-services">
    <div class="naile-section-heading">
        <h2>My Profile</h2>
        <p>Your personal account information.</p>
    </div>

    <div class="profile-card">
        <div class="profile-icon">
            <i class="fa-regular fa-user"></i>
        </div>

        <div class="profile-info">
            <label>Customer ID</label>
            <p><?= htmlspecialchars($customer['id']) ?></p>
        </div>

        <div class="profile-info">
            <label>Full Name</label>
            <p><?= htmlspecialchars($customer['nama']) ?></p>
        </div>

        <div class="profile-info">
            <label>Email Address</label>
            <p><?= htmlspecialchars($customer['email']) ?></p>
        </div>

        <div class="profile-info">
            <label>WhatsApp Number</label>
            <p><?= htmlspecialchars($customer['whatsapp']) ?></p>
        </div>
    </div>
</section>

</body>
</html>
