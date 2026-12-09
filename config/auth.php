<?php
// Dipanggil di bagian paling atas setiap halaman admin.
// Kalau admin belum login, langsung diarahkan ke halaman login.
session_start();

if (empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
