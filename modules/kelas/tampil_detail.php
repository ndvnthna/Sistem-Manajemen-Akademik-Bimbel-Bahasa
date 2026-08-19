<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-solid fa-chalkboard icon-title"></i>
        <h3>Kelas</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="?modules=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
                <li class="breadcrumb-item"><a href="?modules=kelas" class="text-dark text-decoration-none">Kelas</a></li>
                <li class="breadcrumb-item" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
</div>

<?php
// mengecek data GET "id"
if (isset($_GET['id'])) {
    $id_kelas = $_GET['id'];
    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }
    
    // PERBAIKAN QUERY: Menggunakan LEFT JOIN agar kolom 'nama' dari tabel 'mentors' bisa diambil
    $query = mysqli_query($mysqli, "SELECT kelas.*, mentors.nama AS nama_mentor 
                                    FROM kelas 
                                    LEFT JOIN mentors ON kelas.id_mentor = mentors.id 
                                    WHERE kelas.id_kelas='$id_kelas'");
    $data  = mysqli_fetch_array($query);
}
?>

<?php if (isset($data) && !empty($data)): ?>
<div class="mb-5">
    <div class="d-grid gap-3 d-sm-flex flex-sm-row-reverse">
        <div class="d-grid gap-3 d-sm-flex">
            <a href="?module=form_ubah_kelas&id=<?php echo $data['id_kelas']; ?>" class="btn btn-outline-brand px-4">
                <i class="fa-regular fa-pen-to-square me-2"></i> Ubah
            </a>
            <a href="modules/kelas/proses_hapus.php?id=<?php echo $data['id_kelas']; ?>" onclick="return confirm('Anda yakin ingin menghapus data kelas <?php echo $data['nama_kelas']; ?>?')" class="btn btn-outline-brand px-4">
                <i class="fa-regular fa-trash-can me-2"></i> Hapus
            </a>
        </div>
        <a href="?module=kelas" class="btn btn-outline-secondary px-4 me-sm-auto">
            <i class="fa-solid fa-angle-left me-2"></i> Kembali
        </a>
    </div>
</div>
<?php endif; ?>

<?php
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 1) {
        echo '<div class="alert alert-success alert-dismissible rounded-4 fade show mb-4" role="alert">
                <strong><i class="fa-solid fa-circle-check me-2"></i>Sukses!</strong> Data kelas berhasil diubah.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
    }
}
?>

<?php if (isset($data) && !empty($data)): ?>
<div class="bg-white rounded-4 shadow-sm p-4 mb-4">
    <div class="alert alert-secondary rounded-4 mb-5" role="alert">
        <i class="fa-solid fa-list-ul me-2"></i> Detail Data Kelas
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <h6 class="text-muted fw-light mb-2">Nama Kelas</h6>
            <p class="mb-4 fw-bold"><?php echo $data['nama_kelas']; ?></p>

            <!-- MODIFIKASI: Menampilkan Nama Mentor Hasil dari LEFT JOIN -->
            <h6 class="text-muted fw-light mb-2">Mentor</h6>
            <p class="mb-4 fw-bold text-brand">
                <?php echo isset($data['nama_mentor']) && !empty($data['nama_mentor']) ? $data['nama_mentor'] : '-'; ?>
            </p>

            <h6 class="text-muted fw-light mb-2">Bahasa</h6>
            <p class="mb-4 fw-bold"><?php echo $data['bahasa']; ?></p>
        </div>

        <div class="col-md-6">
            <h6 class="text-muted fw-light mb-2">Status Operasional</h6>
            <p class="mb-4">
                <?php 
                $badge = ($data['status_operasional'] == 'Berjalan') ? 'bg-success' : 'bg-secondary';
                echo "<span class='badge $badge'>" . $data['status_operasional'] . "</span>";
                ?>
            </p>

            <h6 class="text-muted fw-light mb-2">Paket Jadwal</h6>
            <p class="mb-4 fw-bold"><?php echo $data['paket_jadwal']; ?></p>
            
            <h6 class="text-muted fw-light mb-2">Deskripsi</h6>
            <p class="mb-4 fw-light text-justify"><?php echo $data['deskripsi']; ?></p>
        </div>
    </div>
<?php endif; ?>