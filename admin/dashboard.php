
<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

// Hitung ringkasan data dari database
$totalPesanan   = $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();
$totalPelanggan = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$totalPending   = $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status = 'Pending'")->fetchColumn();

// Pendapatan dihitung dari pesanan yang statusnya "Selesai"
$totalPendapatan = $pdo->query(
    "SELECT COALESCE(SUM(l.harga), 0)
     FROM pesanan p JOIN layanan l ON l.id = p.layanan_id
     WHERE p.status = 'Selesai'"
)->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Nailé Beauty Studio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #fff8f9;
            color: #75434d;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #70404d;
            padding: 28px 20px;
            color: white;
        }

        .brand {
            text-align: center;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .brand h2 {
            font-family: Georgia, serif;
            font-size: 23px;
            letter-spacing: 1px;
        }

        .brand p {
            font-size: 11px;
            color: #f4cbd5;
            margin-top: 7px;
            letter-spacing: 2px;
        }

        .menu-title {
            font-size: 11px;
            color: #e9bac7;
            margin: 28px 12px 12px;
            letter-spacing: 1.5px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #c8758c;
            color: white;
        }

        .sidebar .logout {
            margin-top: 45px;
            background: rgba(255,255,255,0.1);
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 30px 35px;
        }

        /* HEADER */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .topbar h1 {
            font-family: Georgia, serif;
            font-size: 28px;
            color: #70404d;
        }

        .topbar p {
            color: #a77b84;
            font-size: 13px;
            margin-top: 6px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 17px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(112,64,77,0.06);
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            background: #f8dce4;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .admin-profile h4 {
            font-size: 13px;
        }

        .admin-profile span {
            font-size: 11px;
            color: #b17d8b;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(120deg, #f4d6df, #fcecef);
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .welcome h2 {
            font-family: Georgia, serif;
            font-size: 24px;
            margin-bottom: 10px;
            color: #70404d;
        }

        .welcome p {
            font-size: 13px;
            color: #855b65;
            line-height: 1.7;
        }

        .welcome-icon {
            font-size: 55px;
        }

        /* SECTION */
        .section-title {
            font-family: Georgia, serif;
            font-size: 21px;
            margin-bottom: 18px;
            color: #70404d;
        }

        /* STATISTICS */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(112,64,77,0.06);
            border: 1px solid #f8e8ec;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(112,64,77,0.12);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-icon {
            width: 45px;
            height: 45px;
            background: #fbe9ee;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
        }

        .card h3 {
            font-size: 13px;
            color: #a17b84;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .card h2 {
            font-size: 25px;
            color: #70404d;
        }

        .card p {
            font-size: 11px;
            color: #b58d96;
            margin-top: 8px;
        }

        /* BOTTOM CONTENT */
        .bottom-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-box {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border: 1px solid #f8e8ec;
            box-shadow: 0 4px 15px rgba(112,64,77,0.05);
        }

        .info-box h3 {
            font-family: Georgia, serif;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .info-box p {
            font-size: 13px;
            line-height: 1.8;
            color: #98727b;
        }

        /* QUICK MENU */
        .quick-menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .quick-menu a {
            text-decoration: none;
            color: #75434d;
            background: #fff2f5;
            padding: 15px;
            border-radius: 12px;
            font-size: 13px;
            transition: 0.3s;
        }

        .quick-menu a:hover {
            background: #f4d6df;
        }

        .quick-menu span {
            display: block;
            font-size: 23px;
            margin-bottom: 8px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 30px 10px 10px;
            font-size: 12px;
            color: #b58d96;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .bottom-content {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .menu-title {
                margin-top: 18px;
            }

            .sidebar a {
                display: inline-flex;
                padding: 10px;
                margin: 3px;
                font-size: 12px;
            }

            .sidebar .logout {
                margin-top: 5px;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 20px;
            }

            .welcome-icon {
                font-size: 35px;
            }

            .topbar h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="brand">
        <h2>NAILÉ</h2>
        <p>BEAUTY STUDIO</p>
    </div>

    <p class="menu-title">MENU UTAMA</p>

    <a href="dashboard.php" class="active">
        <span>🏠</span> Dashboard
    </a>

    <a href="pesanan.php">
        <span>📅</span> Pesanan
    </a>

    <a href="layanan.php">
        <span>💅</span> Layanan
    </a>

    <a href="gallery.php">
        <span>🖼️</span> Gallery
    </a>

    <a href="pelanggan.php">
        <span>👩</span> Pelanggan
    </a>

    <a href="laporan.php">
        <span>📊</span> Laporan
    </a>

    <p class="menu-title">AKUN</p>

    <a href="logout.php" class="logout">
        <span>🚪</span> Logout
    </a>

</div>


<!-- MAIN -->
<div class="main">

    <!-- HEADER -->
    <div class="topbar">

        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan pengelolaan Nailé Beauty Studio</p>
        </div>

        <div class="admin-profile">
            <div class="profile-icon">👩🏻</div>
            <div>
                <h4>Administrator</h4>
                <span>Admin Nailé</span>
            </div>
        </div>

    </div>


    <!-- WELCOME -->
    <div class="welcome">

        <div>
            <h2>Selamat Datang, Admin! 💗</h2>

            <p>
                Selamat datang di halaman pengelolaan Nailé Beauty Studio.
                Kelola pesanan, layanan, galeri, pelanggan, dan laporan
                dengan mudah melalui dashboard ini.
            </p>
        </div>

        <div class="welcome-icon">🌸</div>

    </div>


    <!-- STATISTICS -->
    <h2 class="section-title">Ringkasan Statistik</h2>

    <div class="cards">

        <div class="card">

            <div class="card-top">
                <div class="card-icon">📅</div>
            </div>

            <h3>Total Pesanan</h3>
            <h2><?= $totalPesanan ?></h2>
            <p><?= $totalPending ?> pesanan masih pending</p>

        </div>


        <div class="card">

            <div class="card-top">
                <div class="card-icon">👩‍🦰</div>
            </div>

            <h3>Total Pelanggan</h3>
            <h2><?= $totalPelanggan ?></h2>
            <p>Jumlah pelanggan studio</p>

        </div>


        <div class="card">

            <div class="card-top">
                <div class="card-icon">💰</div>
            </div>

            <h3>Total Pendapatan</h3>
            <h2>Rp<?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
            <p>Dari pesanan berstatus Selesai</p>

        </div>

    </div>


    <!-- BOTTOM CONTENT -->
    <div class="bottom-content">

        <div class="info-box">

            <h3>Informasi Admin 🌷</h3>

            <p>
                Dashboard ini digunakan sebagai pusat pengelolaan
                Nailé Beauty Studio. Admin dapat mengatur data pesanan,
                menambahkan layanan, mengelola galeri, melihat pelanggan,
                serta memantau laporan studio.
            </p>

        </div>


        <div class="info-box">

            <h3>Akses Cepat</h3>

            <div class="quick-menu">

                <a href="pesanan.php">
                    <span>📅</span>
                    Kelola Pesanan
                </a>

                <a href="layanan.php">
                    <span>💅</span>
                    Kelola Layanan
                </a>

                <a href="gallery.php">
                    <span>🖼️</span>
                    Kelola Gallery
                </a>

                <a href="pelanggan.php">
                    <span>👩</span>
                    Data Pelanggan
                </a>

            </div>

        </div>

    </div>


    <!-- FOOTER -->
    <footer>
        © 2026 Nailé Beauty Studio. All Rights Reserved.
    </footer>

</div>

</body>
</html>
