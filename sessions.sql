-- Jalankan SEKALI di Supabase > SQL Editor (aman, tidak menghapus data lain).
-- Tempat menyimpan data login, karena server Vercel tidak bisa menyimpan file session.
create table if not exists php_sessions (
  id         text primary key,
  data       text not null default '',
  expires_at timestamptz not null
);
alter table php_sessions enable row level security;
