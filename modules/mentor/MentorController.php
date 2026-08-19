<?php
/**
 * Fungsi untuk merender bagian informasi mentor pada kartu kelas.
 * Fungsi ini melakukan join antara tabel 'kelas' dan 'mentors' 
 * untuk menampilkan nama mentor yang bertugas.
 */
function renderMentorSection($id_kelas, $mysqli) {
    // Pastikan koneksi $mysqli tersedia
    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }

    // Query untuk mengambil nama mentor berdasarkan relasi id_mentor di tabel kelas
    $query = mysqli_query($mysqli, "SELECT mentors.nama 
                                    FROM kelas 
                                    JOIN mentors ON kelas.id_mentor = mentors.id 
                                    WHERE kelas.id_kelas = '$id_kelas'");
    
    $data = mysqli_fetch_assoc($query);

    // Menampilkan hasil ke layar
    if ($data && !empty($data['nama'])) {
        echo '<p class="text-muted small mb-0"><i class="fa-solid fa-user-tie me-2"></i> Mentor: ' . $data['nama'] . '</p>';
    } else {
        echo '<p class="text-muted small mb-0"><i class="fa-solid fa-user-tie me-2"></i> Belum ada mentor</p>';
    }
}
?>