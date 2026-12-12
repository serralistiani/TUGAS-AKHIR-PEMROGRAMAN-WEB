
<?php
session_start();
require __DIR__ . '/../config/database.php';

// Kalau sudah login, langsung ke dashboard
if (!empty($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

// Proses login admin
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($username == "" || $password == "") {
        $error = "Username dan password wajib diisi.";
    } else {

        // Mencari akun admin
        $stmt = $pdo->prepare(
            "SELECT * FROM admin WHERE username = ?"
        );
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        // Memeriksa password
        if ($admin && password_verify(
            $password,
            $admin['password_hash']
        )) {

            session_regenerate_id(true);

            $_SESSION['admin'] = true;
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- CSS yang sama dengan Customer Login -->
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

                <!-- Label Admin -->
                <div class="auth-tabs">
                    <a href="login.php" class="active">
                        Admin Login
                    </a>
                </div>

                <h1>Welcome Back!</h1>

                <p class="auth-sub">
                    Login to your Nailé admin account ♡
                </p>


                <!-- Pesan Error -->
                <?php if ($error != ""): ?>

                    <div class="auth-alert error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>

                <?php endif; ?>


      
<!-- Form Login Admin -->
<form method="POST" action="login.php">

    <!-- Username -->
    <label class="field">
        <span>Username</span>

        <input
            type="text"
            name="username"
            placeholder="Enter your username"
            autocomplete="username"
            required
        >
    </label>

    <!-- Password -->
    <label class="field">
        <span>Password</span>

        <div class="password-wrapper">

            <input
                type="password"
                name="password"
                id="adminPassword"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >

            <button
                type="button"
                class="toggle-password"
                id="togglePassword"
                aria-label="Tampilkan password"
            >
                <svg id="eyeIcon"
                     viewBox="0 0 24 24"
                     width="20"
                     height="20"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0112 5c6.4 0 10 7 10 7a15 15 0 01-3 3.8"/>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>

                </svg>
            </button>

        </div>
    </label>

    <!-- Tombol Login -->
    <button type="submit" class="auth-button">
        Login as Admin
    </button>

</form>

<!-- Navigasi Customer -->
<p class="auth-switch">
    Are you a customer?
    <a href="../customer/login.php">Customer Login</a>
</p>

<!-- Kembali ke Home -->
<a href="../index.php" class="auth-back">
    ← Back to Home
</a>
</div>
</main>
</div>
</div>

<script>
const passwordInput = document.getElementById("adminPassword");
const toggleButton = document.getElementById("togglePassword");
const eyeIcon = document.getElementById("eyeIcon");

toggleButton.addEventListener("click", function () {

    if (passwordInput.type === "password") {

        passwordInput.type = "text";

        eyeIcon.innerHTML = `
            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
            <circle cx="12" cy="12" r="3"/>
        `;

    } else {

        passwordInput.type = "password";

        eyeIcon.innerHTML = `
            <path d="M3 3l18 18"/>
            <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
            <path d="M9.9 5.2A10.8 10.8 0 0112 5c6.4 0 10 7 10 7a15 15 0 01-3 3.8"/>
            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
        `;
    }

});
</script>

</body>
</html>


</body>
</html>

</body>
</html>
