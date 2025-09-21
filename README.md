BMKG Map CRUD (PHP Native)

1) Import SQL:
- Jalankan MySQL/MariaDB dan import file `bmkg_map.sql`:
  mysql -u root -p < bmkg_map.sql
  atau pakai phpMyAdmin / TablePlus

2) Edit `config.php` jika perlu (username/password DB).

3) Jalankan server PHP built-in:
   cd bmkg-map-crud-php
   php -S localhost:8000

4) Buka http://localhost:8000
- Kelola Stasiun: /stations/
- Kelola Gempa: /earthquakes/

Catatan keamanan:
- Ini demo. Tambahkan sanitasi input, validasi, CSRF token, dan autentikasi sebelum pakai di publik.
