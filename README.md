# Smart Traffic Finder - CodeIgniter 3

Proyek ini sudah dirapikan menjadi struktur CodeIgniter 3:

- `application/` berisi controller, model, view, config, dan core extension.
- `system/` berisi framework CodeIgniter 3.
- `uploads/` berisi file upload laporan.
- `smart_traffic.sql` adalah satu-satunya file setup dan pembaruan database.
- `legacy/` berisi file PHP procedural lama sebagai arsip.

## Cara Menjalankan di XAMPP

1. Letakkan folder ini di `htdocs/TUBES`.
2. Buat/pilih database `smart_traffic`, lalu import `smart_traffic.sql` lewat phpMyAdmin atau MySQL CLI.
3. Pastikan database di `application/config/database.php` bernama `smart_traffic`.
4. Buka `http://localhost/TUBES/`.

## Login Default

- Admin: `admin@smarttraffic.id` / `admin123`
- Dishub: `dishub@smarttraffic.id` / `admin123`

Login admin, Dishub, dan user memakai halaman login yang sama. Sistem akan mengarahkan dashboard berdasarkan role akun.

## Route Utama

- Login: `Auth/login`
- Register: `Auth/register`
- Dashboard: `Dashboard`
- Laporan: `Laporan`
- Chat: `Chat`
- Profil: `Profil`
- Pengaturan: `Pengaturan`
- Dashboard Admin: `Admin`
- Dashboard Dishub: `Dishub`
- Notifikasi User: `Notifications`

## Alur Pengecekan Dishub

1. User mengirim laporan.
2. Admin memverifikasi laporan user.
3. Dishub melihat laporan terverifikasi yang belum aman dan mengirim foto hasil pengecekan.
4. Admin memverifikasi hasil pengecekan Dishub.
5. Kondisi laporan berubah menjadi aman dan user pelapor menerima notifikasi.

URL lama seperti `Hlogin.php`, `beranda.php`, dan `detail_laporan.php?id=...` diarahkan ke route CI3 melalui controller `Legacy`.
