# Football Club Management System

**Tugas Minggu 12 – Pemrograman Web**

Project lanjutan dari aplikasi Football Club Management System dengan penerapan **JSON Web Token (JWT) Authentication, File Upload, dan File Storage** menggunakan framework Laravel.

Aplikasi ini digunakan untuk mengelola data klub sepak bola, pemain, dan pelatih melalui antarmuka web serta REST API.

## 1\. Identitas Kelompok

**Mata Kuliah:** Pemrograman Web  
**Dosen Pengampu:** Bella Dwi Mardiana, M.Kom  
**Project:** Football Club Management System

### Anggota Kelompok

| Nama | Tanggung Jawab |
| --- | --- |
| Rafi Pranata Nugraha | Backend, REST API, dan JWT Authentication |
| Pascal | Database, Migration, dan Model |
| Farel | Frontend dan User Interface |

## 2\. Tujuan Pengerjaan

Project ini dikembangkan untuk memenuhi penugasan Minggu 12 dengan menerapkan beberapa konsep pengembangan aplikasi web, yaitu:

- Autentikasi menggunakan JSON Web Token (JWT).
- Pengunggahan file (File Upload).
- Pengelolaan dan penyimpanan file (File Storage).
- Mempertahankan implementasi REST API dari pengerjaan sebelumnya.

## 3\. Teknologi yang Digunakan

- **PHP:** 8.3
- **Framework:** Laravel
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript, dan Blade
- **Authentication:** JWT
- **API:** REST API
- **File Storage:** Laravel Filesystem
- **Dependency Management:** Composer dan NPM
- **Version Control:** Git dan GitHub

## 4\. Fitur dan Implementasi

### A. JWT Authentication

JWT digunakan sebagai mekanisme autentikasi untuk memverifikasi identitas pengguna ketika mengakses aplikasi.

Implementasi meliputi:

- Register pengguna.
- Login pengguna.
- Pembuatan token JWT setelah login berhasil.
- Penggunaan token untuk autentikasi request.
- Logout pengguna.
- Proteksi endpoint menggunakan middleware autentikasi.

**Alur autentikasi:**

1. Pengguna melakukan login menggunakan email dan password.
2. Sistem memverifikasi kredensial pengguna.
3. Jika berhasil, sistem menghasilkan token JWT.
4. Token digunakan untuk mengakses endpoint yang dilindungi.
5. Pengguna dapat melakukan logout untuk mengakhiri sesi autentikasi token.

**Dokumentasi tampilan JWT Authentication:**

Tambahkan screenshot halaman berikut:

- Halaman Login.
- Halaman Register.
- Tampilan setelah berhasil login.
- Hasil pengujian autentikasi JWT melalui Postman.

### B. File Upload

Fitur File Upload digunakan untuk mengunggah gambar yang berkaitan dengan data klub sepak bola.

Implementasi meliputi:

- Mengunggah foto klub.
- Menerima file melalui request.
- Melakukan validasi file yang diunggah.
- Menyimpan informasi file pada data klub.
- Menampilkan foto klub pada aplikasi.

**Dokumentasi tampilan File Upload:**

Tambahkan screenshot:

- Form tambah klub dengan input foto.
- Proses upload foto klub.
- Foto klub yang berhasil ditampilkan pada aplikasi.

### C. File Storage

File Storage digunakan untuk mengelola file yang telah diunggah agar dapat disimpan dan diakses oleh aplikasi.

Implementasi meliputi:

- Menggunakan Laravel Filesystem.
- Menyimpan file pada storage public.
- Menghubungkan folder storage dengan public menggunakan storage link.
- Mengakses gambar melalui URL publik.
- Menampilkan gambar yang tersimpan pada aplikasi.

**Dokumentasi tampilan File Storage:**

Tambahkan screenshot:

- File gambar pada folder penyimpanan.
- Folder `storage/app/public`.
- Folder `public/storage`.
- Gambar yang berhasil ditampilkan melalui URL publik.

### D. REST API

Implementasi REST API dari pengerjaan sebelumnya tetap dipertahankan dan dikembangkan bersama fitur autentikasi serta pengelolaan file.

Fitur API meliputi:

- Pengambilan data.
- Penambahan data.
- Pembaruan data.
- Penghapusan data.
- Validasi request.
- Pengelolaan respons dalam format JSON.

Pengujian endpoint dilakukan menggunakan Postman.

## 5\. Dokumentasi Screenshot Aplikasi

Bagian ini berisi dokumentasi visual implementasi fitur pada aplikasi.

### Halaman Login

![Halaman Login](docs/screenshots/login.png)

### Halaman Register

![Halaman Login](docs/screenshots/register.png)

### Dashboard

![Halaman Login](docs/screenshots/dashboard.png)

### Manajemen Klub

![Halaman Login](docs/screenshots/management-klub.png)

### Form Upload Klub

![Halaman Login](docs/screenshots/club-upload-form.png)

### Manajemen Pemain

![Halaman Login](docs/screenshots/player-management.png)

### Form Upload Pemain

![Halaman Login](docs/screenshots/player-upload-form.png)

### Manajemen Staff

![Halaman Login](docs/screenshots/staff-management.png)

### Form Upload Staff

![Halaman Login](docs/screenshots/staff-upload-form.png)

## 6\. Struktur Project

``` text
football_club_laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── config/
├── database/
├── public/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── storage/
├── resources/
│   └── views/
├── routes/
├── storage/
│   └── app/
│       └── public/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## 7\. Cara Instalasi dan Menjalankan Project

### 1\. Clone Repository

``` bash
git clone https://github.com/rafipranata048/Tugas-12-Pemrograman-Web-5H-Manajemen-Klub-Sepakbola.git

cd Tugas-12-Pemrograman-Web-5H-Manajemen-Klub-Sepakbola
```

### 2\. Install Dependency

``` bash
composer install
npm install
```

### 3\. Konfigurasi Environment

Salin `.env.example` menjadi `.env`.

``` bash
cp .env.example .env
```

Sesuaikan konfigurasi database pada file `.env`:

``` env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=football_club
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `football_club` melalui phpMyAdmin.

### 4\. Generate Application Key

``` bash
php artisan key:generate
```

### 5\. Generate JWT Secret

``` bash
php artisan jwt:secret
```

### 6\. Jalankan Migration

``` bash
php artisan migrate
```

### 7\. Hubungkan Storage

``` bash
php artisan storage:link
```

### 8\. Jalankan Aplikasi

``` bash
php artisan serve
```

Buka aplikasi melalui browser:

``` text
http://127.0.0.1:8000
```

Untuk menjalankan proses frontend:

``` bash
npm run dev
```

## 8\. Repository GitHub

Repository project:

https://github.com/rafipranata048/Tugas-12-Pemrograman-Web-5H-Manajemen-Klub-Sepakbola

### Pembagian Branch

| Branch | Anggota |
| --- | --- |
| `feature/rafi-backend` | Rafi |
| `feature/pascal-database` | Pascal |
| `feature/farel-frontend` | Farel |

Pengembangan dilakukan menggunakan Git dan GitHub dengan branch terpisah untuk setiap anggota kelompok.

---

**Football Club Management System**  
Tugas Minggu 12 – Pemrograman Web  
Universitas Muhammadiyah Malang
