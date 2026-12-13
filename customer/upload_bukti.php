
<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$pesan = "";
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

// Pastikan pesanan milik customer yang sedang login
$stmt = $pdo->prepare("
    SELECT id, status_pembayaran, bukti_pembayaran
    FROM pesanan
    WHERE id = ? AND customer_id = ?
");
$stmt->execute([$id, $_SESSION['customer_id']]);
$pesanan = $stmt->fetch();

if (!$pesanan) {
    exit("Pesanan tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_FILES['bukti']['name'])) {
        $pesan = "Silakan pilih bukti pembayaran.";
    } elseif ($_FILES['bukti']['error'] !== UPLOAD_ERR_OK) {
        $pesan = "Upload gagal. Silakan coba lagi.";
    } elseif ($_FILES['bukti']['size'] > 5 * 1024 * 1024) {
        $pesan = "Ukuran file maksimal 5 MB.";
    } else {

        $file = $_FILES['bukti']['tmp_name'];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file);

        $format = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($format[$mime])) {
            $pesan = "Format harus JPG, PNG, atau WEBP.";
        } else {

            $folder = __DIR__ . '/../assets/images/';

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaFile = bin2hex(random_bytes(16)) . '.' . $format[$mime];
            $tujuan = $folder . $namaFile;

            if (move_uploaded_file($file, $tujuan)) {

               $path = 'assets/images/' . $namaFile;

                $stmt = $pdo->prepare("
                    UPDATE pesanan
                    SET bukti_pembayaran = ?,
                        status_pembayaran = 'Menunggu Verifikasi'
                    WHERE id = ? AND customer_id = ?
                ");

                $stmt->execute([
                    $path,
                    $id,
                    $_SESSION['customer_id']
                ]);

                header("Location: upload_bukti.php?id=" . $id . "&sukses=1");
                exit;

            } else {
                $pesan = "Gagal menyimpan bukti pembayaran.";
            }
        }
    }
}

if (isset($_GET['sukses'])) {
    $pesan = "Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.";

    $stmt = $pdo->prepare("
        SELECT id, status_pembayaran, bukti_pembayaran
        FROM pesanan
        WHERE id = ? AND customer_id = ?
    ");
    $stmt->execute([$id, $_SESSION['customer_id']]);
    $pesanan = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Pembayaran | Nailé</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff3f5;
            color: #70434d;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .upload-box {
            width: 90%;
            max-width: 450px;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px #d9aab555;
        }

        h2 {
            font-family: Georgia, serif;
            text-align: center;
        }

        input {
            width: 100%;
            margin: 20px 0;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 25px;
            background: #c9788d;
            color: white;
            cursor: pointer;
        }

        .pesan {
            padding: 12px;
            background: #fbe4e9;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #ad5e75;
        }
    </style>
</head>

<body>

<div class="upload-box">

    <h2>Upload Payment Proof</h2>

    <?php if ($pesan): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <p>Status Pembayaran:
        <strong><?= htmlspecialchars($pesanan['status_pembayaran'] ?? 'Belum Dibayar') ?></strong>
    </p>

    <?php if (empty($pesanan['bukti_pembayaran']) || ($pesanan['status_pembayaran'] ?? '') === 'Ditolak'): ?>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= $id ?>">

            <label>Pilih bukti pembayaran (JPG, PNG, WEBP, maksimal 5 MB)</label>

            <input type="file" name="bukti" accept="image/jpeg,image/png,image/webp" required>

            <button type="submit">Upload Bukti Pembayaran</button>

        </form>

    <?php else: ?>

        <p>Bukti pembayaran sudah diunggah.</p>

    <?php endif; ?>

    <a href="index.php#my-bookings">Kembali ke My Bookings</a>

</div>

</body>
</html>
