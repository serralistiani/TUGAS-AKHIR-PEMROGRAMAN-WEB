<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $harga     = (int) ($_POST['harga'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama && $harga > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO layanan (nama, harga, deskripsi) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $harga, $deskripsi]);
            header('Location: layanan.php');
            exit;
        } catch (PDOException $e) {
            $pesan = "Layanan dengan nama tersebut sudah ada.";
        }
    } else {
        $pesan = "Nama dan harga layanan wajib diisi.";
    }
}

$layanan = $pdo->query("SELECT * FROM layanan ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan | Nailé Beauty Studio</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff0f2;
            color: #75434d;
            padding: 30px;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            border: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #c8758c;
            color: white;
        }

        button {
            background: #c8758c;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
        }

        .form-layanan {
            display: none;
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .form-layanan input {
            padding: 10px;
            margin: 5px 5px 5px 0;
            border: 1px solid #e5c1cb;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<h1>Daftar Layanan</h1>

<a href="dashboard.php">← Kembali ke Dashboard</a>

<br><br>

<?php if ($pesan): ?>
    <p style="color: red;"><?= $pesan ?></p>
<?php endif; ?>

<button onclick="document.getElementById('formLayanan').style.display='block'">+ Tambah Layanan</button>

<br><br>

<form method="POST" class="form-layanan" id="formLayanan">
    <input type="text" name="nama" placeholder="Nama layanan" required>
    <input type="number" name="harga" placeholder="Harga (contoh: 150000)" min="1" required>
    <input type="text" name="deskripsi" placeholder="Deskripsi singkat">
    <button type="submit">Simpan</button>
</form>

<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Layanan</th>
        <th>Deskripsi</th>
        <th>Harga</th>
    </tr>

    <?php foreach ($layanan as $i => $row): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['deskripsi'] ?? '') ?></td>
            <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>