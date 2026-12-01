
# Task Manager

Website Manajemen Tugas Harian berbasis PHP Native dengan RESTful API dan Docker.

## 1. Deskripsi Proyek

Task Manager merupakan aplikasi berbasis website yang digunakan untuk membantu pengguna mengelola aktivitas dan tugas sehari-hari.

Aplikasi ini menyediakan fitur pengelolaan tugas, mulai dari menambahkan, melihat, mengubah, hingga menghapus data tugas.

Proyek ini dikembangkan sebagai implementasi fundamental pemrograman, Object-Oriented Programming (OOP), arsitektur RESTful API, JSON, error handling, Git, dan Docker.

## 2. Identitas Mahasiswa

- Nama: [Nama Mahasiswa]
- NIM: [NIM]
- Kelas: [Kelas]
- Program Studi: Sistem Informasi

## 3. Teknologi yang Digunakan

- PHP 8.3 Native
- HTML5
- CSS3
- JavaScript
- JSON
- Git dan GitHub
- Docker

## 4. Fitur Aplikasi

- Dashboard statistik tugas.
- Menambahkan tugas.
- Melihat daftar dan detail tugas.
- Mengubah informasi tugas.
- Menghapus tugas.
- Pencarian tugas.
- Filter berdasarkan status.
- Kategori prioritas tugas.
- Perhitungan persentase penyelesaian.
- Notifikasi berhasil dan gagal.

## 5. Struktur Proyek

```text
TaskManager/
├── app/
│   ├── Core/
│   │   └── BaseModel.php
│   ├── Helpers/
│   │   └── JsonResponse.php
│   ├── Models/
│   │   └── Task.php
│   └── Services/
│       └── TaskService.php
├── public/
│   ├── api/
│   │   └── tasks.php
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   └── js/
│   │       └── app.js
│   ├── index.php
│   └── router.php
├── storage/
├── tests/
├── .dockerignore
├── .gitignore
├── Dockerfile
└── README.md
```

## 6. Cara Menjalankan Aplikasi Secara Lokal

Pastikan PHP 8.3 sudah terpasang.

Clone repository atau buka folder proyek, kemudian jalankan:

```bash
php -S 127.0.0.1:8000 -t public public/router.php
```

Buka browser:

http://127.0.0.1:8000

## 7. RESTful API

| Method | Endpoint | Fungsi |
|--------|----------|--------|
| GET | /api/tasks | Mengambil seluruh tugas |
| GET | /api/tasks/{id} | Mengambil detail tugas |
| POST | /api/tasks | Menambahkan tugas |
| PUT | /api/tasks/{id} | Memperbarui tugas |
| DELETE | /api/tasks/{id} | Menghapus tugas |

### Format JSON

Contoh request untuk menambahkan tugas:

```json
{
    "title": "Belajar PHP",
    "description": "Mempelajari REST API",
    "priority": "Tinggi",
    "status": "To Do",
    "dueDate": "2026-12-10"
}
```

## 8. Error Handling

Aplikasi menerapkan validasi input, try-catch, dan HTTP Status Code.

| Status Code | Keterangan |
|-------------|------------|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 400 | Request atau input tidak valid |
| 404 | Data atau endpoint tidak ditemukan |
| 405 | HTTP Method tidak didukung |
| 500 | Kesalahan internal server |

## 9. Menjalankan dengan Docker

Pastikan Docker Desktop sudah aktif.

### Build Docker Image

```bash
docker build -t task-manager:1.0 .
```

### Menjalankan Container

```bash
docker run -d --name task-manager-app -p 8001:8000 -v task-manager-data:/app/storage task-manager:1.0
```

### Memeriksa Container

```bash
docker ps
```

### Mengakses Aplikasi

http://127.0.0.1:8001

### Mengakses REST API

http://127.0.0.1:8001/api/tasks

Data aplikasi disimpan menggunakan Docker Named Volume agar tetap tersedia setelah container di-restart.

## 10. Pengujian

Pengujian fundamental dan CRUD dapat dilakukan menggunakan:

```bash
php tests/test_oop.php
php tests/test_service.php
```

Pengujian API dapat dilakukan menggunakan cURL atau PowerShell.

## 11. Repository dan Video Demonstrasi

- GitHub Repository: [Masukkan URL repository]
- Video Demonstrasi: [Masukkan URL Google Drive]

