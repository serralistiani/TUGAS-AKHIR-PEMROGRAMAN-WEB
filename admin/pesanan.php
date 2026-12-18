
<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/storage_helper.php';

// Daftar status
$daftarStatus = ['Pending', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'];
$daftarPembayaran = ['Belum Dibayar', 'Menunggu Verifikasi', 'Sudah Dibayar', 'Ditolak'];

// HAPUS PESANAN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['aksi'] ?? '') == 'hapus') {
    $stmt = $pdo->prepare("DELETE FROM pesanan WHERE id = ?");
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);

    header('Location: pesanan.php?pesan=hapus');
    exit;
}

// UPDATE STATUS PESANAN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && in_array($_POST['status'] ?? '', $daftarStatus)) {
    $stmt = $pdo->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], (int) $_POST['id']]);

    header('Location: pesanan.php');
    exit;
}

// UPDATE STATUS PEMBAYARAN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status_pembayaran'])) {

    $statusBayar = $_POST['status_pembayaran'];
    $id = (int) $_POST['id'];

    if (in_array($statusBayar, $daftarPembayaran)) {

        // Periksa bukti pembayaran
        $stmt = $pdo->prepare("
            SELECT bukti_pembayaran
            FROM pesanan
            WHERE id = ?
        ");
        $stmt->execute([$id]);
        $bukti = $stmt->fetchColumn();

        if ($statusBayar == 'Sudah Dibayar' && empty($bukti)) {
            header('Location: pesanan.php?pesan=bukti_belum_ada');
            exit;
        }

        $stmt = $pdo->prepare("
            UPDATE pesanan
            SET status_pembayaran = ?,
                tanggal_pembayaran = CASE
                    WHEN ? = 'Sudah Dibayar' THEN NOW()
                    ELSE NULL
                END
            WHERE id = ?
        ");

        $stmt->execute([$statusBayar, $statusBayar, $id]);
    }

    header('Location: pesanan.php');
    exit;
}

// PENCARIAN DAN FILTER
$cari = trim($_GET['cari'] ?? '');
$filterStatus = $_GET['status'] ?? '';

if (!in_array($filterStatus, $daftarStatus)) {
    $filterStatus = '';
}

// AMBIL DATA PESANAN
$stmt = $pdo->prepare("
   
SELECT p.id, p.nama, p.telepon, l.nama AS layanan,
       p.tanggal, p.jam, p.catatan, p.status,
       p.metode_pembayaran, p.status_pembayaran,
       p.bukti_pembayaran,
       p.jenis_desain,
       p.foto_referensi,
       p.deskripsi_custom
FROM pesanan p
JOIN layanan l ON l.id = p.layanan_id
WHERE (p.nama ILIKE ? OR p.telepon ILIKE ?)
  AND (? = '' OR p.status = ?)
ORDER BY p.tanggal DESC, p.jam DESC
");

$stmt->execute([
    '%' . $cari . '%',
    '%' . $cari . '%',
    $filterStatus,
    $filterStatus
]);

$pesanan = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan | Nailé Beauty Studio</title>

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

        /* MAIN */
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

        /* CONTENT */
        .content {
            background: white;
            padding: 25px;
            border-radius: 18px;
            border: 1px solid #f8e8ec;
            box-shadow: 0 4px 15px #70404d0d;
        }

        .content h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .content-header h2 {
            margin-bottom: 0;
        }

        .search-form {
            display: flex;
            gap: 8px;
        }

        .search-form input {
            width: 240px;
            padding: 10px 14px;
            border: 1px solid #ecd3da;
            border-radius: 10px;
            font: 12px Poppins, sans-serif;
            color: #70404d;
        }

        .search-form select {
            padding: 10px 12px;
            border: 1px solid #ecd3da;
            border-radius: 10px;
            font: 12px Poppins, sans-serif;
            color: #70404d;
            background: white;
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
            color: #a58a90;
            margin-bottom: 15px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            background: #70404d;
            color: white;
            padding: 15px 12px;
            text-align: left;
            font-weight: 500;
            white-space: nowrap;
        }

        th:first-child {
            border-radius: 10px 0 0 0;
        }

        th:last-child {
            border-radius: 0 10px 0 0;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f5e8eb;
        }

        tr:hover td {
            background: #fff7f9;
        }

   
/* STATUS PESANAN */
.status-form {
    display: flex;
    align-items: center;
    gap: 7px;
}

.status-form select {
    padding: 8px;
    border: 1px solid #e5c1cb;
    border-radius: 8px;
    font-family: Poppins;
    font-size: 11px;
    cursor: pointer;
}

/* Warna setiap status */
.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-dikonfirmasi {
    background: #e3f0ff;
    color: #34699a;
}

.status-selesai {
    background: #e2f3e8;
    color: #36734b;
}

.status-dibatalkan {
    background: #fde5e9;
    color: #a34e61;
}

.status-form button {
    padding: 8px 12px;
    border: none;
    border-radius: 8px;
    background: #c8758c;
    color: white;
    cursor: pointer;
    font-family: Poppins;
    font-size: 11px;
}

.status-form button:hover {
    background: #a95770;
}

.hapus-form button {
    padding: 8px 12px;
    border: none;
    border-radius: 8px;
    background: #f6e3e8;
    color: #a3455d;
    font: 500 11px Poppins, sans-serif;
    cursor: pointer;
}

.hapus-form button:hover {
    background: #ecc6d0;
}

.alert-sukses {
    background: #eaf7ee;
    color: #2f7a4a;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 13px;
    margin-bottom: 15px;
}

        .empty {
            text-align: center;
            padding: 30px;
            color: #a58a90;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #b58d96;
            font-size: 11px;
        }

        /* RESPONSIVE */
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

            .search-form {
                width: 100%;
                flex-wrap: wrap;
            }

            .search-form input,
            .search-form select {
                width: 100%;
            }
        }
        .bukti-img {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #f2d5de;
    cursor: pointer;
    transition: .2s;
}

.bukti-img:hover {
    transform: scale(1.08);
}

.bukti-link {
    color: #a95770;
    text-decoration: none;
    font-size: 11px;
    font-weight: 500;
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

        <a href="dashboard.php">
            <i data-lucide="layout-dashboard"></i> Dashboard
        </a>

        <a href="pesanan.php" class="active">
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
        <a href="logout.php" class="logout">
            <i data-lucide="log-out"></i> Logout
        </a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">
            <h1>Data Pesanan</h1>
            <p>Kelola dan pantau seluruh booking pelanggan Nailé Beauty Studio.</p>
        </header>

        <section class="content">

            <div class="content-header">
                <h2>Daftar Pesanan ♡</h2>

                <form method="GET" class="search-form">
                    <input type="text" name="cari" placeholder="Cari nama atau nomor telepon..." value="<?= htmlspecialchars($cari) ?>">
                    <select name="status">
                        <option value="">Semua Status</option>
                        <?php foreach ($daftarStatus as $status): ?>
                            <option value="<?= $status ?>" <?= $status == $filterStatus ? 'selected' : '' ?>><?= $status ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Cari</button>
                    <?php if ($cari != '' || $filterStatus != ''): ?>
                        <a href="pesanan.php">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if (($_GET['pesan'] ?? '') == 'hapus'): ?>
                <div class="alert-sukses">Pesanan berhasil dihapus.</div>
            <?php endif; ?>

            <?php if (($_GET['pesan'] ?? '') == 'bukti_belum_ada'): ?>
    <div class="alert-sukses" style="background:#fdecef;color:#a3455d;">
        Bukti pembayaran belum diunggah!
    </div>
<?php endif; ?>

            <?php if ($cari != '' || $filterStatus != ''): ?>
                <p class="search-info">
                    Ditemukan <?= count($pesanan) ?> pesanan
                    <?php if ($cari != ''): ?>untuk "<?= htmlspecialchars($cari) ?>"<?php endif; ?>
                    <?php if ($filterStatus != ''): ?>dengan status <?= $filterStatus ?><?php endif; ?>.
                </p>
            <?php endif; ?>

            <div class="table-wrapper">

                
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Telepon</th>
            <th>Layanan</th>
            <th>Jenis Desain</th>
            <th>Foto Referensi</th>
            <th>Deskripsi Custom</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Catatan</th>
            <th>Status</th>
            <th>Metode Pembayaran</th>
            <th>Status Pembayaran</th>
            <th>Bukti Pembayaran</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!$pesanan): ?>
            <tr>
                <td colspan="15" class="empty">
                    <?= ($cari != '' || $filterStatus != '') ? 'Pesanan tidak ditemukan.' : 'Belum ada pesanan.' ?>
                </td>
            </tr>
        <?php endif; ?>

        <?php foreach ($pesanan as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['telepon']) ?></td>
                <td><?= htmlspecialchars($row['layanan']) ?></td>

<!-- JENIS DESAIN -->
<td>
    <?= htmlspecialchars($row['jenis_desain'] ?? 'Katalog') ?>
</td>

<!-- FOTO REFERENSI CUSTOM -->
<td>
    <?php if (
        !empty($row['foto_referensi']) &&
        ($row['jenis_desain'] ?? '') === 'Custom'
    ): ?>

        <?php
        $fotoCustom = getCustomDesignUrl($row['foto_referensi']);
        ?>

        <?php if ($fotoCustom): ?>
            <a href="<?= htmlspecialchars($fotoCustom) ?>"
               target="_blank"
               class="bukti-link">

                <img
                    src="<?= htmlspecialchars($fotoCustom) ?>"
                    class="bukti-img"
                    alt="Foto Referensi Nail Art">
                <br>Lihat Foto
            </a>
        <?php else: ?>
            <span style="color:#a95770;">Foto tidak dapat dimuat</span>
        <?php endif; ?>

    <?php else: ?>
        <span style="color:#aaa;">-</span>
    <?php endif; ?>
</td>

<!-- DESKRIPSI CUSTOM -->
<td>
    <?php if (
        ($row['jenis_desain'] ?? '') === 'Custom' &&
        !empty($row['deskripsi_custom'])
    ): ?>
        <?= nl2br(htmlspecialchars($row['deskripsi_custom'])) ?>
    <?php else: ?>
        <span style="color:#aaa;">-</span>
    <?php endif; ?>
</td>

                <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                <td><?= substr($row['jam'], 0, 5) ?></td>
                <td><?= htmlspecialchars($row['catatan'] ?? '') ?></td>

                <!-- STATUS PESANAN -->
                <td>
                    <form method="POST" class="status-form">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                        <select name="status" class="status-select">
                            <?php foreach ($daftarStatus as $status): ?>
                                <option value="<?= $status ?>"
                                    <?= $status == $row['status'] ? 'selected' : '' ?>>
                                    <?= $status ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit">Simpan</button>
                    </form>
                </td>

                <!-- METODE PEMBAYARAN -->
                <td>
                    <?= htmlspecialchars($row['metode_pembayaran'] ?? '-') ?>
                </td>

                <!-- STATUS PEMBAYARAN -->
                <td>
                    <form method="POST" class="status-form">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                        <select name="status_pembayaran">
                            <?php foreach ($daftarPembayaran as $statusBayar): ?>
                                <option value="<?= $statusBayar ?>"
                                    <?= $statusBayar == ($row['status_pembayaran'] ?? 'Belum Dibayar') ? 'selected' : '' ?>>
                                    <?= $statusBayar ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit">Simpan</button>
                    </form>
                </td>

<!-- BUKTI PEMBAYARAN -->
<td>
    <?php if (!empty($row['bukti_pembayaran'])): ?>

        <?php
        $urlBukti = getCustomDesignUrl($row['bukti_pembayaran']);
        ?>

        <?php if ($urlBukti): ?>

            <a href="<?= htmlspecialchars($urlBukti, ENT_QUOTES, 'UTF-8') ?>"
               target="_blank"
               class="bukti-link">

                <img
                    src="<?= htmlspecialchars($urlBukti, ENT_QUOTES, 'UTF-8') ?>"
                    class="bukti-img"
                    alt="Bukti Pembayaran">

                <br>Lihat Bukti
            </a>

        <?php else: ?>

            <span style="color:#aaa;">Bukti gagal dimuat</span>

        <?php endif; ?>

    <?php else: ?>

        <span style="color:#aaa;">Belum ada</span>

    <?php endif; ?>
</td>

                <!-- AKSI -->
                <td>
                    <form method="POST" class="hapus-form"
                        onsubmit="return confirm('Hapus pesanan <?= htmlspecialchars(addslashes($row['nama'])) ?>?')">

                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

            </div>
        </section>

        <footer>
            © 2026 Nailé Beauty Studio. All Rights Reserved.
        </footer>

    </main>

    <script>
        lucide.createIcons();
    </script>

<script>
    lucide.createIcons();

    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function () {
            this.className = 'status-select status-' + this.value.toLowerCase();
        });
    });
</script>

</body>
</html>
