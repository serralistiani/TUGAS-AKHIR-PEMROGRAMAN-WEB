
<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

date_default_timezone_set('Asia/Jakarta');

$galeri = [
    ["file" => "02-nail-art.jpg", "judul" => "Nail Art", "keterangan" => "Desain kuku kreatif dan elegan."],
    ["file" => "03-manicure.jpg", "judul" => "Manicure", "keterangan" => "Perawatan kuku tangan yang rapi."],
    ["file" => "04-pedicure.jpg", "judul" => "Pedicure", "keterangan" => "Perawatan kuku kaki yang nyaman."],
    ["file" => "05-eyelash.jpg", "judul" => "Eyelash", "keterangan" => "Extension bulu mata natural."],
];

$daftarKategori = [
    "nail-art" => "Nail Art",
    "manicure" => "Manicure",
    "pedicure" => "Pedicure",
    "eyelash"  => "Eyelash",
];

$pesan = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['aksi'] ?? '') == 'upload') {
    $judul    = trim($_POST['judul'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $file     = $_FILES['foto'] ?? null;

    $tipeBoleh = ['image/jpeg', 'image/png', 'image/webp'];

    if ($judul == '' || !isset($daftarKategori[$kategori])) {
        $error = "Judul dan kategori wajib diisi.";
    } elseif (!$file || $file['error'] != UPLOAD_ERR_OK) {
        $error = "Pilih foto yang akan di-upload (maksimal 2 MB).";
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $error = "Ukuran foto maksimal 2 MB.";
    } else {
        $info = getimagesize($file['tmp_name']);
        $tipe = $info['mime'] ?? '';

        if (!in_array($tipe, $tipeBoleh)) {
            $error = "Format foto harus JPG, PNG, atau WEBP.";
        } else {
            $data = file_get_contents($file['tmp_name']);

            $stmt = $pdo->prepare("INSERT INTO galeri (judul, kategori, tipe, data) VALUES (?, ?, ?, ?)");
            $stmt->bindValue(1, $judul);
            $stmt->bindValue(2, $kategori);
            $stmt->bindValue(3, $tipe);
            $stmt->bindValue(4, $data, PDO::PARAM_LOB);
            $stmt->execute();

            header('Location: gallery.php?pesan=upload');
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['aksi'] ?? '') == 'hapus') {
    $stmt = $pdo->prepare("DELETE FROM galeri WHERE id = ?");
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);

    header('Location: gallery.php?pesan=hapus');
    exit;
}

if (($_GET['pesan'] ?? '') == 'upload') {
    $pesan = "Foto berhasil di-upload.";
} elseif (($_GET['pesan'] ?? '') == 'hapus') {
    $pesan = "Foto berhasil dihapus.";
}

$fotoUpload = $pdo->query(
    "SELECT id, judul, kategori, created_at FROM galeri ORDER BY id DESC"
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Nailé Beauty Studio</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">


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

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .alert-sukses {
            background: #eaf7ee;
            color: #2f7a4a;
        }

        .alert-error {
            background: #fdecef;
            color: #b0374f;
        }

        .section-gap {
            margin-top: 25px;
        }

        .upload-form {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1.4fr auto;
            gap: 12px;
            align-items: end;
            margin-bottom: 25px;
            padding: 18px;
            background: #fffafb;
            border: 1px dashed #e7c3cd;
            border-radius: 14px;
        }

        .upload-form label {
            display: block;
            font-size: 11px;
            color: #a58a90;
            margin-bottom: 6px;
        }

        .upload-form input,
        .upload-form select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ecd3da;
            border-radius: 10px;
            font: 12px Poppins, sans-serif;
            color: #70404d;
            background: white;
        }

        .btn {
            padding: 11px 18px;
            border: none;
            border-radius: 10px;
            background: #c8758c;
            color: white;
            font: 500 12px Poppins, sans-serif;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn:hover {
            background: #a95770;
        }

        .btn-hapus {
            margin-top: 10px;
            padding: 7px 12px;
            background: #f6e3e8;
            color: #a3455d;
            font-size: 11px;
        }

        .btn-hapus:hover {
            background: #ecc6d0;
        }

        .badge-kategori {
            display: inline-block;
            font-size: 10px;
            padding: 3px 10px;
            border-radius: 20px;
            background: #fdf1f4;
            color: #a3455d;
            margin-bottom: 4px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #a58a90;
            font-size: 13px;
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
            color: white;
            position: fixed;
            padding: 30px 20px;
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

        .gallery-container {
            background: white;
            padding: 25px;
            margin-top: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(112, 64, 77, .06);
        }

        .gallery-container h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 22px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .gallery-card {
            border: 1px solid #f4e4e7;
            border-radius: 15px;
            overflow: hidden;
            background: #fffdfc;
        }

        .gallery-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            display: block;
        }

        .gallery-info {
            padding: 17px;
        }

        .gallery-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            margin-bottom: 7px;
        }

        .gallery-info p {
            font-size: 12px;
            color: #9b8585;
            line-height: 1.7;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .content {
                margin-left: 190px;
                padding: 25px;
            }

            .gallery-grid {

                grid-template-columns: 1fr;
            }

            .gallery-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .gallery-card img {
                height: 130px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 65px;
                padding: 20px 10px;
            }

            .logo {
                font-size: 0;
            }

            .logo span,
            .menu a span {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 13px 5px;
            }

            .content {
                margin-left: 65px;
                padding: 20px 12px;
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

        <section class="content section-gap">

            <div class="content-header">
                <h2>Galeri Karya ♡</h2>
                <span class="jumlah"><?= count($fotoUpload) ?> foto</span>
            </div>

            <?php if ($pesan): ?>
                <div class="alert alert-sukses"><?= $pesan ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="upload-form">
                <input type="hidden" name="aksi" value="upload">

                <div>
                    <label>Judul Foto</label>
                    <input type="text" name="judul" placeholder="Contoh: Pink Floral" maxlength="80" required>
                </div>

                <div>
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <?php foreach ($daftarKategori as $kode => $label): ?>
                            <option value="<?= $kode ?>"><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Foto (JPG/PNG/WEBP, maks 2 MB)</label>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
                </div>

                <button type="submit" class="btn">Upload</button>
            </form>

            <?php if (!$fotoUpload): ?>
                <p class="empty">Belum ada foto yang di-upload.</p>
            <?php else: ?>
                <div class="gallery-grid">
                    <?php foreach ($fotoUpload as $foto): ?>
                        <div class="gallery-card">
                            <img src="../foto.php?id=<?= $foto['id'] ?>" alt="<?= htmlspecialchars($foto['judul']) ?>">
                            <div class="gallery-info">
                                <span class="badge-kategori"><?= $daftarKategori[$foto['kategori']] ?? $foto['kategori'] ?></span>
                                <h3><?= htmlspecialchars($foto['judul']) ?></h3>
                                <p><?= date('d-m-Y', strtotime($foto['created_at'])) ?></p>

                                <form method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?= $foto['id'] ?>">
                                    <button type="submit" class="btn btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </section>

        <footer>
            © 2026 Nailé Beauty Studio. All Rights Reserved.
        </footer>

        <nav class="menu">
            <a href="dashboard.php">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>

            <a href="pesanan.php">
                <i data-lucide="calendar-check"></i>
                <span>Pesanan</span>
            </a>

            <a href="layanan.php">
                <i data-lucide="sparkles"></i>
                <span>Layanan</span>
            </a>

            <a href="gallery.php" class="active">
                <i data-lucide="images"></i>
                <span>Gallery</span>
            </a>

            <a href="pelanggan.php">
                <i data-lucide="users"></i>
                <span>Pelanggan</span>
            </a>

            <a href="laporan.php">
                <i data-lucide="file-text"></i>
                <span>Laporan</span>
            </a>

            <a href="logout.php" class="logout">
                <i data-lucide="log-out"></i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <main class="content">

        <div class="header">
            <h1>Gallery</h1>
            <p>Kelola dan lihat koleksi hasil layanan Nailé Beauty Studio.</p>
        </div>

        <section class="gallery-container">
            <h2>Koleksi Gallery</h2>

            <div class="gallery-grid">

                <div class="gallery-card">
                    <img src="../assets/images/02-nail-art.jpg" alt="Nail Art">
                    <div class="gallery-info">
                        <h3>Nail Art</h3>
                        <p>Koleksi desain nail art cantik dan kreatif untuk memperindah kuku.</p>
                    </div>
                </div>

                <div class="gallery-card">
                    <img src="../assets/images/03-manicure.jpg" alt="Manicure">
                    <div class="gallery-info">
                        <h3>Manicure</h3>
                        <p>Perawatan kuku tangan agar terlihat bersih, sehat, dan terawat.</p>
                    </div>
                </div>

                <div class="gallery-card">
                    <img src="../assets/images/04-pedicure.jpg" alt="Pedicure">
                    <div class="gallery-info">
                        <h3>Pedicure</h3>
                        <p>Perawatan kuku kaki untuk memberikan kenyamanan dan keindahan.</p>
                    </div>
                </div>

                <div class="gallery-card">
                    <img src="../assets/images/05-eyelash.jpg" alt="Eyelash">
                    <div class="gallery-info">
                        <h3>Eyelash</h3>
                        <p>Berbagai hasil pemasangan bulu mata untuk tampilan yang menawan.</p>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <script>
        lucide.createIcons();
    </script>

</body>
</html>