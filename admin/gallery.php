<?php
require __DIR__ . '/../config/auth.php';

$galeri = [
    ["file" => "02-nail-art.jpg", "judul" => "Nail Art", "keterangan" => "Desain kuku kreatif dan elegan."],
    ["file" => "03-manicure.jpg", "judul" => "Manicure", "keterangan" => "Perawatan kuku tangan yang rapi."],
    ["file" => "04-pedicure.jpg", "judul" => "Pedicure", "keterangan" => "Perawatan kuku kaki yang nyaman."],
    ["file" => "05-eyelash.jpg", "judul" => "Eyelash", "keterangan" => "Extension bulu mata natural."],
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Nailé Beauty Studio</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Poppins, sans-serif;
            background: #fff9f6;
            color: #70404d;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            background: #70404d;
            padding: 25px 18px;
            color: white;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #98717b;
        }

        .brand h2 {
            font: 600 28px 'Playfair Display';
        }

        .brand p {
            font-size: 10px;
            letter-spacing: 3px;
            color: #f4cbd5;
        }

        .menu-title {
            font-size: 10px;
            color: #e9bac7;
            margin: 25px 10px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 7px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
        }

        .sidebar a i {
            width: 18px;
            height: 18px;
        }

        .sidebar a:hover,
        .sidebar .active {
            background: #c8758c;
        }

        .logout {
            margin-top: 10px;
            background: #815665;
        }

        .main {
            margin-left: 230px;
            padding: 30px;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        .topbar {
            margin-bottom: 25px;
        }

        .topbar p {
            font-size: 12px;
            color: #a58a90;
            margin-top: 6px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 18px;
            border: 1px solid #f8e8ec;
            box-shadow: 0 4px 15px #70404d0d;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .content-header h2 {
            font-size: 20px;
        }

        .jumlah {
            font-size: 12px;
            color: #a58a90;
            background: #fdf1f4;
            padding: 6px 14px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .gallery-card {
            background: #fffafb;
            border: 1px solid #f5e8eb;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .gallery-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px #70404d1a;
        }

        .gallery-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }

        .gallery-info {
            padding: 14px 16px 16px;
        }

        .gallery-info h3 {
            font-size: 16px;
            margin-bottom: 4px;
        }

        .gallery-info p {
            font-size: 12px;
            color: #a58a90;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #b58d96;
            font-size: 11px;
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar a {
                display: inline-flex;
                padding: 9px;
            }

            .main {
                margin: 0;
                padding: 18px;
            }

            .content {
                padding: 15px;
            }

            .gallery-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .gallery-card img {
                height: 130px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <h2>Nailé.</h2>
            <p>BEAUTY STUDIO</p>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="dashboard.php">
            <i data-lucide="layout-dashboard"></i> Dashboard
        </a>

        <a href="pesanan.php">
            <i data-lucide="calendar-check"></i> Pesanan
        </a>

        <a href="layanan.php">
            <i data-lucide="sparkles"></i> Layanan
        </a>

        <a href="gallery.php" class="active">
            <i data-lucide="images"></i> Gallery
        </a>

        <a href="pelanggan.php">
            <i data-lucide="users"></i> Pelanggan
        </a>

        <a href="laporan.php">
            <i data-lucide="chart-no-axes-combined"></i> Laporan
        </a>

        <p class="menu-title">AKUN</p>
        <a href="logout.php" class="logout">
            <i data-lucide="log-out"></i> Logout
        </a>

    </aside>

    <main class="main">

        <header class="topbar">
            <h1>Gallery</h1>
            <p>Kumpulan foto layanan Nailé Beauty Studio.</p>
        </header>

        <section class="content">

            <div class="content-header">
                <h2>Foto Layanan ♡</h2>
                <span class="jumlah"><?= count($galeri) ?> foto</span>
            </div>

            <div class="gallery-grid">
                <?php foreach ($galeri as $foto): ?>
                    <div class="gallery-card">
                        <img src="../assets/images/<?= htmlspecialchars($foto['file']) ?>" alt="<?= htmlspecialchars($foto['judul']) ?>">
                        <div class="gallery-info">
                            <h3><?= htmlspecialchars($foto['judul']) ?></h3>
                            <p><?= htmlspecialchars($foto['keterangan']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </section>

        <footer>
            © 2026 Nailé Beauty Studio. All Rights Reserved.
        </footer>

    </main>

    <script>
        lucide.createIcons();
    </script>

</body>
</html>
