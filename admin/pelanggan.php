<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

// Ambil data pelanggan terdaftar beserta jumlah pesanannya
$pelanggan = $pdo->query(
    "SELECT c.nama, c.email, c.whatsapp, c.created_at, COUNT(p.id) AS jumlah_pesanan
     FROM customers c
     LEFT JOIN pesanan p ON p.customer_id = c.id
     GROUP BY c.id
     ORDER BY c.id DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan | Nailé Beauty Studio</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff0f2;
            padding: 30px;
            color: #75434d;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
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

<h1>Data Pelanggan</h1>

<a href="dashboard.php">← Kembali ke Dashboard</a>

<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Nomor WhatsApp</th>
        <th>Tanggal Daftar</th>
        <th>Jumlah Pesanan</th>
    </tr>

    <?php if (!$pelanggan): ?>
        <tr>
            <td colspan="6" style="text-align:center;">Belum ada pelanggan terdaftar.</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($pelanggan as $i => $row): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['whatsapp']) ?></td>
            <td><?= date("d-m-Y H:i", strtotime($row['created_at'])) ?></td>
            <td><?= $row['jumlah_pesanan'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>