
<?php
session_start();

$koneksi = include "../config/database.php";

$error = "";

// Jika sudah login sebagai admin
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: ../admin/dashboard.php");
    exit;
}

// Jika sudah login sebagai customer
if (isset($_SESSION['customer_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Pesan setelah berhasil register
if (isset($_GET['registered'])) {
    $success = "Registrasi berhasil! Silakan login menggunakan akun kamu.";
} else {
    $success = "";
}

// Proses login
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = strtolower(trim($_POST['email'] ?? ""));
    $password = $_POST['password'] ?? "";

    if ($email == "" || $password == "") {
        $error = "Email dan password wajib diisi.";
    } elseif (!$koneksi) {
        $error = "Database tidak dapat dihubungi.";
    } else {

        // Mencari akun customer berdasarkan email
        $stmt = mysqli_prepare($koneksi, "SELECT id, nama, email, password FROM customers WHERE email = ?");

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $customer = mysqli_fetch_assoc($hasil);

        if ($customer && password_verify($password, $customer['password'])) {

            // Menghapus session admin
            unset($_SESSION['admin']);

            // Menyimpan session customer
            session_regenerate_id(true);

            $_SESSION['customer_id'] = $customer['id'];
            $_SESSION['customer_name'] = $customer['nama'];
            $_SESSION['customer_email'] = $customer['email'];

            // Masuk ke Dashboard Customer
            header("Location: dashboard.php");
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

            <div class="auth-content">

                <div class="auth-tabs">
                    <a href="login.php" class="active">Login</a>
                    <a href="register.php">Register</a>
                </div>

                <h1>Welcome Back!</h1>

                <p class="auth-sub">
                    Login to your Nailé customer account ♡
                </p>


                <!-- Pesan berhasil register -->
                <?php if ($success != ""): ?>
                    <div class="auth-alert success">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>


                <!-- Pesan error -->
                <?php if ($error != ""): ?>
                    <div class="auth-alert error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>


                <!-- Form Login -->
                <form method="POST" action="login.php">

                    <label class="field">
                        <span>Email Address</span>

                        <input type="email"
                               name="email"
                               placeholder="Email Address"
                               autocomplete="email"
                               required>
                    </label>


                    <label class="field">
                        <span>Password</span>

                        <input type="password"
                               name="password"
                               placeholder="Password"
                               autocomplete="current-password"
                               required>
                    </label>


                    <button type="submit" class="auth-button">
                        Login
                    </button>

                </form>


                <p class="auth-switch">
                    Don't have an account?
                    <a href="register.php">Register</a>
                </p>


                <a href="../index.php" class="auth-back">
                    ← Back to Home
                </a>

            </div>

        </main>

    </div>

</div>

</body>
</html>
