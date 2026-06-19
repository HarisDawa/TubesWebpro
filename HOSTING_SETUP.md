# Persiapan Hosting Smart Traffic Finder

Project sudah disiapkan agar dapat berjalan di localhost dan hosting:

- URL aplikasi otomatis mengikuti domain dan folder tempat project di-upload.
- Mode `production` otomatis aktif saat aplikasi tidak dibuka dari localhost.
- `.htaccess` dapat digunakan dari `public_html` maupun subfolder.
- Konfigurasi database lokal tetap berada di `application/config/database.php`.
- Konfigurasi database hosting berada di `application/config/production/database.php`.

## Data yang Wajib Diisi

Buka `application/config/production/database.php`, kemudian ganti:

```php
'hostname' => 'GANTI_HOST_DATABASE',
'username' => 'GANTI_USERNAME_DATABASE',
'password' => 'GANTI_PASSWORD_DATABASE',
'database' => 'GANTI_NAMA_DATABASE',
```

Gunakan data database dari email atau informasi yang diberikan dosen. Host database
biasanya `localhost`, tetapi gunakan nilai yang diberikan dosen jika berbeda.

## Import Database

1. Login ke `https://pma.sisteminformasikotacerdas.id/`.
2. Pilih database yang diberikan dosen.
3. Pilih menu Import.
4. Import file `smart_traffic.sql`.

## Upload Project

Upload seluruh isi folder project ke `public_html` menggunakan FileZilla dengan
protokol SFTP. Pastikan `index.php`, `.htaccess`, `application`, `system`, dan
`uploads` berada langsung di dalam folder tujuan.

Folder `uploads`, `application/cache`, dan `application/logs` harus dapat ditulis
oleh PHP. Gunakan permission `775`, atau `755` jika kebijakan server mengharuskannya.
