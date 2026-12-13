
<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

// Statistik dashboard
$totalPesanan = $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn();
$totalPelanggan = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$totalPending = $pdo->query("SELECT COUNT(*) FROM pesanan WHERE status = 'Pending'")->fetchColumn();

$totalDibayar = $pdo->query("
    SELECT COUNT(*) FROM pesanan
    WHERE status_pembayaran = 'Sudah Dibayar'
")->fetchColumn();

$totalBelumDibayar = $pdo->query("
    SELECT COUNT(*) FROM pesanan
    WHERE status_pembayaran = 'Belum Dibayar'
")->fetchColumn();

$totalPendapatan = $pdo->query("
    SELECT COALESCE(SUM(l.harga), 0)
    FROM pesanan p
    JOIN layanan l ON l.id = p.layanan_id
    WHERE p.status_pembayaran = 'Sudah Dibayar'
")->fetchColumn();

$pesananTerbaru = $pdo->query("
    SELECT p.nama, l.nama AS layanan, p.tanggal, p.jam,
           p.status, p.status_pembayaran
    FROM pesanan p
    JOIN layanan l ON l.id = p.layanan_id
    ORDER BY p.created_at DESC
    LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Nailé</title>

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

        /* SIDEBAR */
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
            display: block;
            padding: 12px;
            margin-bottom: 7px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
        }

        .sidebar a:hover,
        .sidebar .active {
            background: #c8758c;
        }

        .logout {
    margin-top: 10px;
    background: #815665;
}

        /* MAIN CONTENT */
        .main {
            margin-left: 230px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        .topbar p {
            font-size: 12px;
            color: #a58a90;
            margin-top: 5px;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 12px;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(120deg, #f4d6df, #fcecef);
            padding: 28px;
            border-radius: 18px;
            margin-bottom: 28px;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 12px;
            line-height: 1.8;
        }

       
/* STATISTICS */
.section-title {
    font-size: 21px;
    margin-bottom: 18px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 28px;
    align-items: stretch;
}

.cards .card {
    display: block;
    min-width: 0;
    background: white;
    padding: 24px;
    border-radius: 16px;
    border: 1px solid #f8e8ec;
    box-shadow: 0 4px 15px #70404d0d;
}

.card-icon {
    color: #c8758c;
    margin-bottom: 16px;
}

.card-icon i {
    width: 27px;
    height: 27px;
    stroke-width: 1.6;
}

.card h3 {
    font: 500 13px Poppins, sans-serif;
    color: #a17b84;
}

.card h2 {
    font: 600 25px Poppins, sans-serif;
    margin-top: 10px;
    color: #70404d;
}

.card p {
    font-size: 11px;
    color: #b58d96;
    margin-top: 10px;
    line-height: 1.6;
}

        /* BOTTOM SECTION */
        .bottom {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .info-box h3 {
            font-size: 18px;
            margin-bottom: 15px;
        }

        .info-box p {
            font-size: 12px;
            line-height: 1.8;
            color: #98727b;
        }

        .quick-menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .quick-menu a {
            background: #fff0f3;
            padding: 14px;
            border-radius: 10px;
            text-decoration: none;
            color: #70404d;
            font-size: 11px;
        }

        .quick-menu a:hover {
            background: #f4d6df;
        }

        .recent-box {
            background: white;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #f8e8ec;
            box-shadow: 0 4px 15px #70404d0d;
            margin-bottom: 28px;
        }

        .recent-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .recent-header h3 {
            font-size: 18px;
        }

        .recent-header a {
            font-size: 12px;
            color: #c8758c;
            text-decoration: none;
        }

        .recent-table {
            overflow-x: auto;
        }

        .recent-table table {
            width: 100%;
            min-width: 520px;
            border-collapse: collapse;
            font-size: 12px;
        }

        .recent-table th {
            text-align: left;
            color: #a17b84;
            font-weight: 500;
            padding: 10px 12px;
            border-bottom: 1px solid #f5e8eb;
        }

        .recent-table td {
            padding: 12px;
            border-bottom: 1px solid #f9eef1;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }

        .badge-pending {
            background: #fff4d6;
            color: #a07818;
        }

        .badge-dikonfirmasi {
            background: #e3efff;
            color: #3466a8;
        }

        .badge-selesai {
            background: #e5f6ea;
            color: #2f7a4a;
        }

        .badge-dibatalkan {
            background: #fdecef;
            color: #b0374f;
        }

        .recent-empty {
            text-align: center;
            padding: 20px;
            color: #b58d96;
            font-size: 12px;
        }

        footer {
            text-align: center;
            padding: 25px;
            font-size: 11px;
            color: #b58d96;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .bottom {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar a {
                display: inline-block;
                padding: 9px;
            }

            .main {
                margin: 0;
                padding: 18px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                gap: 12px;
                flex-wrap: wrap;
            }
        }
      .sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
}

.sidebar a i {
    width: 18px;
    height: 18px;
}

.card-icon {
    color: #c8758c;
}

.card-icon i {
    width: 27px;
    height: 27px;
    stroke-width: 1.6;
}
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <h2>Nailé.</h2>
            <p>BEAUTY STUDIO</p>
        </div>

        <p class="menu-title">MENU UTAMA</p>

<a href="dashboard.php" class="active">
<i data-lucide="layout-dashboard"></i> Dashboard
</a>

<a href="pesanan.php">
    <i data-lucide="calendar-check"></i> Pesanan
</a>

<a href="layanan.php">
    <i data-lucide="sparkles"></i> Layanan
</a>

<a href="gallery.php">
    <i data-lucide="images"></i> Gallery
</a>

<a href="pelanggan.php">
    <i data-lucide="users"></i> Pelanggan
</a>

<a href="laporan.php">
    <i data-lucide="chart-no-axes-combined"></i> Laporan
</a>

<p class="menu-title">AKUN</p>
<a href="logout.php" class="logout">⇥ Logout</a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- HEADER -->
        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Ringkasan pengelolaan Nailé Beauty Studio</p>
            </div>

            <div class="profile">👩🏻 Administrator</div>
        </header>

        <!-- WELCOME -->
        <section class="welcome">
            <h2>Selamat Datang, Admin! ♡</h2>
            <p>
                Kelola pesanan, layanan, galeri, pelanggan, dan laporan
                Nailé Beauty Studio dengan mudah.
            </p>
        </section>

        <!-- STATISTICS -->
        <h2 class="section-title">Ringkasan Statistik</h2>

        
<section class="cards">

    <div class="card">
        <div class="card-icon">
            <i data-lucide="calendar-days"></i>
        </div>
        <h3>Total Pesanan</h3>
        <h2><?= number_format($totalPesanan) ?></h2>
        <p><?= number_format($totalPending) ?> pesanan masih pending</p>
    </div>

    <div class="card">
        <div class="card-icon">
            <i data-lucide="users"></i>
        </div>
        <h3>Total Pelanggan</h3>
        <h2><?= number_format($totalPelanggan) ?></h2>
        <p>Jumlah pelanggan studio</p>
    </div>

    <div class="card">
        <div class="card-icon">
            <i data-lucide="wallet"></i>
        </div>
        <h3>Total Pendapatan</h3>
        <h2>Rp<?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
        <p>Dari pembayaran yang sudah dikonfirmasi</p>
    </div>
    
    <div class="card">
    <div class="card-icon">
        <i data-lucide="wallet"></i>
    </div>
    <h3>Sudah Dibayar</h3>
    <h2><?= number_format($totalDibayar) ?></h2>
    <p>Pesanan yang pembayarannya sudah dikonfirmasi</p>
</div>

<div class="card">
    <div class="card-icon">
        <i data-lucide="clock"></i>
    </div>
    <h3>Belum Dibayar</h3>
    <h2><?= number_format($totalBelumDibayar) ?></h2>
    <p>Pesanan yang belum melakukan pembayaran</p>
</div>

</section>


        <section class="recent-box">
            <div class="recent-header">
                <h3>Pesanan Terbaru ♡</h3>
                <a href="pesanan.php">Lihat semua →</a>
            </div>

            <?php if (!$pesananTerbaru): ?>
                <p class="recent-empty">Belum ada pesanan.</p>
            <?php else: ?>
                <div class="recent-table">
                    <table>
 <thead>
    <tr>
        <th>Nama</th>
        <th>Layanan</th>
        <th>Jadwal</th>
        <th>Status</th>
        <th>Pembayaran</th>
    </tr>
</thead>
                        <tbody>
                            <?php foreach ($pesananTerbaru as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['layanan']) ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?>, <?= substr($row['jam'], 0, 5) ?></td>
                                    <td><span class="badge badge-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                                    <td>
    <span class="badge <?= $row['status_pembayaran'] == 'Sudah Dibayar' ? 'badge-selesai' : 'badge-pending' ?>">
        <?= htmlspecialchars($row['status_pembayaran']) ?>
    </span>
</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <!-- BOTTOM SECTION -->
        <section class="bottom">

            <div class="info-box">
                <h3>Informasi Admin ♡</h3>
                <p>
                    Dashboard ini merupakan pusat pengelolaan Nailé Beauty Studio
                    untuk mengatur pesanan, layanan, galeri, pelanggan, dan laporan.
                </p>
            </div>

            <div class="info-box">
                <h3>Akses Cepat</h3>

                <div class="quick-menu">
                    <a href="pesanan.php">▦ Kelola Pesanan</a>
                    <a href="layanan.php">✧ Kelola Layanan</a>
                    <a href="gallery.php">▧ Kelola Gallery</a>
                    <a href="pelanggan.php">♙ Data Pelanggan</a>
                </div>
            </div>

        </section>

        <!-- FOOTER -->
        <footer>
            © 2026 Nailé Beauty Studio. All Rights Reserved.
        </footer>

    </main>

<script>
    lucide.createIcons();
</script>

</body>
</html>
