# SIMANDIS (Sistem Manajemen Naskah Dinas)

Ini adalah proyek mini UAS untuk mata kuliah Pemrograman Web Lanjut. Sistem ini bertujuan untuk mengelola arsip digital (E-Archive) untuk surat masuk dan surat keluar.

**Studi Kasus:** Tata Usaha Jurusan Teknik Informatika Poliwangi.

---

## Anggota Kelompok

1.  **[Deva David Dharmaesa - 2024 ]** - (Project Backend - Kavling Arsip & Admin)
2.  **[Valentino Dwi Febriana - 2027 ]** - (Backend - Kavling Kategori)
3.  **[Dewi Kartika Sari - 2142 ]** - (Frontend/UI & Presentasi)
4.  **[Muhammad Khaidor Rohib - 2144 ]** - (Frontend/UI & Presentasi)
5.  **[Moh. Zulqornain Rofiqi - 2086 ]** - (QA Testing & Laporan)

---

## Setup & Instalasi Lokal

Langkah-langkah untuk menjalankan proyek ini di komputermu:

1.  **Clone Repository:**
    ```bash
    git clone https://github.com/Davadharmaesa/simandis.git
    cd simandis
    ```

2.  **Install Dependencies (Backend & Frontend):**
    ```bash
    composer install
    npm install
    ```

3.  **Setup File .env:**
    Salin file `.env.example` menjadi `.env`.
    ```bash
    cp .env.example .env
    ```

4.  **Buat Kunci Aplikasi:**
    ```bash
    php artisan key:generate
    ```

5.  **Setup Database:**
    * Buat database baru di MySQL/phpMyAdmin (misal: `simandis`).
    * Edit file `.env` dan sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai komputermu.

6.  **Migrasi Database:**
    Jalankan migrasi untuk membuat semua tabel.
    ```bash
    php artisan migrate
    ```

7.  **Jalankan Server (Butuh 2 Terminal):**
    * Terminal 1 (Backend): `php artisan serve`
    * Terminal 2 (Frontend/Vite): `npm run dev`

---

## Pembagian Kavling & Tugas

Harap bekerja di "kavling" (file) masing-masing untuk menghindari *merge conflict* (tabrakan kode).

* **Kavling Admin (Role: `admin`)**
    * **Controller:** `UserController.php`
    * **Folder View:** `resources/views/admin/`

* **Kavling Petugas (Role: `petugas`, `admin`)**
    * **Controller:** `ArsipController.php`, `KategoriController.php`
    * **Folder View:** `resources/views/arsip/`, `resources/views/kategori/`

* **Kavling Pimpinan (Role: `pimpinan`, `admin`)**
    * **Controller:** `PimpinanController.php`
    * **Folder View:** `resources/views/laporan/`