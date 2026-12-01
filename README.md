
# Task Manager

**Website Manajemen Tugas Harian Berbasis PHP Native, RESTful API, dan Docker**

## 1. Identitas Mahasiswa

- Nama: Indra Nata Buana
- NPM: 2371020082
- Program Studi: Sistem Informasi
- Fakultas: Sains dan Teknologi
- Perguruan Tinggi: UIN Raden Intan Lampung
- Kelas: 7E

## 2. Deskripsi Proyek

Task Manager merupakan aplikasi website sederhana untuk membantu pengguna mengelola aktivitas dan tugas sehari-hari.

Aplikasi ini dikembangkan menggunakan PHP Native dengan menerapkan konsep Object-Oriented Programming (OOP), arsitektur RESTful API, pertukaran data JSON, error handling, GitHub, dan containerization menggunakan Docker.

Data tugas disimpan menggunakan file JSON sehingga aplikasi tidak memerlukan database eksternal.

## 3. Tujuan Pengembangan

1. Menerapkan fundamental pemrograman menggunakan PHP.
2. Mengimplementasikan konsep Encapsulation dan Inheritance.
3. Membangun RESTful API untuk pengelolaan data tugas.
4. Menerapkan JSON sebagai format pertukaran data.
5. Menerapkan validasi input dan error handling.
6. Mengelola kode sumber menggunakan Git dan GitHub.
7. Menjalankan aplikasi menggunakan Docker Container.

## 4. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3 | Backend aplikasi |
| HTML5 | Struktur halaman |
| CSS3 | Desain antarmuka |
| JavaScript | Interaksi dan integrasi API |
| JSON | Penyimpanan dan pertukaran data |
| Git | Version control |
| GitHub | Pengelolaan repository |
| Docker | Containerization |

## 5. Fitur Aplikasi

- Dashboard statistik tugas.
- Menambahkan tugas baru.
- Menampilkan seluruh daftar tugas.
- Melihat detail tugas.
- Mengubah informasi tugas.
- Menghapus tugas.
- Pencarian tugas berdasarkan judul dan deskripsi.
- Filter berdasarkan status tugas.
- Pengaturan prioritas tugas.
- Pengaturan deadline.
- Perhitungan persentase penyelesaian tugas.
- Notifikasi keberhasilan dan kesalahan.

### Kategori Prioritas

- Rendah
- Sedang
- Tinggi

### Status Tugas

- To Do
- Proses
- Selesai

## 6. Struktur Folder Proyek

```text
TaskManager/
│
├── app/
│   ├── Core/
│   │   └── BaseModel.php
│   │
│   ├── Helpers/
│   │   └── JsonResponse.php
│   │
│   ├── Models/
│   │   └── Task.php
│   │
│   └── Services/
│       └── TaskService.php
│
├── public/
│   ├── api/
│   │   └── tasks.php
│   │
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   │
│   │   └── js/
│   │       └── app.js
│   │
│   ├── index.php
│   └── router.php
│
├── storage/
│
├── tests/
│   ├── test_oop.php
│   └── test_service.php
│
├── .dockerignore
├── .gitignore
├── Dockerfile
└── README.md
```

## 7. Implementasi Fundamental dan OOP

Aplikasi menerapkan beberapa konsep fundamental pemrograman, yaitu:

- Variabel dan tipe data.
- Operator aritmatika, logika, dan perbandingan.
- Percabangan if-else dan switch-case.
- Perulangan foreach.
- Function dan method.
- Array dan associative array.

### Penerapan OOP

**Encapsulation**

Diterapkan melalui penggunaan properti private pada class BaseModel dan Task, serta method getter dan setter untuk mengakses atau mengubah data.

**Inheritance**

Diterapkan melalui class Task yang mewarisi class BaseModel menggunakan keyword extends.

```php
class Task extends BaseModel
{
    private string $title;
    private string $status;
    private string $priority;
}
```

## 8. Arsitektur Aplikasi

Aplikasi menggunakan arsitektur Client-Server.

Alur komunikasi aplikasi:

1. Pengguna melakukan aktivitas melalui frontend.
2. JavaScript mengirim HTTP Request ke RESTful API.
3. Backend PHP memproses request melalui TaskService.
4. Data tugas dibaca atau disimpan dalam file JSON.
5. Backend mengirim HTTP Response dalam format JSON.
6. Frontend menampilkan hasil kepada pengguna.

## 9. Dokumentasi RESTful API

Base URL lokal:

```text
http://127.0.0.1:8000/api/tasks
```

| HTTP Method | Endpoint | Fungsi |
|---|---|---|
| GET | /api/tasks | Mengambil seluruh tugas |
| GET | /api/tasks/{id} | Mengambil detail tugas |
| POST | /api/tasks | Menambahkan tugas |
| PUT | /api/tasks/{id} | Memperbarui tugas |
| DELETE | /api/tasks/{id} | Menghapus tugas |

### Contoh Request JSON

```json
{
    "title": "Belajar PHP",
    "description": "Mempelajari REST API",
    "priority": "Tinggi",
    "status": "To Do",
    "dueDate": "2026-12-10"
}
```

### Contoh Response Berhasil

```json
{
    "success": true,
    "message": "Tugas berhasil ditambahkan.",
    "data": {
        "task": {
            "id": 1,
            "title": "Belajar PHP"
        }
    }
}
```

## 10. Implementasi Error Handling

Aplikasi menerapkan validasi input, exception handling menggunakan try-catch, serta HTTP Status Code.

| Status Code | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 400 | Request atau input tidak valid |
| 404 | Data atau endpoint tidak ditemukan |
| 405 | HTTP Method tidak didukung |
| 500 | Kesalahan internal server |

Contoh skenario pengujian:

- Input judul tugas kosong.
- Format JSON tidak valid.
- ID tugas tidak ditemukan.
- HTTP Method tidak didukung.
- Data penyimpanan JSON mengalami kerusakan.

## 11. Cara Menjalankan Aplikasi Secara Lokal

### Persyaratan

- PHP 8.3 atau versi kompatibel.
- Visual Studio Code atau editor kode lainnya.

### Langkah 1: Clone Repository

```bash
git clone https://github.com/IndraNataBuana/TaskManager.git
```

### Langkah 2: Masuk ke Folder Proyek

```bash
cd TaskManager
```

### Langkah 3: Jalankan PHP Development Server

```bash
php -S 127.0.0.1:8000 -t public public/router.php
```

### Langkah 4: Buka Aplikasi

```text
http://127.0.0.1:8000
```

## 12. Menjalankan Pengujian

Pengujian Object-Oriented Programming:

```bash
php tests/test_oop.php
```

Pengujian CRUD dan Task Service:

```bash
php tests/test_service.php
```

Pengujian RESTful API dapat dilakukan menggunakan cURL, PowerShell, atau aplikasi pengujian API lainnya.

## 13. Implementasi Docker

Aplikasi dikemas menggunakan Docker agar dapat dijalankan di lingkungan container.

### Langkah 1: Build Docker Image

```bash
docker build -t task-manager:1.0 .
```

### Langkah 2: Menjalankan Container

```bash
docker run -d --name task-manager-app -p 8001:8000 -v task-manager-data:/app/storage task-manager:1.0
```

### Langkah 3: Memeriksa Container

```bash
docker ps
```

### Langkah 4: Mengakses Aplikasi

```text
http://127.0.0.1:8001
```

### Langkah 5: Mengakses REST API

```text
http://127.0.0.1:8001/api/tasks
```

### Langkah 6: Melihat Log Container

```bash
docker logs task-manager-app
```

### Langkah 7: Memeriksa Penyimpanan Data

```bash
docker exec task-manager-app cat /app/storage/tasks.json
```

Aplikasi menggunakan Docker Named Volume bernama `task-manager-data` agar data tugas tetap tersedia ketika container dihentikan atau dijalankan kembali.

## 14. GitHub Repository

Repository proyek:

https://github.com/IndraNataBuana/TaskManager

Pengembangan proyek dikelola menggunakan Git dengan riwayat commit bertahap yang mencakup fundamental PHP, OOP, CRUD, RESTful API, frontend, error handling, Docker, dan dokumentasi.

## 15. Video Demonstrasi

Video tutorial dan demonstrasi aplikasi:

[Tambahkan tautan Google Drive setelah video selesai dibuat]

Pastikan akses video Google Drive diatur menjadi:

**Anyone with the link - Viewer**

---

**Task Manager**

Website Manajemen Tugas Harian Berbasis PHP Native, RESTful API, dan Docker.
