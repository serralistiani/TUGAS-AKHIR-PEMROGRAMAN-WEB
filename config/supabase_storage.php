<?php
// Data Supabase Storage diisi di Vercel > Settings > Environment Variables
// (bukan ditulis di sini, supaya key tidak ikut ke GitHub)
if (!defined('SUPABASE_URL')) {
    define('SUPABASE_URL', rtrim(getenv('SUPABASE_URL') ?: '', '/'));
    define('SUPABASE_BUCKET', getenv('SUPABASE_BUCKET') ?: '');
    define('SUPABASE_STORAGE_KEY', getenv('SUPABASE_STORAGE_KEY') ?: '');
}
