
<?php
session_start();

// Menghapus session Customer
unset($_SESSION['customer_id']);
unset($_SESSION['customer_name']);
unset($_SESSION['customer_email']);

// Memperbarui ID session
session_regenerate_id(true);

// Kembali ke halaman pilihan login
header("Location: ../index.php");
exit;
?>
