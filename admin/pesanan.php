<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

$daftarStatus = ['Pending', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && in_array($_POST['status'] ?? '', $daftarStatus)) {
    $stmt = $pdo->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], (int) $_POST['id']]);
    header('Location: pesanan.php');
    exit;
}

$pesanan = $pdo->query(
    "SELECT p.id, p.nama, p.telepon, l.nama AS layanan, p.tanggal, p.jam, p.catatan, p.status
     FROM pesanan p
     JOIN layanan l ON l.id = p.layanan_id
     ORDER BY p.tanggal DESC, p.jam DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan | Nailé Beauty Studio</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff0f2;
            color: #75434d;
            padding: 30px;
        }

        h1 {
            color: #70404d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #c8758c;
            color: white;
        }

        tr:hover {
            background: #fde6ec;
        }

        a {
            text-decoration: none;
            color: #70404d;
        }

        .status-form {
            display: flex;
            gap: 6px;
        }

        .status-form select,
        .status-form button {
            padding: 6px 8px;
            border-radius: 8px;
            border: 1px solid #e5c1cb;
        }

        .status-form button {
            background: #c8758c;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<h1>Data Pesanan</h1>

<a href="dashboard.php">← Kembali ke Dashboard</a>

<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Pelanggan</th>
        <th>Telepon</th>
        <th>Layanan</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Catatan</th>
        <th>Status</th>
    </tr>

    <?php if (!$pesanan): ?>
        <tr>
            <td colspan="8">Belum ada pesanan.</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($pesanan as $i => $row): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['telepon']) ?></td>
            <td><?= htmlspecialchars($row['layanan']) ?></td>
            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
            <td><?= substr($row['jam'], 0, 5) ?></td>
            <td><?= htmlspecialchars($row['catatan'] ?? '') ?></td>
            <td>
                <form method="POST" class="status-form">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <select name="status">
                        <?php foreach ($daftarStatus as $status): ?>
                            <option <?= $status == $row['status'] ? 'selected' : '' ?>><?= $status ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Simpan</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>