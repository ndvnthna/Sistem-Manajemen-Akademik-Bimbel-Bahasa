# Aplikasi Pendataan Bimbel Bahasa - Language Academy

Aplikasi berbasis web untuk mempermudah pengelolaan data operasional lembaga bimbingan belajar bahasa (Language Academy). Sistem ini mencakup manajemen mentor, penjadwalan mengajar, penempatan kelas, pendaftaran peserta, hingga visualisasi data pada dashboard.

Proyek ini dikembangkan bersama sebagai bentuk tugas/pengembangan dari studi kasus Pustaka Koding.

Teknologi & Library
Aplikasi ini dibangun menggunakan stack teknologi berikut:
- Bahasa Pemrograman: PHP versi 8.x
- Database Management System: MySQL versi 8.x
- Database Driver: MySQLi Extension
- CSS Framework: Bootstrap 5
- Datetime Picker: Library Flatpickr


Fitur Utama
1. Dashboard Analytics
    - Menampilkan ringkasan statistik dan jumlah total peserta yang mengambil kelas bahasa.
    - Visualisasi sebaran data peserta per jenis kelas bahasa.

2. Pendataan & Penjadwalan Mentor
    - Manajemen Mentor: Pengelolaan data profil mentor/pengajar.
    - Penempatan & Jadwal: Mengatur alokasi mentor untuk kelas tertentu beserta jadwal mengajar (hari/jam).

3.  Pendataan Kelas
    - Pengelolaan daftar kelas bahasa yang dibuka ( Create, Read, Update, Delete ).

4. Pendataan Peserta & Penempatan Kelas
    - Pengelolaan data siswa/peserta bimbel.
    - Registrasi dan penempatan peserta ke dalam kelas bahasa yang dipilih.
    - Pencarian data cepat dan halaman detail profil peserta.

5. Tentang Aplikasi
    - Halaman informasi pengembang dan detail versi sistem.


Fitur CRUD & Operasi Dasar
Aplikasi ini menerapkan konsep standar pengembangan web:
    - Create: Menambah data mentor, kelas, jadwal, dan peserta baru.
    - Read: Menampilkan data tabel, statistik dashboard, dan detail profil.
    - Update: Memperbarui informasi jadwal, penempatan kelas, atau data personal.
    - Delete: Menghapus data yang sudah tidak aktif.
    - Filter & Search: Pencarian data interaktif dan penyaringan laporan berdasarkan periode.


Struktur Database (Gambaran Umum)
Entitas utama yang saling terhubung dalam sistem ini meliputi:
    - `mentor` – Menyimpan data pengajar/instruktur.
    - `kelas` – Menyimpan informasi program kelas bahasa.
    - `jadwal` – Menghubungkan mentor, kelas, dan waktu mengajar.
    - `peserta` – Menyimpan data siswa dan kelas yang diambil.