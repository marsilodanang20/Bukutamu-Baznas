# Buku Tamu BAZNAS

## 📌 Deskripsi Project
Aplikasi **Buku Tamu BAZNAS** adalah sistem berbasis web yang dikembangkan menggunakan Framework Laravel untuk mendigitalkan proses pencatatan tamu di lingkungan BAZNAS. Aplikasi ini memudahkan petugas dalam mencatat, mengelola, dan melaporkan data kunjungan tamu secara real-time, efektif, dan efisien.

Aplikasi ini dilengkapi dengan fitur dashboard statistik, manajemen data master, pencatatan transaksi buku tamu, serta pelaporan yang komprehensif (export Excel & PDF).

🔗 **Demo Project**: [https://bukutamu-baznas.wuaze.com](https://bukutamu-baznas.wuaze.com)

---

## 🛠 Teknologi yang Digunakan

### Backend
*   **Framework**: Laravel 9.19
*   **Language**: PHP ^8.0
*   **Database**: MySQL

### Frontend
*   **Framework CSS**: Bootstrap 5.2
*   **JavaScript Library**: jQuery 3.6
*   **Styling**: SASS / SCSS
*   **Build Tool**: Vite
*   **Icons**: Bootstrap Icons

### Libraries & Packages Utama
Project ini memanfaatkan beberapa library pihak ketiga untuk menunjang fitur:
*   `maatwebsite/excel` - Untuk export laporan ke Excel.
*   `barryvdh/laravel-dompdf` - Untuk generate laporan dalam format PDF.
*   `realrashid/sweet-alert` - Untuk notifikasi (alert) yang interaktif.
*   `laravel/ui` - Scaffolding otentikasi.
*   `laravel/sanctum` - Sistem otentikasi API.

---

## 🚀 Fitur Utama

1.  **Dashboard Interaktif**: Menampilkan ringkasan statistik kunjungan tamu.
2.  **Manajemen Buku Tamu**: Pencatatan data tamu yang datang dengan detail keperluan.
3.  **Manajemen Data Master**:
    *   Kategori & Sub-Kategori Tamu.
    *   Data Pendidikan.
    *   Data Pekerjaan.
    *   Media / Sumber Informasi.
    *   Tujuan Kunjungan.
    *   Layanan yang tersedia.
4.  **Feedback System**: Fitur untuk menampung masukan dan saran dari tamu.
5.  **Laporan & Ekspor**: Rekapitulasi data tamu yang dapat diunduh dalam format Excel dan PDF.
6.  **Otentikasi Pengguna**: Login dan manajemen pengguna (Admin/Petugas).

---

## ⚙️ Cara Instalasi (Lokal)

Ikuti langkah-langkah berikut untuk menjalankan project ini di komputer lokal Anda:

1.  **Clone Repository**
    ```bash
    git clone https://github.com/username-anda/buku-tamu-baznas.git
    cd buku-tamu-baznas
    ```

2.  **Install Dependencies Backend**
    ```bash
    composer install
    ```

3.  **Install Dependencies Frontend**
    ```bash
    npm install
    ```

4.  **Konfigurasi Environment**
    *   Salin file `.env.example` menjadi `.env`.
    *   Sesuaikan konfigurasi database (DB_DATABASE, DB_USERNAME, DB_PASSWORD).
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5.  **Migrasi Database**
    ```bash
    php artisan migrate --seed
    ```

6.  **Jalankan Aplikasi**
    *   Jalankan server Laravel:
        ```bash
        php artisan serve
        ```
    *   Compile asset frontend (mode development):
        ```bash
        npm run dev
        ```

7.  **Selesai**
    Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## 📄 License

Project ini dilisensikan di bawah **MIT License**. Lihat file [LICENSE](LICENSE) untuk informasi lebih lanjut.
