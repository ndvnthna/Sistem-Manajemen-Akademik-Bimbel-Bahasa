<?php
require_once "../../config/database.php";

if (isset($_POST['simpan'])) {
    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }
    // Menggunakan operator null coalescing (?? '') agar tidak muncul error "Undefined array key"
    $id_siswa      = mysqli_real_escape_string($mysqli, $_POST['id_siswa'] ?? '');
    $tanggal       = mysqli_real_escape_string($mysqli, trim($_POST['tanggal_daftar'] ?? ''));
    $id_kelas = (int)($_POST['kelas'] ?? 0);
    
    // Pastikan 'name' di form adalah 'nama_lengkap', 'alamat', dll
    $nama_siswa    = mysqli_real_escape_string($mysqli, trim($_POST['nama_lengkap'] ?? ''));
    $jenis_kelamin = mysqli_real_escape_string($mysqli, $_POST['jenis_kelamin'] ?? '');
    $alamat        = mysqli_real_escape_string($mysqli, trim($_POST['alamat'] ?? ''));
    $email         = mysqli_real_escape_string($mysqli, trim($_POST['email'] ?? ''));
    $whatsapp      = mysqli_real_escape_string($mysqli, trim($_POST['whatsapp'] ?? ''));

    $tanggal_daftar = !empty($tanggal) ? date('Y-m-d', strtotime($tanggal)) : date('Y-m-d');

    // Cek file foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $nama_file          = $_FILES['foto']['name'];
        $tmp_file           = $_FILES['foto']['tmp_name'];
        $extension          = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_file_enkripsi = sha1(md5(time() . $nama_file)) . '.' . $extension;
        $path               = "../../images/" . $nama_file_enkripsi;

        // ... setelah move_uploaded_file sukses
if (move_uploaded_file($tmp_file, $path)) {
    $insert = mysqli_query($mysqli, "INSERT INTO siswa(id_siswa, nis, nama_siswa, id_kelas, tanggal_daftar, jenis_kelamin, alamat, email, whatsapp, foto_profil) 
                                     VALUES('$id_siswa', '0', '$nama_siswa', '$id_kelas', '$tanggal_daftar', '$jenis_kelamin', '$alamat', '$email', '$whatsapp', '$nama_file_enkripsi')");
    
    if ($insert) {
        header('location: ../../main.php?module=siswa&pesan=1');
        exit; // PENTING agar script berhenti setelah redirect
    } else {
        echo 'Error query insert : ' . mysqli_error($mysqli);
    }
} else {
    echo "Gagal memindahkan file foto ke folder tujuan.";
}
    } else {
        echo "Error upload file foto: " . $_FILES['foto']['error'];
    }
}