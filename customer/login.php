
<?php
session_start();

require __DIR__ . '/../config/database.php';

$error = "";

// Jika sudah login sebagai admin
if (!empty($_SESSION['admin'])) {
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
    } else {

        // Mencari akun customer berdasarkan email
        $stmt = $pdo->prepare("SELECT id, nama, email, whatsapp, password FROM customers WHERE email = ?");
        $stmt->execute([$email]);
        $customer = $stmt->fetch();

        if ($customer && password_verify($password, $customer['password'])) {

            // Menghapus session admin
            unset($_SESSION['admin']);

            // Menyimpan session customer
            session_regenerate_id(true);

            $_SESSION['customer_id'] = $customer['id'];
            $_SESSION['customer_name'] = $customer['nama'];
            $_SESSION['customer_email'] = $customer['email'];
            $_SESSION['customer_whatsapp'] = $customer['whatsapp'];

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

    <div class="password-wrapper">

        <input
            type="password"
            name="password"
            id="customerPassword"
            placeholder="Password"
            autocomplete="current-password"
            required
        >

        <button
            type="button"
            class="toggle-password"
            id="toggleCustomerPassword"
            aria-label="Tampilkan password"
        >
            <svg id="customerEyeIcon"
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

<script>
const customerPassword = document.getElementById("customerPassword");
const toggleCustomerPassword = document.getElementById("toggleCustomerPassword");
const customerEyeIcon = document.getElementById("customerEyeIcon");

toggleCustomerPassword.addEventListener("click", function () {

    if (customerPassword.type === "password") {

        customerPassword.type = "text";

        customerEyeIcon.innerHTML = `
            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
            <circle cx="12" cy="12" r="3"/>
        `;

    } else {

        customerPassword.type = "password";

        customerEyeIcon.innerHTML = `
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

