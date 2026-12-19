
<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/storage_helper.php';

$id = $_SESSION['customer_id'];
$pesan = "";
$error = "";

$stmt = $pdo->prepare("
    SELECT id, nama, email, whatsapp, foto_profil
    FROM customers
    WHERE id = ?
");
$stmt->execute([$id]);
$customer = $stmt->fetch();

if (!$customer) {
    exit("Data customer tidak ditemukan.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama'] ?? "");
    $whatsapp = trim($_POST['whatsapp'] ?? "");
    $foto = $customer['foto_profil'];

    if ($nama === "" || $whatsapp === "") {
        $error = "Nama dan WhatsApp wajib diisi.";
    } else {
        if (isset($_FILES['foto_profil']) &&
            $_FILES['foto_profil']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['foto_profil']['error'] !== UPLOAD_ERR_OK) {
                $error = "Foto gagal diunggah.";
            } elseif ($_FILES['foto_profil']['size'] > 2 * 1024 * 1024) {
                $error = "Ukuran foto maksimal 2 MB.";
            } else {
                $mime = (new finfo(FILEINFO_MIME_TYPE))
                    ->file($_FILES['foto_profil']['tmp_name']);

                $jenis = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($jenis[$mime])) {
                    $error = "Foto harus JPG, PNG, atau WEBP.";
                } else {
                    // Simpan foto profil ke Supabase Storage (folder profiles)
                    try {
                        $foto = uploadCustomDesign($_FILES['foto_profil'], 'profiles');
                    } catch (Exception $e) {
                        error_log($e->getMessage());
                        $error = "Foto gagal disimpan.";
                    }
                }
            }
        }

        if ($error === "") {
            $stmt = $pdo->prepare("
                UPDATE customers
                SET nama = ?, whatsapp = ?, foto_profil = ?
                WHERE id = ?
            ");
            $stmt->execute([$nama, $whatsapp, $foto, $id]);

            $_SESSION['customer_name'] = $nama;
            $_SESSION['customer_whatsapp'] = $whatsapp;

            header("Location: my_profile.php?sukses=1");
            exit;
        }

        $customer['nama'] = $nama;
        $customer['whatsapp'] = $whatsapp;
    }
}

if (isset($_GET['sukses'])) {
    $pesan = "Profil berhasil diperbarui!";
}

$fotoProfil = '';
if (!empty($customer['foto_profil'])) {
    if (strpos($customer['foto_profil'], '/') === false) {
        // Foto lama yang dulu disimpan di folder assets/images/profiles
        $fotoProfil = '../assets/images/profiles/' . rawurlencode($customer['foto_profil']);
    } else {
        // Foto baru di Supabase Storage
        $fotoProfil = getCustomDesignUrl($customer['foto_profil']) ?: '';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | Nailé Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/home.css?v=6">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

/* =================================
   MY PROFILE - NAILE BEAUTY STUDIO
================================= */

* {
    box-sizing: border-box;
}

body:has(.profile-section) {
    margin: 0;
    padding: 24px;
    background: #fff4f6;
    font-family: 'Poppins', sans-serif;
}

/* NAVBAR */
body:has(.profile-section) .booking-navbar {
    width: 100%;
    min-height: 132px;
    margin: 0 auto;
    padding: 15px 5.5%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff9fa;
    border-radius: 25px 25px 0 0;
    position: relative;
    z-index: 5;
}

body:has(.profile-section) .booking-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #70434d;
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 30px;
    line-height: 1.05;
    text-decoration: none;
}

body:has(.profile-section) .booking-logo img {
    width: 45px;
    height: 52px;
    object-fit: contain;
}

body:has(.profile-section) .booking-menu {
    display: flex;
    align-items: center;
    gap: 25px;
}

body:has(.profile-section) .booking-menu > a:not(.logout-btn) {
    color: #70434d;
    font-size: 14px;
    text-decoration: none;
}

body:has(.profile-section) .booking-menu > a:hover {
    color: #c97891;
}

body:has(.profile-section) .profile-dropdown {
    position: relative;
}

body:has(.profile-section) .profile-btn {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fbe8ed;
    color: #b87586;
    font-size: 20px;
    text-decoration: none;
}

.profile-content {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    min-width: 160px;
    padding: 8px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 18px #00000018;
    z-index: 10;
}

.profile-content a {
    display: block;
    padding: 11px 14px;
    color: #70434d;
    text-decoration: none;
    border-radius: 8px;
}

.profile-content a:hover {
    background: #fbe8ed;
}

.profile-dropdown:hover .profile-content {
    display: block;
}

body:has(.profile-section) .booking-menu .logout-btn {
    min-width: 115px;
    padding: 13px 22px;
    border-radius: 30px;
    background: #c97891;
    color: white;
    font-size: 14px;
    text-align: center;
    text-decoration: none;
}

/* =================================
   BACKGROUND BERGELOMBANG
================================= */

.profile-section {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    width: 100%;
    min-height: 100vh;
    padding: 65px 25px 100px;
    background: linear-gradient(135deg, #fff0f3, #f9dfe7, #fff5f6);
    border-radius: 0 0 25px 25px;
}

/* Gelombang atas */
.profile-section::before {
    content: "";
    position: absolute;
    z-index: -1;
    top: -100px;
    left: -5%;
    width: 110%;
    height: 280px;
    background: linear-gradient(120deg, #fffafa, #f8dce5);
    border-radius: 0 0 48% 52% / 0 0 35% 45%;
    transform: rotate(-2deg);
}

/* Gelombang bawah */
.profile-section::after {
    content: "";
    position: absolute;
    z-index: -1;
    bottom: -200px;
    left: -5%;
    width: 110%;
    height: 320px;
    background: linear-gradient(120deg, #fff5f7, #f4cbd9);
    border-radius: 50% 50% 0 0 / 35% 40% 0 0;
    transform: rotate(2deg);
}

/* JUDUL */
.gallery-heading {
    position: relative;
    z-index: 1;
    text-align: center;
    margin: 10px auto 35px;
}

.gallery-heading h2 {
    color: #70434d;
    font-family: 'Playfair Display', serif;
    font-size: 38px;
    font-weight: 600;
    margin-bottom: 10px;
}

.gallery-heading p {
    color: #94616c;
    font-size: 14px;
}

/* KARTU PROFIL */
.profile-card {
    position: relative;
    z-index: 1;
    max-width: 650px;
    margin: 0 auto;
    padding: 38px;
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid #f3dde3;
    border-radius: 28px;
    box-shadow: 0 12px 35px rgba(145, 85, 105, 0.10);
}

/* FOTO PROFIL */
.profile-header {
    text-align: center;
    padding-bottom: 25px;
    border-bottom: 1px solid #f3e3e7;
}

.profile-photo {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 50%;
    background: #fbe8ed;
    color: #b87586;
    font-size: 42px;
    border: 4px solid #f5dce3;
    cursor: pointer;
}

.profile-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.camera-icon {
    position: absolute;
    right: 3px;
    bottom: 3px;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid white;
    border-radius: 50%;
    background: #b87586;
    color: white;
    font-size: 15px;
}

.profile-header h3 {
    margin: 16px 0 5px;
    color: #70434d;
    font-family: 'Playfair Display', serif;
    font-size: 23px;
}

.profile-header p,
.profile-header span {
    color: #94616c;
    font-size: 13px;
}

/* INFORMASI PROFIL */
.profile-details {
    padding: 20px 0;
}

.profile-info {
    padding: 14px 5px;
    border-bottom: 1px solid #f7edef;
}

.profile-info label {
    display: block;
    color: #ad7b86;
    font-size: 12px;
}

.profile-info p {
    margin-top: 6px;
    color: #70434d;
    font-size: 14px;
    font-weight: 500;
}

/* TOMBOL */
.edit-profile-btn,
.save-btn {
    padding: 13px 22px;
    border: none;
    border-radius: 25px;
    background: #c97891;
    color: white;
    font-family: inherit;
    cursor: pointer;
    transition: 0.3s;
}

.edit-profile-btn {
    width: 100%;
}

.edit-profile-btn:hover,
.save-btn:hover {
    background: #ad5e75;
    transform: translateY(-2px);
}

/* FORM EDIT */
.edit-profile-form {
    display: none;
    margin-top: 25px;
    padding-top: 25px;
    border-top: 1px solid #f3e3e7;
}

.edit-profile-form.show {
    display: block;
}

.edit-profile-form h3 {
    margin-bottom: 15px;
    color: #70434d;
    font-family: 'Playfair Display', serif;
}

.edit-profile-form label {
    display: block;
    margin: 15px 0 7px;
    color: #75434d;
    font-size: 13px;
}

.edit-profile-form input:not([type="file"]) {
    width: 100%;
    padding: 13px;
    border: 1px solid #f0dce2;
    border-radius: 11px;
    color: #70434d;
    font-family: inherit;
    outline: none;
}

.edit-profile-form input:focus {
    border-color: #c97891;
    box-shadow: 0 0 0 3px #fbe8ed;
}

.edit-profile-form input:disabled {
    background: #fff5f6;
    color: #a77c83;
}

.edit-profile-form small,
.photo-hint {
    color: #a77c83;
    font-size: 11px;
}

.photo-hint {
    margin: 12px 0 5px;
    text-align: center;
    font-size: 12px;
}

.profile-actions {
    display: flex;
    gap: 12px;
    margin-top: 23px;
}

.profile-actions button {
    flex: 1;
    padding: 13px;
    border-radius: 25px;
    font-family: inherit;
    cursor: pointer;
}

.cancel-btn {
    border: 1px solid #d9a9b5;
    background: white;
    color: #a35f72;
}

.cancel-btn:hover {
    background: #fff1f4;
}

/* PESAN */
.profile-message,
.profile-error {
    margin: 12px 0;
    text-align: center;
    font-size: 13px;
}

.profile-message {
    color: #47845e;
}

.profile-error {
    color: #c04455;
}

/* RESPONSIVE */
@media (max-width: 1000px) {
    body:has(.profile-section) .booking-navbar {
        height: auto;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    body:has(.profile-section) .booking-menu {
        flex-wrap: wrap;
        justify-content: center;
        gap: 18px;
    }
}

@media (max-width: 600px) {
    body:has(.profile-section) {
        padding: 10px;
    }

    .profile-section {
        padding: 45px 15px 70px;
    }

    .profile-card {
        padding: 25px 20px;
    }

    .gallery-heading h2 {
        font-size: 30px;
    }

    .profile-actions {
        flex-direction: column;
    }
}
</style>
</head>

<body>


<nav class="booking-navbar">
    <a href="dashboard.php" class="booking-logo">
        <img src="../assets/images/about/nailé-ribbon.png"
             alt="Nailé Bow" class="logo-bow">
        <span>Nailé<br>Beauty Studio</span>
    </a>

    <div class="booking-menu">
        <a href="dashboard.php">Home</a>
        <a href="services.php">Services</a>
        <a href="gallery.php">Gallery</a>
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

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</nav>

<section class="naile-services profile-section">

    <div class="naile-section-heading">
    <h2>My Profile</h2>
    <p>Manage your personal information.</p>
</div>

    <div class="profile-card">

        <div class="profile-header">
<label class="profile-photo" for="fotoProfilInput">
    <?php if ($fotoProfil): ?>
        <img id="previewFoto"
             src="<?= htmlspecialchars($fotoProfil) ?>"
             alt="Profile Photo">
    <?php else: ?>
        <img id="previewFoto" src="" alt="Profile Photo" style="display:none;">
        <i id="iconProfil" class="fa-regular fa-user"></i>
    <?php endif; ?>

   <span class="camera-icon">📷</span>
</label>


            <h3><?= htmlspecialchars($customer['nama']) ?></h3>
            <p>Nailé Beauty Member</p>
            <span>Customer ID: #<?= htmlspecialchars($customer['id']) ?></span>
        </div>

        <div class="profile-details">
            <div class="profile-info">
                <label>Full Name</label>
                <p><?= htmlspecialchars($customer['nama']) ?></p>
            </div>

            <div class="profile-info">
                <label>Email Address</label>
                <p><?= htmlspecialchars($customer['email']) ?></p>
            </div>

            <div class="profile-info">
                <label>WhatsApp Number</label>
                <p><?= htmlspecialchars($customer['whatsapp']) ?></p>
            </div>
        </div>

        <?php if ($pesan): ?>
            <p class="profile-message"><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="profile-error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <button type="button" class="edit-profile-btn"
                onclick="document.getElementById('editProfile').classList.toggle('show')">
            <i class="fa-regular fa-pen-to-square"></i>
            Edit Profile
        </button>

        <form method="POST" enctype="multipart/form-data"
              class="edit-profile-form" id="editProfile">

            <h3>Edit Personal Information</h3>

            
<input type="file" name="foto_profil"
       id="fotoProfilInput"
       accept="image/jpeg,image/png,image/webp"
       hidden>

<p class="photo-hint">
    Klik foto profil untuk mengganti gambar.
</p>
<small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>


            <label>Full Name</label>
            <input type="text" name="nama"
                   value="<?= htmlspecialchars($customer['nama']) ?>" required>

            <label>WhatsApp Number</label>
            <input type="text" name="whatsapp"
                   value="<?= htmlspecialchars($customer['whatsapp']) ?>" required>

            <label>Email Address</label>
            <input type="email"
                   value="<?= htmlspecialchars($customer['email']) ?>" disabled>

            <div class="profile-actions">
                <button type="button" class="cancel-btn"
                        onclick="document.getElementById('editProfile').classList.remove('show')">
                    Cancel
                </button>

                <button type="submit" class="save-btn">
                    Save Changes
                </button>
            </div>
        </form>

    </div>
</section>

<script>
const inputFoto = document.getElementById('fotoProfilInput');
const previewFoto = document.getElementById('previewFoto');
const iconProfil = document.getElementById('iconProfil');

inputFoto.addEventListener('change', function () {
    const file = this.files[0];

    if (!file) return;

    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        alert('Pilih foto JPG, PNG, atau WEBP!');
        this.value = '';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB!');
        this.value = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function (e) {
        previewFoto.src = e.target.result;
        previewFoto.style.display = 'block';

        if (iconProfil) {
            iconProfil.style.display = 'none';
        }
    };

    reader.readAsDataURL(file);
});
</script>

</body>
</html>
