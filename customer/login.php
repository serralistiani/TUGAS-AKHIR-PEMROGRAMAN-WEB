<?php
session_start();
$koneksi = include "../config/database.php";

// kalau sudah login, langsung ke home
if (isset($_SESSION['customer_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = "";
$pesan = "";

// email terisi otomatis kalau sebelumnya mencentang "Remember me"
$email = $_COOKIE['ingat_email'] ?? "";

if (isset($_GET['registered'])) {
    $pesan = "Registrasi berhasil! Silakan login dengan akun barumu ♡";
}

if (isset($_GET['lupa'])) {
    $pesan = "Untuk reset password, silakan hubungi admin Nailé Beauty Studio.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim($_POST['email'] ?? ""));
    $password = $_POST['password'] ?? "";

    if ($email == "" || $password == "") {
        $error = "Email dan password wajib diisi.";
    } elseif (!$koneksi) {
        $error = "Database tidak dapat dihubungi. Pastikan MySQL di XAMPP sudah aktif.";
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id, nama, whatsapp, password FROM customers WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $customer = mysqli_fetch_assoc($hasil);

        if ($customer && password_verify($password, $customer['password'])) {
            session_regenerate_id(true);

            $_SESSION['customer_id'] = $customer['id'];
            $_SESSION['customer_nama'] = $customer['nama'];
            $_SESSION['customer_whatsapp'] = $customer['whatsapp'];

            // Remember me: simpan email selama 30 hari
            if (isset($_POST['remember'])) {
                setcookie("ingat_email", $email, time() + (30 * 24 * 60 * 60), "/");
            } else {
                setcookie("ingat_email", "", time() - 3600, "/");
            }

            header("Location: ../index.php");
            exit;
        } else {
            $error = "Email atau password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>

<div class="auth-page">

    <div class="auth-container">

        <div class="wave wave-bottom"></div>

        <!-- PANEL KIRI -->

        <aside class="auth-side">
            <div class="auth-side-content">
                <span class="auth-bow">🎀</span>
                <h2>Nailé<br>Beauty Studio</h2>
                <p>Let Your Beauty Shine Brighter ✦</p>
            </div>
        </aside>

        <!-- PANEL KANAN -->

        <main class="auth-main">

            <div class="auth-tabs">
                <a href="login.php" class="active">Login</a>
                <a href="register.php">Register</a>
            </div>

            <h1>Welcome Back !</h1>
            <p class="auth-sub">Masuk untuk melakukan booking ♡</p>

            <?php if ($error != ""): ?>
                <div class="auth-alert error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($pesan != ""): ?>
                <div class="auth-alert success">
                    <?php echo $pesan; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <label class="field">
                    <span>Email Address</span>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
                           placeholder="nama@email.com" required>
                </label>

                <label class="field">
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Password" required>
                </label>

                <div class="auth-row">
                    <label class="check">
                        <input type="checkbox" name="remember" value="1"
                            <?php if (isset($_COOKIE['ingat_email'])) echo "checked"; ?>>
                        <span>Remember me</span>
                    </label>
                    <a href="login.php?lupa=1">Forgot password?</a>
                </div>

                <button type="submit" class="auth-button">Login</button>

            </form>

            <p class="auth-switch">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </p>

            <a href="../index.php" class="auth-back">← Kembali ke Home</a>

        </main>

    </div>

</div>

</body>
</html>