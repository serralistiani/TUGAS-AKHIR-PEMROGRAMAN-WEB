
<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

$cari = trim($_GET['cari'] ?? '');

$stmt = $pdo->prepare("
    SELECT c.id, c.nama, c.email, c.whatsapp, c.created_at,
           COUNT(p.id) AS jumlah_pesanan
    FROM customers c
    LEFT JOIN pesanan p ON p.customer_id = c.id
    WHERE c.nama ILIKE ? OR c.email ILIKE ? OR c.whatsapp ILIKE ?
    GROUP BY c.id, c.nama, c.email, c.whatsapp, c.created_at
    ORDER BY c.id DESC
");
$stmt->execute(['%' . $cari . '%', '%' . $cari . '%', '%' . $cari . '%']);
$pelanggan = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pelanggan | Nailé Beauty Studio</title>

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

.header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    margin-bottom: 8px;
}

.header p {
    color: #9b8585;
    font-size: 13px;
}

.table-card {
    background: white;
    padding: 25px;
    margin-top: 30px;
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
    min-width: 750px;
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

.number {
    color: #c8758c;
    font-weight: 600;
}

.order-count {
    background: #f8e6e9;
    color: #a6536c;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: 600;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
}

.card-header h2 {
    margin-bottom: 0;
}

.search-form {
    display: flex;
    gap: 8px;
}

.search-form input {
    width: 260px;
    padding: 10px 14px;
    border: 1px solid #ecd3da;
    border-radius: 10px;
    font: 12px Poppins, sans-serif;
    color: #70404d;
}

.search-form input:focus {
    outline: none;
    border-color: #c8758c;
}

.search-form button,
.search-form a {
    padding: 10px 16px;
    border: none;
    border-radius: 10px;
    background: #c8758c;
    color: white;
    font: 500 12px Poppins, sans-serif;
    text-decoration: none;
    cursor: pointer;
}

.search-form a {
    background: #f6e3e8;
    color: #a3455d;
}

.search-info {
    font-size: 12px;
    color: #9b8585;
    margin-bottom: 15px;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #9b8585;
}

@media(max-width: 850px) {
    .sidebar { width: 190px; }
    .content { margin-left: 190px; padding: 25px; }
}

@media(max-width: 600px) {
    .search-form,
    .search-form input { width: 100%; }
    .sidebar { width: 65px; padding: 20px 10px; }
    .logo { font-size: 0; }
    .logo span, .menu a span { display: none; }
    .menu a { justify-content: center; padding: 13px 5px; }
    .content { margin-left: 65px; padding: 20px 12px; }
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
        <a href="pelanggan.php" class="active"><i data-lucide="users"></i><span>Pelanggan</span></a>
        <a href="laporan.php"><i data-lucide="file-text"></i><span>Laporan</span></a>
        <a href="logout.php" class="logout"><i data-lucide="log-out"></i><span>Logout</span></a>
    </nav>
</aside>

<main class="content">

    <div class="header">
        <h1>Data Pelanggan</h1>
        <p>Kelola dan lihat informasi pelanggan Nailé Beauty Studio.</p>
    </div>

    <section class="table-card">
        <div class="card-header">
            <h2>Daftar Pelanggan</h2>

            <form method="GET" class="search-form">
                <input type="text" name="cari" placeholder="Cari nama, email, atau WhatsApp..." value="<?= htmlspecialchars($cari) ?>">
                <button type="submit">Cari</button>
                <?php if ($cari != ''): ?>
                    <a href="pelanggan.php">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if ($cari != ''): ?>
            <p class="search-info">Ditemukan <?= count($pelanggan) ?> pelanggan untuk "<?= htmlspecialchars($cari) ?>".</p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>WhatsApp</th>
                    <th>Tanggal Daftar</th>
                    <th>Jumlah Pesanan</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$pelanggan): ?>
                    <tr>
                        <td colspan="6" class="empty">
                            <?= $cari != '' ? 'Pelanggan tidak ditemukan.' : 'Belum ada pelanggan terdaftar.' ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pelanggan as $i => $row): ?>
                    <tr>
                        <td class="number"><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['whatsapp']) ?></td>
                        <td>
                            <?= date('d-m-Y H:i', strtotime($row['created_at'])) ?>
                        </td>
                        <td>
                            <span class="order-count">
                                <?= $row['jumlah_pesanan'] ?> Pesanan
                            </span>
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
