<?php
// panggil file "database.php" untuk koneksi ke database
require_once "config/database.php";
// panggil file "fungsi_tanggal_indo.php" untuk membuat format tanggal indonesia
require_once "helper/fungsi_tanggal_indo.php";

// 1. Cek apakah parameter 'module' ada di URL
if (isset($_GET['module'])) {
    $module = $_GET['module'];
} else {
    // Jika tidak ada, arahkan ke dashboard secara default
    $module = 'dashboard';
}

// 2. Pemanggilan file konten menggunakan switch agar lebih rapi dan mudah dibaca
switch ($module) {
    // --- DASHBOARD ---
    case 'dashboard':
        include "modules/dashboard/tampil_data.php";
        break;

    // --- SISWA ---
    case 'siswa':
        include "modules/siswa/tampil_data.php";
        break;
    case 'form_entri_siswa':
        include "modules/siswa/form_entri.php";
        break;
    case 'form_ubah_siswa':
        include "modules/siswa/form_ubah.php";
        break;
    case 'tampil_detail_siswa':
        include "modules/siswa/tampil_detail.php";
        break;
    case 'tampil_pencarian_siswa':
        include "modules/siswa/tampil_pencarian.php";
        break;

    // --- KELAS ---
    case 'kelas':
        include "modules/kelas/tampil_data.php";
        break;
    case 'form_entri_kelas':
        include "modules/kelas/form_entri.php";
        break;
    case 'form_ubah_kelas':
        include "modules/kelas/form_ubah.php";
        break;
    case 'tampil_detail_kelas':
        include "modules/kelas/tampil_detail.php";
        break;
    case 'tampil_pencarian_kelas':
        include "modules/kelas/tampil_pencarian.php";
        break;

    // --- MENTOR ---
    case 'mentor':
        include "modules/mentor/tampil_data.php";
        break;
    case 'form_entri_mentor':
        include "modules/mentor/form_entri_mentor.php";
        break;
    case 'form_ubah_mentor':
        include "modules/mentor/form_ubah_mentor.php";
        break;
    case 'tampil_pencarian_mentor':
        include "modules/mentor/tampil_pencarian_mentor.php";
        break;

    case 'fasilitas':
        include "modules/fasilitas/data.php";
        break;
    
    
    case 'tentang':
        include "modules/tentang/tampil_data.php";
        break;

    // --- DEFAULT (Jika module tidak ditemukan) ---
    default:
        echo "<div class='alert alert-danger'>Modul tidak ditemukan!</div>";
        break;
}
?>