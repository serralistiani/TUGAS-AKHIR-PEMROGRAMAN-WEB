
<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

$totalPendapatan = $pdo->query("
    SELECT COALESCE(SUM(l.harga), 0)
    FROM pesanan p
    JOIN layanan l ON l.id = p.layanan_id
    WHERE p.status = 'Selesai'
")->fetchColumn();

$ringkasan = $pdo->query("
    SELECT l.nama,
           COUNT(p.id) AS jumlah_pesanan,
           COALESCE(SUM(
               CASE WHEN p.status = 'Selesai' THEN l.harga ELSE 0 END
           ), 0) AS pendapatan
    FROM layanan l
    LEFT JOIN pesanan p
        ON p.layanan_id = l.id AND p.status <> 'Dibatalkan'
    GROUP BY l.id, l.nama
    ORDER BY l.id
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan | Nailé Beauty Studio</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #fff9f6;
    color: #493b3b;
}

.sidebar {
    width: 245px;
    height: 100vh;
    background: #70404d;
    position: fixed;
    padding: 30px 20px;
    color: white;
}

.logo {
    font-family: 'Playfair Display', serif;
    font-size: 27px;
    text-align: center;
    margin-bottom: 40px;
}

.logo span {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    letter-spacing: 3px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px 15px;
    margin-bottom: 8px;
    color: #f8e6e9;
    text-decoration: none;
    border-radius: 10px;
    font-size: 13px;
}

.menu a:hover,
.menu a.active {
    background: #c8758c;
    color: white;
}

.logout {
    margin-top: 30px;
}

.content {
    margin-left: 245px;
    padding: 35px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    margin-bottom: 8px;
}

.header p {
    color: #9b8585;
    font-size: 13px;
}

.print-btn {
    background: #70404d;
    color: white;
    border: none;
    padding: 11px 17px;
    border-radius: 9px;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}

.print-btn:hover {
    background: #c8758c;
}

.income-card {
    background: linear-gradient(120deg, #70404d, #b87586);
    color: white;
    padding: 27px;
    border-radius: 18px;
    margin-top: 30px;
    box-shadow: 0 6px 20px rgba(112,64,77,.12);
}

.income-card p {
    font-size: 13px;
    opacity: .85;
}

.income-card h2 {
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    margin-top: 8px;
}

.table-card {
    background: white;
    padding: 25px;
    margin-top: 25px;
    border-radius: 18px;
    box-shadow: 0 5px 20px rgba(112,64,77,.06);
    overflow-x: auto;
}

.table-card h2 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

th {
    background: #70404d;
    color: white;
    padding: 15px;
    text-align: left;
    font-size: 12px;
    font-weight: 500;
}

td {
    padding: 15px;
    border-bottom: 1px solid #f3e8e9;
    font-size: 12px;
}

tr:hover td {
    background: #fff9fa;
}

.price {
    color: #a6536c;
    font-weight: 600;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #9b8585;
}

@media(max-width: 850px) {
    .sidebar { width: 190px; }
    .content { margin-left: 190px; padding: 25px; }
}

@media(max-width: 600px) {
    .sidebar { width: 65px; padding: 20px 10px; }
    .logo { font-size: 0; }
    .logo span, .menu a span { display: none; }
    .menu a { justify-content: center; padding: 13px 5px; }
    .content { margin-left: 65px; padding: 20px 12px; }
}

@media print {
    .sidebar, .print-btn {
        display: none !important;
    }

    .content {
        margin: 0;
        padding: 10px;
    }

    body {
        background: white;
    }

    .income-card {
        background: white;
        color: #493b3b;
        border: 1px solid #ddd;
        box-shadow: none;
    }

    .table-card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">
        Nailé.
        <span>BEAUTY STUDIO</span>
    </div>

    <nav class="menu">
        <a href="dashboard.php"><i data-lucide="layout-dashboard"></i><span>Dashboard</span></a>
        <a href="pesanan.php"><i data-lucide="calendar-check"></i><span>Pesanan</span></a>
        <a href="layanan.php"><i data-lucide="sparkles"></i><span>Layanan</span></a>
        <a href="gallery.php"><i data-lucide="images"></i><span>Gallery</span></a>
        <a href="pelanggan.php"><i data-lucide="users"></i><span>Pelanggan</span></a>
        <a href="laporan.php" class="active"><i data-lucide="file-text"></i><span>Laporan</span></a>
        <a href="logout.php" class="logout"><i data-lucide="log-out"></i><span>Logout</span></a>
    </nav>
</aside>

<main class="content">

    <div class="header">
        <div>
            <h1>Laporan Penjualan</h1>
            <p>Ringkasan pendapatan dan penjualan Nailé Beauty Studio.</p>
        </div>

        <button class="print-btn" onclick="window.print()">
            <i data-lucide="printer"></i>
            Cetak Laporan
        </button>
    </div>

    <section class="income-card">
        <p><i data-lucide="wallet" style="width:16px;vertical-align:middle;"></i> Total Pendapatan</p>
        <h2>Rp<?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
    </section>

    <section class="table-card">
        <h2>Ringkasan Layanan</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Jumlah Pesanan</th>
                    <th>Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$ringkasan): ?>
                    <tr>
                        <td colspan="4" class="empty">
                            Belum ada data laporan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($ringkasan as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= $row['jumlah_pesanan'] ?></td>
                        <td class="price">
                            Rp<?= number_format($row['pendapatan'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

</main>

<script>
lucide.createIcons();
</script>

</body>
</html>
