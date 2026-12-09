<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

$totalPendapatan = $pdo->query(
    "SELECT COALESCE(SUM(l.harga), 0)
     FROM pesanan p JOIN layanan l ON l.id = p.layanan_id
     WHERE p.status = 'Selesai'"
)->fetchColumn();

$ringkasan = $pdo->query(
    "SELECT l.nama,
            COUNT(p.id) AS jumlah_pesanan,
            COALESCE(SUM(CASE WHEN p.status = 'Selesai' THEN l.harga ELSE 0 END), 0) AS pendapatan
     FROM layanan l
     LEFT JOIN pesanan p ON p.layanan_id = l.id AND p.status <> 'Dibatalkan'
     GROUP BY l.id
     ORDER BY l.id"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan | Nailé Beauty Studio</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff0f2;
            color: #75434d;
            padding: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 15px;
            border: 1px solid #eee;
        }

        th {
            background: #c8758c;
            color: white;
        }
    </style>
</head>

<body>

<h1>Laporan Penjualan</h1>

<a href="dashboard.php">← Kembali ke Dashboard</a>

<br><br>

<div class="card">
    <h2>Total Pendapatan</h2>
    <h1>Rp<?= number_format($totalPendapatan, 0, ',', '.') ?></h1>
</div>

<div class="card">
    <h2>Ringkasan Layanan</h2>

    <table>
        <tr>
            <th>Nama Layanan</th>
            <th>Jumlah Pesanan</th>
            <th>Pendapatan (Selesai)</th>
        </tr>

        <?php foreach ($ringkasan as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= $row['jumlah_pesanan'] ?></td>
                <td>Rp<?= number_format($row['pendapatan'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>