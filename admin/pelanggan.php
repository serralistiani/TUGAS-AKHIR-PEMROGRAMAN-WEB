<?php
session_start();

// halaman ini hanya untuk admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$koneksi = include "../config/database.php";

$hasil = false;

if ($koneksi) {
    $hasil = mysqli_query($koneksi, "SELECT nama, email, whatsapp, created_at FROM customers ORDER BY id DESC");
}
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

<?php if (!$koneksi): ?>
    <p>Database tidak dapat dihubungi. Pastikan MySQL di XAMPP sudah aktif.</p>
<?php endif; ?>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Nomor WhatsApp</th>
        <th>Tanggal Daftar</th>
    </tr>

    <?php
    $no = 1;

    if ($hasil) {
        while ($row = mysqli_fetch_assoc($hasil)) {
    ?>
    <tr>
        <td><?php echo $no; ?></td>
        <td><?php echo htmlspecialchars($row['nama']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['whatsapp']); ?></td>
        <td><?php echo date("d-m-Y H:i", strtotime($row['created_at'])); ?></td>
    </tr>
    <?php
            $no++;
        }
    }

    if ($no == 1) {
    ?>
    <tr>
        <td colspan="5" style="text-align:center;">Belum ada pelanggan terdaftar.</td>
    </tr>
    <?php } ?>
</table>

</body>
</html>