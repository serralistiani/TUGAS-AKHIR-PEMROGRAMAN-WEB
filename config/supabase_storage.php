<?php
// Di laptop (XAMPP): kalau ada config/supabase_storage.local.php, file itu yang dipakai.
// Di Vercel: data diisi di Settings > Environment Variables
if (is_file(__DIR__ . '/supabase_storage.local.php')) {
    require_once __DIR__ . '/supabase_storage.local.php';
}

if (!defined('SUPABASE_URL')) {
    define('SUPABASE_URL', rtrim(getenv('SUPABASE_URL') ?: '', '/'));
}
if (!defined('SUPABASE_BUCKET')) {
    define('SUPABASE_BUCKET', getenv('SUPABASE_BUCKET') ?: '');
}
if (!defined('SUPABASE_STORAGE_KEY')) {
    define('SUPABASE_STORAGE_KEY', getenv('SUPABASE_STORAGE_KEY') ?: '');
}
