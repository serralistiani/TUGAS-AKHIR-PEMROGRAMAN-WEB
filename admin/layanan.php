
<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/database.php';

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    $nama = trim($_POST['nama'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    try {
        if ($aksi == 'tambah' && $nama && $harga > 0) {
            $stmt = $pdo->prepare(
                "INSERT INTO layanan (nama, harga, deskripsi) VALUES (?, ?, ?)"
            );
            $stmt->execute([$nama, $harga, $deskripsi]);

        } elseif ($aksi == 'edit' && $id > 0 && $nama && $harga > 0) {
            $stmt = $pdo->prepare(
                "UPDATE layanan SET nama = ?, harga = ?, deskripsi = ? WHERE id = ?"
            );
            $stmt->execute([$nama, $harga, $deskripsi, $id]);

        } elseif ($aksi == 'hapus' && $id > 0) {
            $stmt = $pdo->prepare("DELETE FROM layanan WHERE id = ?");
            $stmt->execute([$id]);

        } else {
            $pesan = "Data layanan belum lengkap.";
        }

        if (!$pesan) {
            header('Location: layanan.php');
            exit;
        }

    } catch (PDOException $e) {
        $pesan = $aksi == 'hapus'
            ? "Layanan tidak dapat dihapus karena masih digunakan."
            : "Nama layanan sudah digunakan atau terjadi kesalahan.";
    }
}

$layanan = $pdo->query("SELECT * FROM layanan ORDER BY id")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan | Nailé Beauty Studio</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Poppins, sans-serif;
            background: #fff9f6;
            color: #70404d;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            background: #70404d;
            padding: 25px 18px;
            color: white;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #98717b;
        }

        .brand h2 {
            font: 600 28px 'Playfair Display';
        }

        .brand p {
            font-size: 10px;
            letter-spacing: 3px;
            color: #f4cbd5;
        }

        .menu-title {
            font-size: 10px;
            color: #e9bac7;
            margin: 25px 10px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 7px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
        }

        .sidebar a i {
            width: 18px;
            height: 18px;
        }

        .sidebar a:hover,
        .sidebar .active {
            background: #c8758c;
        }

        .logout {
            margin-top: 10px;
            background: #815665;
        }

        /* MAIN */
        .main {
            margin-left: 230px;
            padding: 30px;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        .topbar {
            margin-bottom: 25px;
        }

        .topbar p {
            font-size: 12px;
            color: #a58a90;
            margin-top: 6px;
        }

        /* CONTENT */
        .content {
            background: white;
            padding: 25px;
            border-radius: 18px;
            border: 1px solid #f8e8ec;
            box-shadow: 0 4px 15px #70404d0d;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .content-header h2 {
            font-size: 20px;
        }

        button {
            font-family: Poppins, sans-serif;
            cursor: pointer;
        }

        .btn-add, .btn-save {
            background: #c8758c;
            color: white;
            border: none;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 12px;
        }

        .btn-add:hover, .btn-save:hover {
            background: #a95770;
        }

        /* FORM */
        .form-layanan {
            display: none;
            background: #fff7f9;
            padding: 20px;
            border: 1px solid #f5dce3;
            border-radius: 13px;
            margin-bottom: 22px;
        }

        .form-layanan h3 {
            margin-bottom: 15px;
            font-size: 18px;
        }

        .form-layanan input {
            width: 100%;
            padding: 11px;
            margin-bottom: 12px;
            border: 1px solid #e5c1cb;
            border-radius: 8px;
            font-family: Poppins;
            font-size: 12px;
            outline: none;
        }

        .form-layanan input:focus {
            border-color: #c8758c;
        }

        .pesan {
            background: #fde5e9;
            color: #a34e61;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 12px;
        }

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            background: #70404d;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 500;
        }

        th:first-child {
            border-radius: 10px 0 0 0;
        }

        th:last-child {
            border-radius: 0 10px 0 0;
        }

        td {
            padding: 16px 15px;
            border-bottom: 1px solid #f5e8eb;
        }

        tr:hover td {
            background: #fff7f9;
        }

        .harga {
            color: #b45e78;
            font-weight: 600;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #a58a90;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #b58d96;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar a {
                display: inline-flex;
                padding: 9px;
            }

            .main {
                margin: 0;
                padding: 18px;
            }

            .content {
                padding: 15px;
            }

            .content-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

/* TOMBOL AKSI */

.actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.btn-edit, .btn-delete {
    width: 32px;
    height: 32px;
    padding: 7px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-edit {
    background: #fff0d9;
    color: #a47738;
}

.btn-delete {
    background: #fde5e9;
    color: #b34f67;
}

.btn-edit i, .btn-delete i {
    width: 16px;
    height: 16px;
}


.btn-cancel {
    background: #eadde0;
    color: #70404d;
    border: none;
    padding: 11px 16px;
    border-radius: 9px;
    cursor: pointer;
    font-family: Poppins;
}
.form-buttons {
    display: flex;
    gap: 10px;
    margin-top: 5px;
}

.btn-save, .btn-cancel {
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-family: Poppins;
    font-size: 12px;
    cursor: pointer;
}

.btn-save {
    background: #c8758c;
    color: white;
}

.btn-save:hover {
    background: #a95770;
}

.btn-cancel {
    background: #f3e5e9;
    color: #70404d;
}

    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <h2>Nailé.</h2>
            <p>BEAUTY STUDIO</p>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="dashboard.php">
            <i data-lucide="layout-dashboard"></i> Dashboard
        </a>

        <a href="pesanan.php">
            <i data-lucide="calendar-check"></i> Pesanan
        </a>

        <a href="layanan.php" class="active">
            <i data-lucide="sparkles"></i> Layanan
        </a>

        <a href="gallery.php">
            <i data-lucide="images"></i> Gallery
        </a>

        <a href="pelanggan.php">
            <i data-lucide="users"></i> Pelanggan
        </a>

        <a href="laporan.php">
            <i data-lucide="chart-no-axes-combined"></i> Laporan
        </a>

        <p class="menu-title">AKUN</p>

        <a href="logout.php" class="logout">
            <i data-lucide="log-out"></i> Logout
        </a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">
            <h1>Daftar Layanan</h1>
            <p>Kelola layanan dan harga Nailé Beauty Studio.</p>
        </header>

        <section class="content">

            <div class="content-header">
                <h2>Daftar Layanan ♡</h2>

                <button type="button" class="btn-add" onclick="toggleForm()">
                    <i data-lucide="plus" style="width:15px;height:15px;vertical-align:middle"></i>
                    Tambah Layanan
                </button>
            </div>

            <?php if ($pesan): ?>
                <div class="pesan">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <!-- FORM TAMBAH -->
            <form method="POST" class="form-layanan" id="formLayanan">
            <input type="hidden" name="aksi" value="tambah">

                <h3>Tambah Layanan Baru</h3>

                <input type="text" name="nama" placeholder="Nama layanan" required>

                <input type="number" name="harga" placeholder="Harga layanan (contoh: 150000)" min="1" required>

                <input type="text" name="deskripsi" placeholder="Deskripsi singkat layanan">

                <input type="hidden" name="aksi" value="tambah">

<div class="form-buttons">
    <button type="submit" class="btn-save">
        <i data-lucide="check"></i> Simpan Layanan
    </button>

    <button type="button" class="btn-cancel" onclick="toggleForm()">
        Batal
    </button>
</div>

            </form>


<!-- FORM EDIT -->
<form method="POST" class="form-layanan" id="formEdit">

    <h3>Edit Layanan</h3>

    <input type="hidden" name="aksi" value="edit">
    <input type="hidden" name="id" id="editId">

    <input type="text" name="nama" id="editNama"
           placeholder="Nama layanan" required>

    <input type="number" name="harga" id="editHarga"
           placeholder="Harga layanan" min="1" required>

    <input type="text" name="deskripsi" id="editDeskripsi"
           placeholder="Deskripsi layanan">

    <button type="submit" class="btn-save">Simpan Perubahan</button>

    <button type="button" class="btn-cancel" onclick="tutupEdit()">
        Batal
    </button>

</form>


            <!-- TABEL LAYANAN -->
            <div class="table-wrapper">

                <table>
 <thead>
    <tr>
        <th>No</th>
        <th>Nama Layanan</th>
        <th>Deskripsi</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>
</thead>

                    <tbody>

                       
<?php foreach ($layanan as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>

        <td><?= htmlspecialchars($row['nama']) ?></td>

        <td><?= htmlspecialchars($row['deskripsi'] ?? '') ?></td>

        <td class="harga">
            Rp<?= number_format($row['harga'], 0, ',', '.') ?>
        </td>

        <td>
            <div class="actions">

                <button type="button" class="btn-edit"
                    onclick="editLayanan(
                        <?= (int) $row['id'] ?>,
                        <?= htmlspecialchars(json_encode($row['nama']), ENT_QUOTES) ?>,
                        <?= (int) $row['harga'] ?>,
                        <?= htmlspecialchars(json_encode($row['deskripsi'] ?? ''), ENT_QUOTES) ?>
                    )">
                    <i data-lucide="pencil"></i>
                </button>

                <form method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

                    <button type="submit" class="btn-delete">
                        <i data-lucide="trash-2"></i>
                    </button>

                </form>

            </div>
        </td>
    </tr>
<?php endforeach; ?>

</tbody>
</table>

 </div>
 </section>
<footer>
            © 2026 Nailé Beauty Studio. All Rights Reserved.
        </footer>

    </main>

<script>
    lucide.createIcons();

    function toggleForm() {
        const form = document.getElementById('formLayanan');
        form.style.display = form.style.display === 'block' ? 'none' : 'block';

        document.getElementById('formEdit').style.display = 'none';
    }

    function editLayanan(id, nama, harga, deskripsi) {
        document.getElementById('formLayanan').style.display = 'none';
        document.getElementById('formEdit').style.display = 'block';

        document.getElementById('editId').value = id;
        document.getElementById('editNama').value = nama;
        document.getElementById('editHarga').value = harga;
        document.getElementById('editDeskripsi').value = deskripsi;

        document.getElementById('formEdit').scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function tutupEdit() {
        document.getElementById('formEdit').style.display = 'none';
    }
</script>

</body>
</html>
