
<?php

require_once __DIR__ . '/supabase_storage.php';

function uploadCustomDesign($file, $folder = 'requests')
{
    // Memastikan file tersedia dan berhasil diunggah
    if (
        !isset($file['tmp_name']) ||
        !isset($file['error']) ||
        $file['error'] !== UPLOAD_ERR_OK ||
        !is_uploaded_file($file['tmp_name'])
    ) {
        throw new Exception('Foto gagal diunggah. Silakan pilih foto kembali.');
    }

    // Maksimal ukuran foto 5 MB
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Ukuran foto maksimal 5 MB.');
    }

    // Memeriksa format foto
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $mime = mime_content_type($file['tmp_name']);

    if (!isset($allowedTypes[$mime])) {
        throw new Exception('Format foto harus JPG, PNG, atau WebP.');
    }

    // Membuat nama file acak
    $extension = $allowedTypes[$mime];
    $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
   $filePath = trim($folder, '/') . '/' . $fileName;

    // Alamat upload Supabase Storage
    $url = SUPABASE_URL . '/storage/v1/object/'
         . SUPABASE_BUCKET . '/' . $filePath;

    $curl = curl_init($url);

    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => file_get_contents($file['tmp_name']),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . SUPABASE_STORAGE_KEY,
            'apikey: ' . SUPABASE_STORAGE_KEY,
            'Content-Type: ' . $mime,
            'x-upsert: false'
        ]
    ]);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);

    curl_close($curl);

    // Memeriksa hasil upload
    if (
        $response === false ||
        !in_array($httpCode, [200, 201])
    ) {
        throw new Exception(
            'Upload foto gagal. ' . ($error ?: $response)
        );
    }

    // Mengembalikan lokasi file untuk disimpan ke database
    return $filePath;
}

function getCustomDesignUrl($filePath)
{
    if (empty($filePath)) {
        return null;
    }

    // Data lama yang dulu disimpan di folder assets/ (bukan di Supabase Storage)
    if (strpos($filePath, 'assets/') === 0) {
        return '../' . $filePath;
    }

    $url = SUPABASE_URL . '/storage/v1/object/sign/'
         . SUPABASE_BUCKET . '/'
         . implode('/', array_map('rawurlencode', explode('/', $filePath)));

    $curl = curl_init($url);

    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode([
            'expiresIn' => 3600
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . SUPABASE_STORAGE_KEY,
            'apikey: ' . SUPABASE_STORAGE_KEY,
            'Content-Type: application/json'
        ]
    ]);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($response === false || $httpCode !== 200) {
        return null;
    }

    $data = json_decode($response, true);

    if (empty($data['signedURL'])) {
        return null;
    }

    $signedURL = $data['signedURL'];

    if (strpos($signedURL, 'http') === 0) {
        return $signedURL;
    }

    return SUPABASE_URL . '/storage/v1' . $signedURL;
}
