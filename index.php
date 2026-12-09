
<?php
session_start();

// Jika sudah login sebagai Admin
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: admin/dashboard.php");
    exit;
}

// Jika sudah login sebagai Customer
if (isset($_SESSION['customer_id'])) {
    header("Location: customer/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Welcome | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/auth.css?v=12">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    color: #493B3B;
    background: transparent;
}

        .login-container {
            width: 100%;
            max-width: 850px;
            min-height: 470px;
            display: flex;
            overflow: hidden;
            background: #FFF9F6;
            border-radius: 22px;
            box-shadow: 0 12px 40px rgba(120, 75, 85, 0.13);
        }

        .login-left {
            width: 42%;
            background: linear-gradient(145deg, #D99BA9, #B87586);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 35px;
            color: white;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            margin-bottom: 5px;
        }

        .logo-subtitle {
            font-size: 10px;
            letter-spacing: 4px;
        }

        .left-description {
            margin-top: 30px;
            font-size: 13px;
            line-height: 1.8;
            opacity: 0.95;
        }

        .login-right {
            flex: 1;
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            margin-bottom: 10px;
            text-align: center;
        }

        .description {
            font-size: 12px;
            color: #92777D;
            text-align: center;
            margin-bottom: 35px;
        }

        .login-option {
            display: block;
            width: 100%;
            padding: 15px 20px;
            margin-bottom: 17px;
            border: 1px solid #EAD6DA;
            border-radius: 12px;
            text-decoration: none;
            color: #654B52;
            background: white;
            transition: 0.25s ease;
        }

        .login-option:hover {
            background: #F8E6E9;
            border-color: #D99BA9;
            transform: translateY(-3px);
        }

        .option-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .option-description {
            font-size: 11px;
            color: #92777D;
        }

        .register-link {
            text-align: center;
            margin-top: 12px;
            font-size: 12px;
            color: #92777D;
        }

        .register-link a {
            color: #B87586;
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 650px) {
            .login-container {
                flex-direction: column;
            }

            .login-left {
                width: 100%;
                min-height: 190px;
            }

            .logo {
                font-size: 38px;
            }

            .left-description {
                margin-top: 15px;
            }

            .login-right {
                padding: 40px 25px;
            }
        }
        .login-option {
    display: block;
    width: 100%;
    padding: 16px 20px;
    margin-bottom: 15px;
    border: 1px solid #ecd4da;
    border-radius: 16px;
    text-decoration: none;
    color: #70434d;
    background: rgba(255, 255, 255, 0.75);
    transition: 0.3s;
}

.login-option:hover {
    background: #fbe7eb;
    border-color: #c9788d;
    transform: translateY(-3px);
}

.option-title {
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 5px;
}

.option-description {
    font-size: 10px;
    color: #94616c;
}

.register-link {
    text-align: center;
    margin-top: 20px;
    font-size: 10px;
    color: #94616c;
}

.register-link a {
    color: #bd7185;
    font-weight: 600;
}
    </style>
</head>

<body>

    <div class="auth-page">
    <div class="auth-container">

        
<!-- PANEL KIRI -->
<aside class="auth-side">
    <div class="auth-side-content">

        <div class="logo">Nailé.</div>

        <div class="logo-subtitle">
            BEAUTY STUDIO
        </div>

        <p class="left-description">
            Beauty begins with confidence.<br>
            Welcome to Nailé Beauty Studio.
        </p>

    </div>
</aside>



        <!-- PANEL KANAN -->
        <main class="auth-main">
        <div class="auth-content">

            <h1>Welcome to Nailé!</h1>

            <p class="auth-sub">
             Silakan pilih jenis akun untuk melanjutkan ♡
            </p>


            <!-- LOGIN CUSTOMER -->
            <a href="customer/login.php" class="login-option">

                <div class="option-title">
                    Login as Customer
                </div>

                <div class="option-description">
                    Masuk untuk melakukan booking dan menikmati layanan Nailé.
                </div>

            </a>


            <!-- LOGIN ADMIN -->
            <a href="admin/login.php" class="login-option">

                <div class="option-title">
                    Login as Admin
                </div>

                <div class="option-description">
                    Masuk untuk mengelola layanan, booking, dan data pelanggan.
                </div>

            </a>


            <!-- REGISTER CUSTOMER -->
            <p class="register-link">
                Belum memiliki akun Customer?
                <a href="customer/register.php">Register di sini</a>
            </p>

            </div>
    </main>
    </div>
</div>

</body>
</html>
