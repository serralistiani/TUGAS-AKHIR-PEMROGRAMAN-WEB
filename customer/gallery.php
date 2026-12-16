
<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION["customer_name"] ?? "Customer";
// MODE PEMILIHAN DESAIN DARI BOOKING
$modePilih = ($_GET['mode'] ?? '') === 'pilih';

$kategoriPilih = $_GET['kategori'] ?? '';

$kategoriValid = [
    'nail-art',
    'manicure',
    'pedicure',
    'eyelash'
];

if (!in_array($kategoriPilih, $kategoriValid, true)) {
    $modePilih = false;
}
$gallery = [
    // NAIL ART
    ["file" => "nail-art/nailart-01.jpg", "category" => "nail-art", "title" => "Chocolate Gold"],
    ["file" => "nail-art/nailart-02.jpeg", "category" => "nail-art", "title" => "Blue Floral"],
    ["file" => "nail-art/nailart-03.jpg", "category" => "nail-art", "title" => "Nude Floral"],
    ["file" => "nail-art/nailart-04.jpg", "category" => "nail-art", "title" => "Pearl Elegance"],
    ["file" => "nail-art/nailart-05.jpg", "category" => "nail-art", "title" => "Pink Blossom"],
    ["file" => "nail-art/nailart-06.jpg", "category" => "nail-art", "title" => "Burgundy Floral Elegance"],
    ["file" => "nail-art/nailart-07.jpg", "category" => "nail-art", "title" => "Mocha Bloom"],
    ["file" => "nail-art/nailart-08.jpg", "category" => "nail-art", "title" => "Soft Nude"],

    // MANICURE
    ["file" => "manicure/manicure-01.jpg", "category" => "manicure", "title" => "Classic Manicure"],
    ["file" => "manicure/manicure-02.jpg", "category" => "manicure", "title" => "Pink Gloss"],
    ["file" => "manicure/manicure-03.jpg", "category" => "manicure", "title" => "Natural Beauty"],
    ["file" => "manicure/manicure-04.jpg", "category" => "manicure", "title" => "French Manicure"],
    ["file" => "manicure/manicure-05.jpg", "category" => "manicure", "title" => "Clean Nails"],

    // PEDICURE
    ["file" => "pedicure/pedicure-01.jpg", "category" => "pedicure", "title" => "Pink Pedicure"],
    ["file" => "pedicure/pedicure-02.jpg", "category" => "pedicure", "title" => "French Pedicure"],
    ["file" => "pedicure/pedicure-03.jpg", "category" => "pedicure", "title" => "Floral Pedicure"],
    ["file" => "pedicure/pedicure-04.jpg", "category" => "pedicure", "title" => "Natural Pedicure"],
    ["file" => "pedicure/pedicure-05.jpg", "category" => "pedicure", "title" => "Soft Pink Toes"],

    
// EYELASH
["file" => "eyelash/classic-lash.jpg", "category" => "eyelash", "title" => "Classic Lash"],
["file" => "eyelash/hybrid-lash.jpg", "category" => "eyelash", "title" => "Hybrid Lash"],
["file" => "eyelash/volume-lash.jpg", "category" => "eyelash", "title" => "Volume Lash"],
["file" => "eyelash/wispy-lash.jpg", "category" => "eyelash", "title" => "Wispy Lash"],
["file" => "eyelash/doll-eye-lash.jpg", "category" => "eyelash", "title" => "Doll Eye Lash"],

];

require __DIR__ . '/../config/database.php';

$fotoBaru = [];
$hasil = $pdo->query("SELECT id, judul, kategori FROM galeri ORDER BY id DESC")->fetchAll();

foreach ($hasil as $foto) {
    $fotoBaru[] = [
    "id" => $foto['id'],
    "src" => "../foto.php?id=" . $foto['id'],
    "category" => $foto['kategori'],
    "title" => $foto['judul'],
];
}

$gallery = array_merge($fotoBaru, $gallery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gallery | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #70434d;
            background: #fbe7eb;
            min-height: 100vh;
        }

        /* BACKGROUND */

        .gallery-page {
            width: 100%;
            min-height: 100vh;
            padding: 18px;
            background:
                radial-gradient(circle at 15% 35%, #fff7f8 0, transparent 30%),
                radial-gradient(circle at 85% 65%, #f7cbd5 0, transparent 35%),
                linear-gradient(135deg, #fff3f5, #f7d5dd, #fff0f2);
            position: relative;
            overflow: hidden;
        }

        .gallery-container {
            max-width: 1250px;
            margin: auto;
            background: rgba(255, 245, 247, 0.82);
            border: 1px solid #f4d2da;
            border-radius: 22px;
            box-shadow: 0 8px 25px rgba(158, 91, 108, 0.15);
            position: relative;
            overflow: hidden;
        }

        /* DEKORASI */

        .wave {
            position: absolute;
            width: 120%;
            height: 150px;
            left: -10%;
            border-radius: 50%;
            background: rgba(244, 190, 204, 0.25);
            pointer-events: none;
        }

        .wave-top {
            top: 80px;
            transform: rotate(-4deg);
        }

        .wave-bottom {
            bottom: -90px;
            background: rgba(238, 174, 190, 0.3);
            transform: rotate(-5deg);
        }

        .decoration {
            position: absolute;
            font-size: 35px;
            color: #d58c9f;
            opacity: 0.7;
            pointer-events: none;
        }

.bow-one {
    top: 115px;
    right: 65px;
    width: 120px;
    font-size: initial;
    z-index: 3;
    transform: rotate(15deg);
}

.bow-one img {
    width: 120px;
    max-width: 120px;
    height: auto;
    object-fit: contain;
    display: block;
}

        .sparkle-one {
            top: 125px;
            left: 23%;
        }

        .sparkle-two {
            top: 135px;
            right: 30%;
        }

        /* NAVBAR */

        .gallery-navbar {
            min-height: 95px;
            padding: 15px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 247, 248, 0.8);
            position: relative;
            z-index: 2;
        }

    .gallery-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 27px;
    line-height: 1.1;
    color: #784451;
    text-decoration: none;
}

.gallery-logo .logo-bow {
    width: 55px;
    height: 55px;
    object-fit: contain;
    flex-shrink: 0;
}

        .gallery-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .gallery-menu a {
            text-decoration: none;
            color: #70434d;
            font-size: 13px;
            transition: 0.3s;
        }

        .gallery-menu a:hover,
        .gallery-menu a.active {
            color: #c46d83;
            border-bottom: 2px solid #c46d83;
            padding-bottom: 6px;
        }

        .logout-button {
            background: #c9788d;
            color: white !important;
            padding: 11px 23px;
            border-radius: 30px;
        }

        .logout-button:hover {
            background: #ad5e75;
        }

        /* HEADER */

        .gallery-heading {
            text-align: center;
            padding: 35px 15px 25px;
            position: relative;
            z-index: 1;
        }

        .gallery-heading h1 {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 42px;
            color: #75434d;
            margin-bottom: 8px;
        }

        .gallery-heading p {
            font-size: 13px;
            color: #94616c;
        }

        .welcome {
            margin-top: 12px;
            font-size: 12px;
            color: #c46d83;
        }

        /* GALLERY CONTENT */

        .gallery-content {
            padding: 20px 5% 65px;
            position: relative;
            z-index: 1;
        }

        .section-title {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 27px;
            color: #75434d;
            margin-bottom: 10px;
        }

        .section-description {
            text-align: center;
            font-size: 12px;
            color: #94616c;
            margin-bottom: 28px;
        }

        /* FILTER */

        .gallery-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 32px;
        }

        .filter-btn {
            border: 1px solid #e8bdc8;
            background: rgba(255, 255, 255, 0.7);
            color: #94596a;
            padding: 10px 22px;
            border-radius: 30px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            transition: 0.3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #c9788d;
            color: white;
            border-color: #c9788d;
        }

        /* PHOTO GRID */

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            background: #f8dfe5;
            aspect-ratio: 1 / 1;
            border: 1px solid #f1d4db;
            box-shadow: 0 5px 15px rgba(125, 70, 85, 0.10);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: end;
            padding: 17px;
            background: linear-gradient(
                transparent 45%,
                rgba(75, 35, 45, 0.60)
            );
            opacity: 0;
            transition: 0.3s;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay h3 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 17px;
            font-weight: normal;
        }

        .gallery-item.hidden {
            display: none;
        }

        /* VIEW MORE */

        .gallery-more {
            display: flex;
            justify-content: center;
            margin-top: 35px;
        }

        .view-more-btn {
            border: none;
            background: #c9788d;
            color: white;
            padding: 13px 35px;
            border-radius: 30px;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        .view-more-btn:hover {
            background: #ad6075;
            transform: translateY(-2px);
        }

        .view-more-btn.hide {
            display: none;
        }

        /* FOOTER */

        .gallery-footer {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 30px 20px;
            background: rgba(255, 247, 248, 0.75);
            color: #87505d;
        }

        .gallery-footer h2 {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 25px;
            margin-bottom: 10px;
        }

        .gallery-footer p {
            font-size: 12px;
        }

        .gallery-footer a {
            display: inline-block;
            margin-top: 17px;
            text-decoration: none;
            background: #c9788d;
            color: white;
            padding: 12px 28px;
            border-radius: 30px;
            font-size: 12px;
            transition: 0.3s;
        }

        .gallery-footer a:hover {
            background: #ad5e75;
        }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            .gallery-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .gallery-menu {
                gap: 16px;
            }
        }

/* PROFILE DROPDOWN */
.gallery-menu .profile-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.gallery-menu .profile-btn {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fbe8ed;
    color: #b87586;
    font-size: 18px;
    text-decoration: none;
}

.gallery-menu .profile-content {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    min-width: 160px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 5px 18px #00000018;
    padding: 8px;
    z-index: 9999;
}

.gallery-menu .profile-content a {
    display: block;
    padding: 11px 14px;
    color: #70434d;
    text-decoration: none;
    border-radius: 8px;
    white-space: nowrap;
}

.gallery-menu .profile-content a:hover {
    background: #fbe8ed;
}

.gallery-menu .profile-dropdown:hover .profile-content,
.gallery-menu .profile-dropdown:focus-within .profile-content {
    display: block;
}


        @media (max-width: 650px) {
            .gallery-navbar {
                flex-direction: column;
                gap: 15px;
            }

            .gallery-menu {
                flex-wrap: wrap;
                justify-content: center;
                gap: 12px;
            }

            .gallery-menu a {
                font-size: 11px;
            }

            .gallery-heading h1 {
                font-size: 30px;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .gallery-content {
                padding: 20px 4% 45px;
            }

            .gallery-item {
                border-radius: 13px;
            }
        }

/* TOMBOL PILIH DESAIN */

.btn-pilih-desain {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 22px;
    border: none;
    border-radius: 30px;
    background: linear-gradient(135deg, #d58b9e, #b96880);
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(185, 104, 128, .2);
    transition: .3s ease;
}

.btn-pilih-desain:hover {
    background: linear-gradient(135deg, #bd7186, #a95770);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(185, 104, 128, .3);
}

    </style>
</head>

<body>

<div class="gallery-page">

    <div class="gallery-container">

        <div class="wave wave-top"></div>
        <div class="wave wave-bottom"></div>

        <div class="decoration bow-one">
    <img src="../assets/images/about/nailé-ribbon.png"
         alt="Nailé Ribbon">
</div>
        <div class="decoration sparkle-one">✧</div>
        <div class="decoration sparkle-two">✧</div>

        <!-- NAVBAR -->
<nav class="gallery-navbar">

    <a href="dashboard.php" class="gallery-logo">
        <img src="../assets/images/about/nailé-ribbon.png"
             alt="Nailé Bow"
             class="logo-bow">

        <span>
            Nailé<br>
            Beauty Studio
        </span>
    </a>

   
<div class="gallery-menu">
    <a href="dashboard.php">Home</a>
    <a href="services.php">Services</a>
    <a href="gallery.php" class="active">Gallery</a>
    <a href="review.php">Reviews</a>
    <a href="booking.php">Booking</a>
    <a href="about.php">About</a>

    <div class="profile-dropdown">
        <a href="#" class="profile-btn" title="My Account">
            <i class="fa-regular fa-user"></i>
        </a>

        <div class="profile-content">
            <a href="my_profile.php">My Profile</a>
            <a href="my_bookings.php">My Bookings</a>
        </div>
    </div>

    <a href="logout.php" class="logout-button">Logout</a>
</div>


</nav>
        <!-- HEADER -->

        <section class="gallery-heading">

            <h1>Our Gallery</h1>

            <p>
                Get inspired by our latest beauty creations ♡
            </p>

            <div class="welcome">
                Welcome back, <?php echo htmlspecialchars($nama); ?> ♡
            </div>

        </section>

        <!-- GALLERY -->

        <section class="gallery-content">

            <h2 class="section-title">Our Beauty Collection</h2>

            <p class="section-description">
                Explore our beautiful creations and find your favorite style.
            </p>

            <!-- FILTER -->

            <div class="gallery-filter">

                <button class="filter-btn active" data-filter="all">
                    All
                </button>

                <button class="filter-btn" data-filter="nail-art">
                    Nail Art
                </button>

                <button class="filter-btn" data-filter="manicure">
                    Manicure
                </button>

                <button class="filter-btn" data-filter="pedicure">
                    Pedicure
                </button>

                <button class="filter-btn" data-filter="eyelash">
                    Eyelash
                </button>

            </div>

            <!-- PHOTO GRID -->

            <div class="gallery-grid" id="galleryGrid">

                
<?php foreach ($gallery as $index => $item): ?>

    <div class="gallery-item"
         data-category="<?= htmlspecialchars($item['category']) ?>"
         data-index="<?= $index ?>">

        <img
            src="<?= htmlspecialchars($item['src'] ?? '../assets/images/gallery/' . $item['file']) ?>"
            alt="<?= htmlspecialchars($item['title']) ?>"
            loading="lazy"
        >

        <div class="gallery-overlay">
            <h3><?= htmlspecialchars($item['title']) ?></h3>

            <?php if (
                $modePilih &&
                $item['category'] === $kategoriPilih
            ): ?>

                <button
                    type="button"
                    class="btn-pilih-desain"
                    data-id="<?= isset($item['id']) ? (int) $item['id'] : '' ?>"
                    data-title="<?= htmlspecialchars($item['title'], ENT_QUOTES) ?>"
                    data-category="<?= htmlspecialchars($item['category'], ENT_QUOTES) ?>"
                    data-src="<?= htmlspecialchars($item['src'] ?? '../assets/images/gallery/' . $item['file'], ENT_QUOTES) ?>"
                >
                    Pilih Desain
                </button>

            <?php endif; ?>
        </div>

    </div>

<?php endforeach; ?>


            </div>

            <!-- VIEW MORE -->

            <div class="gallery-more">
                <button class="view-more-btn" id="viewMoreBtn">
                    View More →
                </button>
            </div>

        </section>

        <!-- FOOTER -->

        <footer class="gallery-footer">

            <h2>Love What You See? ♡</h2>

            <p>
                Let's create your own beautiful look with Nailé Beauty Studio.
            </p>

            <a href="booking.php">
                Book Your Appointment
            </a>

        </footer>

    </div>

</div>

<script>

    // FILTER GALLERY

    const filterButtons = document.querySelectorAll(".filter-btn");
    const galleryItems = document.querySelectorAll(".gallery-item");
    const viewMoreBtn = document.getElementById("viewMoreBtn");

    let activeFilter = "all";
    let visibleLimit = 8;

    function updateGallery() {

        const filteredItems = Array.from(galleryItems).filter(item => {
            return activeFilter === "all" ||
                item.dataset.category === activeFilter;
        });

        galleryItems.forEach(item => {
            item.classList.add("hidden");
        });

        filteredItems.forEach((item, index) => {

            if (index < visibleLimit) {
                item.classList.remove("hidden");
            }

        });

        if (filteredItems.length > visibleLimit) {
            viewMoreBtn.classList.remove("hide");
        } else {
            viewMoreBtn.classList.add("hide");
        }

    }

    // FILTER BUTTON

    filterButtons.forEach(button => {

        button.addEventListener("click", () => {

            filterButtons.forEach(btn => {
                btn.classList.remove("active");
            });

            button.classList.add("active");

            activeFilter = button.dataset.filter;

            visibleLimit = 8;

            updateGallery();

        });

    });

    // VIEW MORE

    viewMoreBtn.addEventListener("click", () => {

        visibleLimit += 8;

        updateGallery();

    });

    updateGallery();

// PILIH DESAIN UNTUK BOOKING
document.querySelectorAll(".btn-pilih-desain").forEach(button => {

    button.addEventListener("click", function () {

        const judul = this.dataset.title;
        const kategori = this.dataset.category;
        const gambar = this.dataset.src;
        const id = this.dataset.id;

        const params = new URLSearchParams({
            pilih_desain: "1",
            desain_id: id,
            judul_desain: judul,
            kategori_desain: kategori,
            gambar_desain: gambar
        });

        window.location.href = "booking.php?" + params.toString();

    });

});


</script>

</body>
</html>
