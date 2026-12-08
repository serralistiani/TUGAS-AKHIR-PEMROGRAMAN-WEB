<?php
session_start();
$koneksi = include "../config/database.php";

// kalau sudah login, langsung ke home
if (isset($_SESSION['customer_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = "";
$nama = "";
$email = "";
$whatsapp = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama'] ?? "");
    $email = strtolower(trim($_POST['email'] ?? ""));
    $whatsapp = preg_replace('/[\s\-]/', '', trim($_POST['whatsapp'] ?? ""));
    $password = $_POST['password'] ?? "";

    if ($nama == "" || $email == "" || $whatsapp == "" || $password == "") {
        $error = "Semua data wajib diisi.";
    } elseif (strlen($nama) < 2 || strlen($nama) > 100) {
        $error = "Nama harus 2 sampai 100 karakter.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $error = "Format email tidak valid.";
    } elseif (!preg_match('/^(\+62|62|0)8[0-9]{7,12}$/', $whatsapp)) {
        $error = "Nomor WhatsApp tidak valid. Contoh: 081234567890.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif (!$koneksi) {
        $error = "Database tidak dapat dihubungi. Pastikan MySQL di XAMPP sudah aktif.";
    } else {
        // cek apakah email sudah terdaftar
        $cek = mysqli_prepare($koneksi, "SELECT id FROM customers WHERE email = ?");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_fetch_assoc($hasil)) {
            $error = "Email sudah terdaftar. Silakan login.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($koneksi, "INSERT INTO customers (nama, email, whatsapp, password) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $whatsapp, $password_hash);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Registrasi gagal, silakan coba lagi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/auth.css?v=12">
</head>

<body>
<div class="auth-page">
    <div class="auth-container">

        <!-- PANEL KIRI -->
        <aside class="auth-side">
            <div class="auth-side-content">
                <h2>Nailé<br>Beauty Studio</h2>
                <p>Beauty in Every Detail ♡</p>
            </div>
        </aside>

        <!-- PANEL KANAN -->
        <main class="auth-main">
            <div class="auth-content register-content">

                <div class="auth-tabs">
                    <a href="login.php">Login</a>
                    <a href="register.php" class="active">Register</a>
                </div>

                <h1>Create Account</h1>
                <p class="auth-sub">Create your account and start your beauty journey ♡</p>

                <?php if ($error != ""): ?>
                    <div class="auth-alert error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php">
                    <label class="field">
                        <span>Nama Lengkap</span>
                        <input type="text" name="nama"
                               value="<?php echo htmlspecialchars($nama); ?>"
                               placeholder="Full Name" maxlength="100" autocomplete="name" required>
                    </label>

                    <label class="field">
                        <span>Email Address</span>
                        <input type="email" name="email"
                               value="<?php echo htmlspecialchars($email); ?>"
                               placeholder="Email Address" maxlength="120" autocomplete="email" required>
                    </label>

                    <label class="field">
                        <span>Nomor WhatsApp</span>
                        <input type="tel" name="whatsapp"
                               value="<?php echo htmlspecialchars($whatsapp); ?>"
                               placeholder="WhatsApp Number" maxlength="20" autocomplete="tel" required>
                    </label>

                    <label class="field">
                        <span>Password</span>
                        <input type="password" name="password"
                               placeholder="Password (minimum 6 characters)"
                               autocomplete="new-password" required>
                    </label>

                    <button type="submit" class="auth-button">Create Account</button>
                </form>

                <p class="auth-switch">
                    Already have an account? <a href="login.php">Login</a>
                </p>

                <a href="../index.php" class="auth-back">← Back to Home</a>
            </div>
        </main>
    </div>
</div>
</body>
</html>
