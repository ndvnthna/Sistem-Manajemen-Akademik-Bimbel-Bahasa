<?php
// panggil file "database.php" untuk koneksi ke database
require_once "../../config/database.php";

// mengecek data hasil submit dari form
if (isset($_POST['simpan'])) {
    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }
    // ambil data hasil submit dari form menggunakan null coalescing agar aman
    $id_siswa      = mysqli_real_escape_string($mysqli, $_POST['id_siswa'] ?? '');
    $tanggal       = mysqli_real_escape_string($mysqli, trim($_POST['tanggal_daftar'] ?? ''));
    $id_kelas      = (int)($_POST['kelas'] ?? 0); 
    $nama_siswa    = mysqli_real_escape_string($mysqli, trim($_POST['nama_lengkap'] ?? '')); 
    $jenis_kelamin = mysqli_real_escape_string($mysqli, $_POST['jenis_kelamin'] ?? '');
    $alamat        = mysqli_real_escape_string($mysqli, trim($_POST['alamat'] ?? ''));
    $email         = mysqli_real_escape_string($mysqli, trim($_POST['email'] ?? ''));
    $whatsapp      = mysqli_real_escape_string($mysqli, trim($_POST['whatsapp'] ?? ''));

    // ubah format tanggal menjadi Tahun-Bulan-Hari (Y-m-d) sebelum disimpan ke database
    $tanggal_daftar = !empty($tanggal) ? date('Y-m-d', strtotime($tanggal)) : date('Y-m-d');

    // Ambil info file foto
    $nama_file = $_FILES['foto']['name'] ?? '';
    
    // Cek apakah ada file foto baru yang diunggah secara valid
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK && !empty($nama_file)) {
        
        $tmp_file  = $_FILES['foto']['tmp_name'];
        $extension = pathinfo($nama_file, PATHINFO_EXTENSION);
        
        // enkripsi nama file
        $nama_file_enkripsi = sha1(md5(time() . $nama_file)) . '.' . $extension;
        // tentukan direktori penyimpanan file
        $path               = "../../images/" . $nama_file_enkripsi;

        // lakukan proses unggah file
        if (move_uploaded_file($tmp_file, $path)) {
            // PERBAIKAN: Ganti tabel ke 'siswa', kolom 'id_kelas', dan 'nama_siswa'
            $update = mysqli_query($mysqli, "UPDATE siswa
                                             SET tanggal_daftar='$tanggal_daftar', id_kelas='$id_kelas', nama_siswa='$nama_siswa', jenis_kelamin='$jenis_kelamin', alamat='$alamat', email='$email', whatsapp='$whatsapp', foto_profil='$nama_file_enkripsi'
                                             WHERE id_siswa='$id_siswa'")
                                             or die('Ada kesalahan pada query update dengan foto : ' . mysqli_error($mysqli));
            
            if ($update) {
                header("location: ../../main.php?module=tampil_detail_siswa&id=$id_siswa&pesan=1");
                exit();
            }
        } else {
            echo "Gagal memindahkan file foto baru ke folder tujuan.";
        }

    } else {
        // JIKA FOTO TIDAK DIUBAH
        // PERBAIKAN: Ganti tabel ke 'siswa', kolom 'id_kelas', dan 'nama_siswa'
        $update = mysqli_query($mysqli, "UPDATE siswa
                                         SET tanggal_daftar='$tanggal_daftar', id_kelas='$id_kelas', nama_siswa='$nama_siswa', jenis_kelamin='$jenis_kelamin', alamat='$alamat', email='$email', whatsapp='$whatsapp'
                                         WHERE id_siswa='$id_siswa'")
                                         or die('Ada kesalahan pada query update tanpa foto : ' . mysqli_error($mysqli));
        
        if ($update) {
            header("location: ../../main.php?module=tampil_detail_siswa&id=$id_siswa&pesan=1");
            exit();
        }
    }
}
?>