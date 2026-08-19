<?php
// panggil file "database.php" untuk koneksi ke database
require_once "../../config/database.php";

// mengecek data hasil submit dari form
if (isset($_POST['simpan'])) {
    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }
    
    // 1. Ambil data dari form entri kelas menggunakan mysqli_real_escape_string
    $nama_kelas = mysqli_real_escape_string($mysqli, trim($_POST['nama_kelas']));
    $deskripsi  = mysqli_real_escape_string($mysqli, trim($_POST['deskripsi']));
    $bahasa     = mysqli_real_escape_string($mysqli, trim($_POST['bahasa'])); // Otomatis terkirim dari input readonly form
    $status_ops = mysqli_real_escape_string($mysqli, trim($_POST['status_operasional']));
    $paket      = mysqli_real_escape_string($mysqli, trim($_POST['paket_jadwal']));
    $id_mentor  = mysqli_real_escape_string($mysqli, trim($_POST['id_mentor'])); // Menangkap ID Mentor terpilih

    // 2. Jalankan query INSERT INTO dengan menyertakan bahasa dan id_mentor yang sesuai
    $insert = mysqli_query($mysqli, "INSERT INTO kelas (nama_kelas, deskripsi, bahasa, status_operasional, paket_jadwal, id_mentor) 
                                     VALUES ('$nama_kelas', '$deskripsi', '$bahasa', '$status_ops', '$paket', '$id_mentor')");

    // 3. Cek apakah $insert berhasil
    if ($insert) {
        // alihkan ke halaman data kelas dan tampilkan pesan berhasil simpan data
        header('location: ../../main.php?module=kelas&pesan=1');
    } else {
        // Debugging jika query gagal
        echo "Error: " . mysqli_error($mysqli);
    }
}
?>