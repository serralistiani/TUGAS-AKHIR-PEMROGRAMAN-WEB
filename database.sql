-- =====================================================
-- DATABASE NAILÉ BEAUTY STUDIO (Supabase / PostgreSQL)
-- Jalankan seluruh isi file ini di Supabase > SQL Editor
-- =====================================================

-- Hapus tabel versi lama (kalau ada) supaya bisa dijalankan ulang
drop table if exists pesanan cascade;
drop table if exists pelanggan cascade;
drop table if exists customers cascade;
drop table if exists layanan cascade;
drop table if exists admin cascade;

-- Tabel layanan yang ditawarkan studio
create table layanan (
  id         bigserial primary key,
  nama       text not null unique,
  deskripsi  text,
  harga      integer not null default 0,
  created_at timestamptz default now()
);

-- Tabel akun customer (dari halaman Register)
create table customers (
  id         bigserial primary key,
  nama       text not null,
  email      text not null unique,
  whatsapp   text not null,
  password   text not null,
  created_at timestamptz default now()
);

-- Tabel pesanan / booking milik customer
create table pesanan (
  id          bigserial primary key,
  customer_id bigint not null references customers(id) on delete cascade,
  layanan_id  bigint not null references layanan(id),
  nama        text not null,
  telepon     text not null,
  tanggal     date not null,
  jam         time not null,
  catatan     text,
  status      text not null default 'Pending'
              check (status in ('Pending', 'Dikonfirmasi', 'Selesai', 'Dibatalkan')),
  created_at  timestamptz default now(),
  -- layanan yang sama di tanggal & jam yang sama tidak bisa dibooking dua kali
  unique (layanan_id, tanggal, jam)
);

-- Tabel akun admin (password disimpan dalam bentuk hash, bukan teks asli)
create table admin (
  id            bigserial primary key,
  username      text not null unique,
  password_hash text not null
);

-- Mengunci akses dari API publik Supabase.
-- PHP tetap bisa membaca/menulis karena terhubung sebagai user "postgres".
alter table layanan   enable row level security;
alter table customers enable row level security;
alter table pesanan   enable row level security;
alter table admin     enable row level security;

-- Data awal layanan
insert into layanan (nama, deskripsi, harga) values
  ('Nail Art', 'Hiasan kuku dengan berbagai desain menarik.', 150000),
  ('Manicure', 'Perawatan kuku tangan agar sehat dan rapi.', 100000),
  ('Pedicure', 'Perawatan kuku kaki untuk kebersihan dan kenyamanan.', 120000),
  ('Eyelash',  'Perawatan dan pemasangan extension bulu mata.', 200000);

-- Akun admin awal -> username: admin | password: admin123
insert into admin (username, password_hash) values
  ('admin', '$2y$10$NcdGNzJGXIVuZ3OLguLdre454GEgyUjmhzRf5hFai5ptt2rTQ83Fm');
