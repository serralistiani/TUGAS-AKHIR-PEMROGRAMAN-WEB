
<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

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
                    $folder = __DIR__ . '/../assets/images/profiles/';

                    $namaFile = 'profile_' . $id . '_' .
                        bin2hex(random_bytes(8)) . '.' . $jenis[$mime];

                    if (!move_uploaded_file(
                        $_FILES['foto_profil']['tmp_name'],
                        $folder . $namaFile
                    )) {
                        $error = "Foto gagal disimpan.";
                    } else {
                        $foto = $namaFile;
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

$fotoProfil = !empty($customer['foto_profil'])
    ? '../assets/images/profiles/' . rawurlencode($customer['foto_profil'])
    : '';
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

/* BACKGROUND KHUSUS MY PROFILE */
body:has(.profile-section) {
    background: #fff8f6 !important;
}

.profile-section {
    position: relative;
    width: 100%;
    max-width: none;
    min-height: 100vh;
    padding: 65px 25px 100px;
    box-sizing: border-box;

    background-image: url('../assets/images/profiles/profile-background.png');
background-size: 100% 100%;
background-position: center;
background-repeat: no-repeat;
}

body:has(.profile-section) .profile-section::before {
    width: 300px;
    height: 300px;
    top: 100px;
    right: -100px;
    border: 2px solid #ffffff70;
    box-shadow: 0 0 0 30px #ffffff25,
                0 0 0 60px #b8758615;
}

        .profile-card {
            max-width: 550px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border: 1px solid #f3dde3;
            border-radius: 20px;
            box-shadow: 0 5px 18px rgba(117, 67, 77, 0.07);
        }

        .profile-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fbe8ed;
            color: #b87586;
            border-radius: 50%;
            font-size: 30px;
        }

        .profile-info {
            padding: 15px 0;
            border-bottom: 1px solid #f3dde3;
        }

        .profile-info label {
            display: block;
            font-size: 12px;
            color: #94616c;
        }

        .profile-info p {
            margin-top: 5px;
            color: #75434d;
            font-weight: 500;
        }

.profile-dropdown {
    position: relative;
}

.profile-btn {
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

.profile-btn:hover {
    background: #f3d4dd;
}

.profile-content {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    min-width: 160px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 18px #00000018;
    padding: 8px;
    z-index: 100;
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

.edit-profile-form {
    margin-top: 25px;
}

.edit-profile-form label {
    display: block;
    margin: 12px 0 6px;
    font-size: 13px;
    color: #75434d;
}

.edit-profile-form input {
    width: 100%;
    padding: 12px;
    border: 1px solid #f3dde3;
    border-radius: 10px;
    font-family: inherit;
    box-sizing: border-box;
}

.edit-profile-form button {
    width: 100%;
    margin-top: 20px;
    padding: 13px;
    border: none;
    border-radius: 25px;
    background: #c9788d;
    color: white;
    font-family: inherit;
    cursor: pointer;
}

.edit-profile-form button:hover {
    background: #ad5e75;
}

.profile-section


.profile-card {
    max-width: 650px;
    margin: 30px auto;
    padding: 35px;
    background: rgba(255,255,255,.94);
    border: 1px solid rgba(255,255,255,.9);
    border-radius: 24px;
    box-shadow: 0 15px 45px rgba(145,85,105,.10);
    backdrop-filter: blur(10px);
}


.profile-header {
    text-align: center;
    padding-bottom: 25px;
    border-bottom: 1px solid #f3e3e7;
}

.profile-photo {
    width: 115px;
    height: 115px;
    margin: auto;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fbe8ed;
    color: #b87586;
    font-size: 42px;
    border: 4px solid #f5dce3;
}

.profile-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-header h3 {
    color: #70434d;
    margin: 15px 0 5px;
    font-family: 'Playfair Display', serif;
}

.profile-header p,
.profile-header span {
    color: #a77c83;
    font-size: 13px;
}

.profile-details {
    padding: 20px 0;
}

.profile-info {
    padding: 12px 0;
    border-bottom: 1px solid #f7edef;
}

.profile-info label {
    color: #ad7b86;
    font-size: 12px;
}

.profile-info p {
    color: #70434d;
    margin: 6px 0 0;
}

.edit-profile-btn,
.save-btn {
    border: none;
    background: #b87586;
    color: white;
    padding: 12px 22px;
    border-radius: 25px;
    cursor: pointer;
}

.edit-profile-btn {
    width: 100%;
}

.edit-profile-btn:hover,
.save-btn:hover {
    background: #a35f72;
}

.edit-profile-form {
    display: none;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #f3e3e7;
}

.edit-profile-form.show {
    display: block;
}

.edit-profile-form h3 {
    color: #70434d;
    font-family: 'Playfair Display', serif;
}

.edit-profile-form label {
    display: block;
    margin: 15px 0 7px;
    color: #75434d;
    font-size: 13px;
}

.edit-profile-form input {
    width: 100%;
    padding: 12px;
    border: 1px solid #f0dce2;
    border-radius: 10px;
    box-sizing: border-box;
    font-family: inherit;
}

.edit-profile-form small {
    color: #a77c83;
    font-size: 11px;
}

.profile-actions {
    display: flex;
    gap: 10px;
    margin-top: 22px;
}

.profile-actions button {
    flex: 1;
    padding: 12px;
    border-radius: 25px;
    cursor: pointer;
}

.cancel-btn {
    border: 1px solid #d9a9b5;
    background: white;
    color: #a35f72;
}

.profile-message,
.profile-error {
    text-align: center;
    font-size: 13px;
}

.profile-message { color: #47845e; }
.profile-error { color: #c04455; }


.profile-photo {
    position: relative;
    cursor: pointer;
}

.camera-icon {
    position: absolute;
    bottom: 3px;
    right: 3px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #b87586;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid white;
    font-size: 16px;
    z-index: 2;
}
.profile-photo:hover .camera-icon {
    background: #a35f72;
}

.photo-hint {
    color: #a77c83;
    font-size: 12px;
    margin: 12px 0 5px;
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
