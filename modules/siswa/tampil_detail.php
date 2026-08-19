<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-regular fa-user icon-title fs-3 me-2"></i>
        <h3>Siswa</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-end mb-0">
                <li class="breadcrumb-item"><a href="?module=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
                <li class="breadcrumb-item"><a href="?module=siswa" class="text-dark text-decoration-none">Siswa</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
</div>

<?php
// Inisialisasi variabel data agar tidak null jika query gagal
$data = null;

// mengecek data GET "id"
if (isset($_GET['id'])) {
    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }
    // ambil data GET dari tombol detail
    $id_siswa = mysqli_real_escape_string($mysqli, $_GET['id']);

    // Menggunakan LEFT JOIN agar data siswa tetap muncul meskipun kelas bermasalah
    $query = mysqli_query($mysqli, "SELECT a.id_siswa, a.tanggal_daftar, a.id_kelas, a.nama_siswa, a.jenis_kelamin, a.alamat, a.email, a.whatsapp, a.foto_profil, b.nama_kelas 
                                    FROM siswa as a 
                                    LEFT JOIN kelas as b ON a.id_kelas=b.id_kelas 
                                    WHERE a.id_siswa='$id_siswa'")
                                    or die('Ada kesalahan pada query tampil data : ' . mysqli_error($mysqli));
    
    // ambil data hasil query
    $data = mysqli_fetch_assoc($query);
}

// Jika data ditemukan, tampilkan halaman detail
if ($data) { 
    $foto = (!empty($data['foto_profil'])) ? $data['foto_profil'] : 'default.png';
    ?>

    <div class="mb-5">
        <div class="d-grid gap-3 d-sm-flex flex-sm-row-reverse">
            <div class="d-grid gap-3 d-sm-flex">
                <a href="?module=form_ubah_siswa&id=<?php echo $data['id_siswa']; ?>" class="btn btn-outline-brand px-4">
                    <i class="fa-regular fa-pen-to-square me-2"></i> Ubah
                </a>
                <a href="modules/siswa/proses_hapus.php?id=<?php echo $data['id_siswa']; ?>" onclick="return confirm('Anda yakin ingin menghapus data siswa <?php echo $data['nama_siswa']; ?>?')" class="btn btn-outline-brand px-4">
                    <i class="fa-regular fa-trash-can me-2"></i> Hapus
                </a>
            </div>
            <a href="?module=siswa" class="btn btn-outline-secondary px-4 me-sm-auto">
                <i class="fa-solid fa-angle-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    <?php
    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] == 1) {
            echo '<div class="alert alert-success alert-dismissible rounded-4 fade show mb-4" role="alert">
                    <strong><i class="fa-solid fa-circle-check me-2"></i>Sukses!</strong> Data siswa berhasil diubah.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
        }
    }
    ?>

    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="alert alert-secondary rounded-4 mb-5" role="alert">
            <i class="fa-solid fa-list-ul me-2"></i> Detail Data Siswa
        </div>
        
        <div class="d-flex flex-column flex-xl-row">
            <div class="flex-shrink-0 text-center mb-5 mb-xl-0">
                <div class="foto-profil-detail">
                    <img src="images/<?php echo $foto; ?>" alt="Foto Profil" class="img-fluid rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                </div>
            </div>
            <div class="flex-grow-1 text-muted fw-light ms-xl-5">
                <div class="table-responsive">
                    <table class="table table-striped lh-lg">
                        <tr>
                            <td width="200">ID Siswa</td>
                            <td width="10">:</td>
                            <td class="text-dark fw-bold"><?php echo $data['id_siswa']; ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Daftar</td>
                            <td>:</td>
                            <td><?php echo (!empty($data['tanggal_daftar'])) ? tanggal_indo($data['tanggal_daftar']) : '-'; ?></td>
                        </tr>
                        <tr>
                            <td>Kelas</td>
                            <td>:</td>
                            <td><?php echo (!empty($data['nama_kelas'])) ? $data['nama_kelas'] : '<span class="text-danger">Belum Pilih Kelas</span>'; ?></td>
                        </tr>
                        <tr>
                            <td>Nama Lengkap</td>
                            <td>:</td>
                            <td><?php echo $data['nama_siswa']; ?></td>
                        </tr>
                        <tr>
                            <td>Jenis Kelamin</td>
                            <td>:</td>
                            <td><?php echo $data['jenis_kelamin']; ?></td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td>:</td>
                            <td><?php echo $data['alamat']; ?></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>:</td>
                            <td><?php echo $data['email']; ?></td>
                        </tr>
                        <tr> 
                            <td>WhatsApp</td>
                            <td>:</td>
                            <td><?php echo $data['whatsapp']; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php 
} else { 
    // Tampilan jika ID Siswa tidak ditemukan di database
    echo '<div class="alert alert-danger rounded-4 m-4" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i> <strong>Error!</strong> Data siswa tidak ditemukan atau ID tidak valid.
          </div>';
    echo '<a href="?module=siswa" class="btn btn-outline-secondary px-4 ms-4"><i class="fa-solid fa-angle-left me-2"></i>Kembali</a>';
} 
?>