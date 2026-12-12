<?php
require __DIR__ . '/config/database.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT tipe, data FROM galeri WHERE id = ?");
$stmt->execute([$id]);
$foto = $stmt->fetch();

if (!$foto) {
    http_response_code(404);
    exit('Foto tidak ditemukan.');
}

$data = is_resource($foto['data']) ? stream_get_contents($foto['data']) : $foto['data'];

header('Content-Type: ' . $foto['tipe']);
header('Content-Length: ' . strlen($data));
header('Cache-Control: public, max-age=86400');
echo $data;
