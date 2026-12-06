<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Home memakai gaya yang sama dengan halaman Booking (berdiri sendiri, tanpa style.css) -->
    <link rel="stylesheet" href="assets/css/home.css?v=5">
</head>

<body>

<div class="home-page">

    <div class="booking-container">

        <div class="wave wave-top"></div>
        <div class="wave wave-mid"></div>
        <div class="wave wave-bottom"></div>

        <div class="decoration sparkle-one">✧</div>
        <div class="decoration sparkle-two">✧</div>

        <!-- NAVBAR -->

        <nav class="booking-navbar">

            <a href="index.php" class="booking-logo">
                🎀 Nailé<br>Beauty Studio
            </a>

            <div class="booking-menu">
                <a href="index.php" class="active">Home</a>
                <a href="customer/services.php">Services</a>
                <a href="customer/gallery.php">Gallery</a>
                <a href="customer/booking.php">Booking</a>
                <a href="customer/about.php">About</a>
                <a href="customer/login.php">Login</a>
                <a href="customer/register.php" class="booking-now">Register</a>
            </div>

        </nav>

        <main>

            <!-- HOME / HERO -->

            <section class="naile-hero" id="home">

                <div class="naile-hero-content">

                    <svg class="hero-outline-heart" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 21s-8-5.2-8-11a4.5 4.5 0 018-2.8A4.5 4.5 0 0120 10c0 5.8-8 11-8 11z"/>
                    </svg>

                    <h1>Let Your Beauty<br>Shine Brighter <span class="hero-sparkle">✦</span></h1>

                    <p>Nail Art • Manicure • Pedicure • Eyelash</p>

                    <div class="naile-hero-buttons">
                        <a href="customer/booking.php" class="naile-button-primary">Book Now →</a>
                    </div>

                </div>

                <div class="naile-hero-photo" role="img"
                     aria-label="Nail art pink dengan hiasan pita"></div>

                <button type="button" class="hero-arrow hero-arrow-left" aria-label="Sebelumnya">←</button>
                <button type="button" class="hero-arrow hero-arrow-right" aria-label="Berikutnya">→</button>

            </section>

            <!-- KEUNGGULAN -->

            <section class="home-features">

                <div class="feature-item">
                    <svg class="feature-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12l4 6-10 12L2 9z"/><path d="M2 9h20M9 3l3 6 3-6M12 21L8 9M12 21l4-12"/></svg>
                    <span>Premium Quality</span>
                </div>

                <div class="feature-item">
                    <svg class="feature-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-8-5.2-8-11a4.5 4.5 0 018-2.8A4.5 4.5 0 0120 10c0 5.8-8 11-8 11z"/></svg>
                    <span>Professional Staff</span>
                </div>

                <div class="feature-item">
                    <svg class="feature-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2.2"/><ellipse cx="12" cy="6" rx="2.6" ry="3.6"/><ellipse cx="12" cy="6" rx="2.6" ry="3.6" transform="rotate(72 12 12)"/><ellipse cx="12" cy="6" rx="2.6" ry="3.6" transform="rotate(144 12 12)"/><ellipse cx="12" cy="6" rx="2.6" ry="3.6" transform="rotate(216 12 12)"/><ellipse cx="12" cy="6" rx="2.6" ry="3.6" transform="rotate(288 12 12)"/></svg>
                    <span>Relaxing Studio</span>
                </div>

                <div class="feature-item">
                    <svg class="feature-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5z"/><path d="M8.5 12l2.5 2.5L16 9.5"/></svg>
                    <span>Safe &amp; Hygienic</span>
                </div>

            </section>

            <!-- SERVICES -->

            <section class="naile-services" id="services">

                <div class="naile-section-heading">
                    <h2>Our Beauty Services</h2>
                    <p>Pilih perawatan kecantikan sesuai kebutuhanmu ♡</p>
                </div>

                <div class="naile-service-grid">

                    <article class="naile-service-card">
                        <img src="assets/images/02-nail-art.jpg" alt="Nail Art">
                        <div class="naile-service-info">
                            <div>
                                <h3>Nail Art</h3>
                                <p>Hiasan kuku dengan berbagai desain menarik.</p>
                            </div>
                            <a href="customer/booking.php" class="naile-service-arrow" aria-label="Booking Nail Art">→</a>
                        </div>
                    </article>

                    <article class="naile-service-card">
                        <img src="assets/images/03-manicure.jpg" alt="Manicure">
                        <div class="naile-service-info">
                            <div>
                                <h3>Manicure</h3>
                                <p>Perawatan kuku tangan agar sehat dan rapi.</p>
                            </div>
                            <a href="customer/booking.php" class="naile-service-arrow" aria-label="Booking Manicure">→</a>
                        </div>
                    </article>

                    <article class="naile-service-card">
                        <img src="assets/images/04-pedicure.jpg" alt="Pedicure">
                        <div class="naile-service-info">
                            <div>
                                <h3>Pedicure</h3>
                                <p>Perawatan kuku kaki untuk kebersihan dan kenyamanan.</p>
                            </div>
                            <a href="customer/booking.php" class="naile-service-arrow" aria-label="Booking Pedicure">→</a>
                        </div>
                    </article>

                    <article class="naile-service-card">
                        <img src="assets/images/05-eyelash.jpg" alt="Eyelash">
                        <div class="naile-service-info">
                            <div>
                                <h3>Eyelash</h3>
                                <p>Perawatan dan pemasangan extension bulu mata.</p>
                            </div>
                            <a href="customer/booking.php" class="naile-service-arrow" aria-label="Booking Eyelash">→</a>
                        </div>
                    </article>

                </div>

            </section>

            <!-- GALLERY -->

            <section class="naile-services" id="gallery">

                <div class="naile-section-heading">
                    <h2>Our Gallery</h2>
                    <p>Inspirasi kecantikan dari Nailé Beauty Studio ♡</p>
                </div>

                <div class="naile-service-grid">
                    <article class="naile-service-card">
                        <img src="assets/images/02-nail-art.jpg" alt="Nail Art Gallery">
                    </article>
                    <article class="naile-service-card">
                        <img src="assets/images/03-manicure.jpg" alt="Manicure Gallery">
                    </article>
                    <article class="naile-service-card">
                        <img src="assets/images/04-pedicure.jpg" alt="Pedicure Gallery">
                    </article>
                    <article class="naile-service-card">
                        <img src="assets/images/05-eyelash.jpg" alt="Eyelash Gallery">
                    </article>
                </div>

            </section>

            <!-- BOOKING -->

            <section class="naile-services" id="booking">

                <div class="naile-section-heading">
                    <h2>Book Your Appointment</h2>
                    <p>Jadwalkan perawatan kecantikan favoritmu bersama kami ♡</p>
                    <a href="customer/booking.php" class="naile-button-primary">Booking Sekarang →</a>
                </div>

            </section>

            <!-- ABOUT -->

            <section class="naile-services" id="about">

                <div class="naile-section-heading">
                    <h2>About Nailé</h2>
                    <p class="about-text">
                        Nailé Beauty Studio hadir sebagai tempat perawatan
                        kecantikan yang menyediakan Nail Art, Manicure,
                        Pedicure, dan Eyelash dengan suasana nyaman.
                    </p>
                </div>

            </section>

        </main>

        <footer class="footer">
            <p>© 2026 Nailé Beauty Studio. All Rights Reserved.</p>
        </footer>

    </div>

</div>

</body>
</html>
