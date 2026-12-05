-- Jalankan SQL ini di Supabase -> SQL Editor -> New Query

-- 1. Tabel Paket WiFi (mengatur harga & durasi yang tampil di user)
create table if not exists public.packages (
  id bigserial primary key,
  name text not null,
  duration_label text not null,
  minutes integer not null default 60,
  price integer not null,
  speed_label text default 'Kecepatan s/d 10 Mbps',
  devices_label text default '1 Perangkat',
  tone text default 'sun',
  is_popular boolean default false,
  active boolean default true,
  sort_order integer default 0,
  created_at timestamptz default now()
);

-- 2. Tabel Stok Kode Voucher
create table if not exists public.vouchers (
  id bigserial primary key,
  code text not null unique,
  package_price integer not null,
  package_name text default '',
  status text not null default 'available' check (status in ('available', 'used')),
  used_at timestamptz,
  created_at timestamptz default now()
);

-- 3. Tabel Riwayat Penjualan & Bukti Pembayaran
create table if not exists public.transactions (
  id bigserial primary key,
  package_name text not null,
  amount integer not null,
  voucher_code text not null,
  ip_address text default '',
  mac_address text default '',
  proof_url text default '',
  created_at timestamptz default now()
);

-- 4. Aktifkan RLS & izinkan akses via Anon Key (untuk portal hotspot & admin)
alter table public.packages enable row level security;
alter table public.vouchers enable row level security;
alter table public.transactions enable row level security;

drop policy if exists "Allow all packages" on public.packages;
create policy "Allow all packages" on public.packages for all using (true) with check (true);

drop policy if exists "Allow all vouchers" on public.vouchers;
create policy "Allow all vouchers" on public.vouchers for all using (true) with check (true);

drop policy if exists "Allow all transactions" on public.transactions;
create policy "Allow all transactions" on public.transactions for all using (true) with check (true);

-- 5. Storage Bucket untuk foto/SS bukti pembayaran
insert into storage.buckets (id, name, public)
values ('payment-proofs', 'payment-proofs', true)
on conflict (id) do nothing;

drop policy if exists "Public read proofs" on storage.objects;
create policy "Public read proofs" on storage.objects
for select using (bucket_id = 'payment-proofs');

drop policy if exists "Public upload proofs" on storage.objects;
create policy "Public upload proofs" on storage.objects
for insert with check (bucket_id = 'payment-proofs');

-- 6. Data Paket Awal (bisa diubah kapan saja lewat admin.html)
insert into public.packages (name, duration_label, minutes, price, speed_label, devices_label, tone, is_popular, sort_order)
values
  ('Nongkrong', '1 Jam', 60, 2000, 'Kecepatan s/d 10 Mbps', '1 Perangkat', 'sun', false, 1),
  ('Ngegame', '3 Jam', 180, 5000, 'Kecepatan s/d 20 Mbps', 'Ping Stabil & Lancar', 'pink', false, 2),
  ('Maraton', '1 Hari', 1440, 10000, 'Kecepatan s/d 20 Mbps', '2 Perangkat', 'lime', true, 3),
  ('Anak Kos', '7 Hari', 10080, 50000, 'Kecepatan s/d 30 Mbps', '3 Perangkat', 'blue', false, 4);
