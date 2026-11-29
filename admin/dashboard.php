<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Nailé Beauty Studio</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff0f2;
            color: #75434d;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background: #70404d;
            color: white;
            position: fixed;
            padding: 25px;
        }

        .sidebar h2 {
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin: 8px 0;
            border-radius: 10px;
        }

        .sidebar a:hover {
            background: #c8758c;
        }

        .main {
            margin-left: 230px;
            padding: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .card h3 {
            margin-top: 0;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Nailé Admin</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="pesanan.php">Pesanan</a>
    <a href="layanan.php">Layanan</a>
    <a href="gallery.php">Gallery</a>
    <a href="pelanggan.php">Pelanggan</a>
    <a href="laporan.php">Laporan</a>
    <a href="login.php">Logout</a>
</div>

<div class="main">
    <h1>Dashboard</h1>
    <p>Selamat datang di Admin Nailé Beauty Studio 💗</p>

    <div class="cards">

        <div class="card">
            <h3>Total Pesanan</h3>
            <h2>124</h2>
            <p>Pesanan pelanggan</p>
        </div>

        <div class="card">
            <h3>Total Pelanggan</h3>
            <h2>842</h2>
            <p>Pelanggan studio</p>
        </div>

        <div class="card">
            <h3>Total Pendapatan</h3>
            <h2>Rp24.500.000</h2>
            <p>Estimasi pendapatan</p>
        </div>

    </div>

    <br>

    <div class="card">
        <h2>Informasi Admin</h2>
        <p>Admin dapat mengelola pesanan, layanan, galeri,
        pelanggan dan laporan pada halaman ini.</p>
    </div>
</div>

</body>
</html>