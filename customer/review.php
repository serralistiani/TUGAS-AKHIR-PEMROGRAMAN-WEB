
<?php
session_start();

// Memastikan customer sudah login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$customerId = $_SESSION['customer_id'];

// Mengambil pesanan yang sudah selesai
// dan belum pernah diberikan review
$stmt = $pdo->prepare("
    SELECT p.id, p.tanggal, p.jam, l.nama AS layanan
    FROM pesanan p
    JOIN layanan l ON l.id = p.layanan_id
    WHERE p.customer_id = ?
      AND p.status = 'Selesai'
      AND NOT EXISTS (
          SELECT 1
          FROM reviews r
          WHERE r.pesanan_id = p.id
      )
    ORDER BY p.tanggal DESC, p.jam DESC
");
$stmt->execute([$customerId]);
$pesananSelesai = $stmt->fetchAll();

// Mengambil review milik customer sendiri
$stmt = $pdo->prepare("
    SELECT r.*, l.nama AS layanan
    FROM reviews r
    JOIN pesanan p ON p.id = r.pesanan_id
    JOIN layanan l ON l.id = p.layanan_id
    WHERE r.customer_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$customerId]);
$reviewSaya = $stmt->fetchAll();

// Mengambil review pelanggan lain yang sudah disetujui
$stmt = $pdo->prepare("
    SELECT r.rating, r.komentar, r.created_at,
           c.nama, l.nama AS layanan
    FROM reviews r
    JOIN customers c ON c.id = r.customer_id
    JOIN pesanan p ON p.id = r.pesanan_id
    JOIN layanan l ON l.id = p.layanan_id
    WHERE r.status = 'Disetujui'
    ORDER BY r.created_at DESC
");
$stmt->execute();
$semuaReview = $stmt->fetchAll();


// Proses mengirim review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_review'])) {

    $pesananId = (int) $_POST['pesanan_id'];
    $rating = (int) $_POST['rating'];
    $komentar = trim($_POST['komentar']);

    if ($rating < 1 || $rating > 5 || $komentar === '') {
        header("Location: review.php?pesan=gagal");
        exit;
    }

    // Memastikan pesanan milik customer dan sudah selesai
    $stmt = $pdo->prepare("
        SELECT id FROM pesanan
        WHERE id = ? AND customer_id = ? AND status = 'Selesai'
    ");
    $stmt->execute([$pesananId, $customerId]);

    if (!$stmt->fetch()) {
        header("Location: review.php?pesan=tidak_valid");
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO reviews
                (customer_id, pesanan_id, rating, komentar)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $customerId,
            $pesananId,
            $rating,
            $komentar
        ]);

        header("Location: review.php?pesan=berhasil");
        exit;

    } catch (PDOException $e) {
        header("Location: review.php?pesan=gagal");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews | Nailé Beauty Studio</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        .review-container {
            max-width: 1100px;
            margin: auto;
            padding: 60px 25px;
        }

        .review-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .review-heading h1 {
            color: #b87586;
            font-size: 35px;
            margin-bottom: 10px;
        }

        .review-heading p {
            color: #927b7e;
        }

        .review-section {
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px #b8758615;
        }

        .review-section h2 {
            color: #b87586;
            font-size: 22px;
            margin-bottom: 22px;
        }

        .review-card {
            background: #fff8f8;
            border: 1px solid #f3dce2;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .review-card h3 {
            color: #70434d;
            margin-bottom: 7px;
        }

        .review-stars {
            color: #e5ad4e;
            margin-bottom: 10px;
        }

        .review-card p {
            line-height: 1.7;
            color: #76676a;
        }

        .review-form label {
            display: block;
            margin: 15px 0 8px;
            font-weight: 600;
            color: #70434d;
        }

        .review-form select,
        .review-form textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #edcbd4;
            border-radius: 10px;
            font-family: inherit;
            outline: none;
            background: #fffafa;
        }

        .review-form textarea {
            min-height: 120px;
            resize: vertical;
        }

        .btn-review {
            margin-top: 20px;
            padding: 13px 25px;
            background: #b87586;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-review:hover {
            background: #70434d;
        }

        .review-status {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fbe8ed;
            color: #b87586;
            font-size: 12px;
        }

        .empty-review {
            color: #927b7e;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="review-container">

    <div class="review-heading">
        <h1>Reviews & Ratings</h1>
        <p>Share your beautiful experience with Nailé Beauty Studio.</p>
    </div>

    <!-- CUSTOMER REVIEWS -->
    <section class="review-section">
        <h2>Customer Reviews</h2>

        <?php if (count($semuaReview) > 0): ?>
            <?php foreach ($semuaReview as $review): ?>
                <div class="review-card">
                    <h3><?= htmlspecialchars($review['nama']) ?></h3>

                    <div class="review-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa-solid fa-star"
                               style="opacity: <?= $i <= $review['rating'] ? '1' : '0.25' ?>;"></i>
                        <?php endfor; ?>
                    </div>

                    <p><strong><?= htmlspecialchars($review['layanan']) ?></strong></p>
                    <p><?= nl2br(htmlspecialchars($review['komentar'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-review">
                Belum ada review yang tersedia.
            </div>
        <?php endif; ?>
    </section>

    <!-- FORM REVIEW -->
    <section class="review-section">
        <h2>Write Your Review</h2>

        <?php if (count($pesananSelesai) > 0): ?>

            <form method="POST" class="review-form">

                <label>Pilih Pesanan</label>
                <select name="pesanan_id" required>
                    <option value="">-- Pilih layanan --</option>

                    <?php foreach ($pesananSelesai as $pesanan): ?>
                        <option value="<?= $pesanan['id'] ?>">
                            <?= htmlspecialchars($pesanan['layanan']) ?>
                            - <?= htmlspecialchars($pesanan['tanggal']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Rating</label>
                <select name="rating" required>
                    <option value="">-- Pilih rating --</option>
                    <option value="5">★★★★★ - Sangat Puas</option>
                    <option value="4">★★★★ - Puas</option>
                    <option value="3">★★★ - Cukup</option>
                    <option value="2">★★ - Kurang Puas</option>
                    <option value="1">★ - Tidak Puas</option>
                </select>

                <label>Komentar</label>
                <textarea name="komentar"
                    placeholder="Ceritakan pengalaman kamu..."
                    required></textarea>

                <button type="submit" name="kirim_review" class="btn-review">
                    <i class="fa-solid fa-paper-plane"></i>
                    Kirim Review
                </button>

            </form>

        <?php else: ?>
            <div class="empty-review">
                Kamu belum memiliki pesanan selesai yang bisa direview.
            </div>
        <?php endif; ?>
    </section>

    <!-- MY REVIEWS -->
    <section class="review-section">
        <h2>My Reviews</h2>

        <?php if (count($reviewSaya) > 0): ?>

            <?php foreach ($reviewSaya as $review): ?>
                <div class="review-card">
                    <h3><?= htmlspecialchars($review['layanan']) ?></h3>

                    <div class="review-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa-solid fa-star"
                               style="opacity: <?= $i <= $review['rating'] ? '1' : '0.25' ?>;"></i>
                        <?php endfor; ?>
                    </div>

                    <p><?= nl2br(htmlspecialchars($review['komentar'])) ?></p>

                    <span class="review-status">
                        <?= htmlspecialchars($review['status']) ?>
                    </span>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="empty-review">
                Kamu belum memberikan review.
            </div>
        <?php endif; ?>
    </section>

</div>

</body>
</html>

