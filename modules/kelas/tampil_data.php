<?php
// Panggil Controller Mentor (keluar 1 folder ke modules lalu masuk ke mentor)
require_once 'modules/mentor/MentorController.php'; 
?>

<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-solid fa-chalkboard icon-title"></i>
        <h3>Kelas</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="?module=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
                <li class="breadcrumb-item"><a href="?module=kelas" class="text-dark text-decoration-none">Kelas</a></li>
                <li class="breadcrumb-item" aria-current="page">Data</li>
            </ol>
        </nav>
    </div>
</div>

<div class="mb-5">
    <div class="row flex-lg-row-reverse align-items-center">
        <div class="col-lg-5 col-xl-3">
            <a href="?module=form_entri_kelas" class="btn btn-outline-brand float-lg-end px-4 mb-4 mb-lg-0">
                <i class="fa-solid fa-plus me-2"></i> Entri Kelas
            </a>
        </div>
        <div class="col-lg-7 col-xl-9">
            <form action="?module=tampil_pencarian_kelas" method="post" class="form-search needs-validation" novalidate>
                <input type="text" name="kata_kunci" class="form-control rounded-pill" placeholder="Cari Kelas ..." autocomplete="off" required>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 1) {
        echo '<div class="alert alert-success alert-dismissible rounded-4 fade show mb-4" role="alert">
                <strong><i class="fa-solid fa-circle-check me-2"></i>Sukses!</strong> Data kelas berhasil disimpan.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
    } elseif ($_GET['pesan'] == 2) {
        echo '<div class="alert alert-success alert-dismissible rounded-4 fade show mb-4" role="alert">
                <strong><i class="fa-solid fa-circle-check me-2"></i>Sukses!</strong> Data kelas berhasil dihapus.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
    }
}
?>

<div class="row">
    <?php
    $paginasi_halaman = (isset($_GET['paginasi'])) ? (int) $_GET['paginasi'] : 1;
    $batas = 8;
    $batas_awal = ($paginasi_halaman - 1) * $batas;
    
    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }

    // Query untuk mengambil seluruh data kelas agar id_mentor tersedia untuk fungsi render
    $query = mysqli_query($mysqli, "SELECT * FROM kelas 
                                    ORDER BY id_kelas DESC LIMIT $batas_awal, $batas")
             or die('Error query : ' . mysqli_error($mysqli));
    
    $rows = mysqli_num_rows($query);

    if ($rows > 0) {
        while ($data = mysqli_fetch_assoc($query)) { 
            $id_kelas_aktif = $data['id_kelas'];
    ?>
            <div class="col-lg-6 col-xl-3">
                <div class="bg-white rounded-4 shadow-sm text-center p-4 mb-4">
                    <div class="foto-profil mb-2">
                        <i class="fa-solid fa-chalkboard icon-widget-kelas"></i>
                    </div>
                    <p class="text-muted mb-2">Kelas</p>
                    <h6 class="mb-4"><?php echo $data['nama_kelas']; ?></h6>

                    <div class="mb-3 text-start">
                        <?php renderMentorSection($id_kelas_aktif, $mysqli); ?>
                    </div>

                    <a href="?module=tampil_detail_kelas&id=<?php echo $id_kelas_aktif; ?>" class="btn btn-outline-brand btn-sm px-4">
                        Detail <i class="fa-solid fa-angle-right ms-2"></i>
                    </a>
                </div>
            </div>
    <?php 
        } 
        
        // Paginasi
        $query_jml = mysqli_query($mysqli, "SELECT id_kelas FROM kelas");
        $jumlah_data = mysqli_num_rows($query_jml);
        $jumlah_paginasi = ceil($jumlah_data / $batas);
    ?>

        <div class="col-12 mt-4 text-center text-muted">
            Halaman <?php echo $paginasi_halaman; ?> dari <?php echo $jumlah_paginasi; ?>
        </div>

    <?php } else { ?>
        <div class="col-12 text-center">Tidak ada data kelas yang tersedia.</div>
    <?php } ?>
</div>     