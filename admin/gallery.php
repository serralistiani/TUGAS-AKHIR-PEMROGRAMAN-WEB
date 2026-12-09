<?php require __DIR__ . '/../config/auth.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Nailé Beauty Studio</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff0f2;
            padding: 30px;
            color: #75434d;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .gallery img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 15px;
        }

        .card {
            background: white;
            padding: 15px;
            border-radius: 15px;
        }

        @media(max-width: 700px) {
            .gallery {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<h1>Gallery Nailé Beauty Studio</h1>

<a href="dashboard.php">← Kembali ke Dashboard</a>

<br><br>

<div class="gallery">

    <div class="card">
        <img src="../assets/images/02-nail-art.jpg" alt="Nail Art">
        <p>Nail Art</p>
    </div>

    <div class="card">
        <img src="../assets/images/03-manicure.jpg" alt="Manicure">
        <p>Manicure</p>
    </div>

    <div class="card">
        <img src="../assets/images/04-pedicure.jpg" alt="Pedicure">
        <p>Pedicure</p>
    </div>

    <div class="card">
        <img src="../assets/images/05-eyelash.jpg" alt="Eyelash">
        <p>Eyelash</p>
    </div>

</div>

</body>
</html>