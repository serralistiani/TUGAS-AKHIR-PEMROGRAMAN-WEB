<?php
session_start();

include "../config/database.php";

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");

    if ($query && mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        if (password_verify($password, $data['password'])) {

            $_SESSION['admin'] = $data['username'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Password yang kamu masukkan salah!";
        }

    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Nailé Beauty Studio</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #fff0f2, #fbdfe5, #f7d5dd);
            color: #70434d;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 520px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff8f9;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(158, 91, 108, 0.18);
        }

        /* BAGIAN KIRI */

        .login-brand {
            background:
                linear-gradient(rgba(112, 67, 77, 0.15), rgba(112, 67, 77, 0.15)),
                url('../assets/images/02-nail-art.jpg');

            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 30px;
            color: white;
            position: relative;
        }

        .login-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-style: italic;
            margin-bottom: 12px;
        }

        .login-brand p {
            font-size: 13px;
        }

        .brand-decoration {
            font-size: 55px;
            margin-bottom: 15px;
        }

        /* BAGIAN KANAN */

        .login-form {
            padding: 65px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            text-align: center;
            margin-bottom: 10px;
        }

        .login-form .subtitle {
            text-align: center;
            font-size: 12px;
            color: #98717a;
            margin-bottom: 35px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .input-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #efcbd3;
            border-radius: 30px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            background: white;
            color: #70434d;
        }

        .input-group input:focus {
            border-color: #c9788d;
            box-shadow: 0 0 5px rgba(201, 120, 141, 0.2);
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 30px;
            background: #c9788d;
            color: white;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .login-button:hover {
            background: #ad5e75;
        }

        .error-message {
            background: #ffe0e5;
            color: #a13f59;
            padding: 12px;
            border-radius: 12px;
            font-size: 12px;
            text-align: center;
            margin-bottom: 18px;
        }

        .back-home {
            text-align: center;
            margin-top: 25px;
        }

        .back-home a {
            text-decoration: none;
            color: #c9788d;
            font-size: 12px;
        }

        @media (max-width: 650px) {

            .login-container {
                grid-template-columns: 1fr;
            }

            .login-brand {
                min-height: 220px;
            }

            .login-form {
                padding: 40px 25px;
            }

        }

    </style>

</head>

<body>

    <div class="login-container">

        <!-- BRANDING -->

        <div class="login-brand">

            <div class="brand-decoration">🎀</div>

            <h1>Nailé<br>Beauty Studio</h1>

            <p>Beauty in Every Detail ♡</p>

        </div>


        <!-- FORM LOGIN -->

        <div class="login-form">

            <h2>Welcome Back!</h2>

            <p class="subtitle">
                Login to manage your beauty studio ♡
            </p>

            <?php if ($error != ""): ?>

                <div class="error-message">
                    <?php echo $error; ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="">

                <div class="input-group">

                    <label>Username</label>

                    <input
                        type="text"
                        name="username"
                        placeholder="Enter your username"
                        required
                    >

                </div>

                <div class="input-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                </div>

                <button type="submit" name="login" class="login-button">
                    Login →
                </button>

            </form>

            <div class="back-home">

                <a href="../index.php">
                    ← Back to Home
                </a>

            </div>

        </div>

    </div>

</body>
</html>