<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-regular fa-user icon-title fs-3 me-2"></i>
        <h3>Siswa</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?module=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
                <li class="breadcrumb-item"><a href="?module=siswa" class="text-dark text-decoration-none">Siswa</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data</li>
            </ol>
        </nav>
    </div>
</div>

<div class="mb-5">
    <div class="row flex-lg-row-reverse align-items-center">
        <div class="col-lg-5 col-xl-3 text-lg-end">
            <a href="?module=form_entri_siswa" class="btn btn-outline-brand px-4 mb-4 mb-lg-0">
                <i class="fa-solid fa-plus me-2"></i> Entri Siswa
            </a>
        </div>
        <div class="col-lg-7 col-xl-9">
            <form action="?module=tampil_pencarian_siswa" method="post" class="form-search needs-validation" novalidate>
                <input type="text" name="kata_kunci" class="form-control rounded-pill" placeholder="Cari Siswa ..." autocomplete="off" required>
            </form>
        </div>
    </div>
</div>

<div class="row">
    <?php
    // Logika Paginasi
    $paginasi_halaman = (isset($_GET['paginasi'])) ? (int) $_GET['paginasi'] : 1;
    $batas = 8;
    $batas_awal = ($paginasi_halaman - 1) * $batas;

    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }

    // QUERY UTAMA
    // Jika data masih kosong, pastikan id_kelas di tabel siswa TIDAK KOSONG atau gunakan LEFT JOIN jika kelas belum diset
    $query = mysqli_query($mysqli, "SELECT a.id_siswa, a.id_kelas, a.nama_siswa, a.foto_profil, b.nama_kelas 
                                    FROM siswa as a 
                                    LEFT JOIN kelas as b ON a.id_kelas = b.id_kelas
                                    ORDER BY a.id_siswa DESC LIMIT $batas_awal, $batas")
                                    or die('Error query: ' . mysqli_error($mysqli));
    
    $rows = mysqli_num_rows($query);

    if ($rows > 0) {
        while ($data = mysqli_fetch_assoc($query)) { 
            // Cek jika foto kosong, beri gambar default
            $foto = (!empty($data['foto_profil'])) ? $data['foto_profil'] : 'default.png';
            ?>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="bg-white rounded-4 shadow-sm text-center p-4 h-100 d-flex flex-column align-items-center justify-content-center">
                    <div class="foto-profil mb-3">
                        <img src="images/<?php echo $foto; ?>" alt="Foto Profil" class="img-fluid rounded-circle shadow-sm" style="width:110px; height:110px; object-fit:cover;">
                    </div>
                    <h5 class="fw-bold mb-1 text-dark text-truncate w-100"><?php echo $data['nama_siswa']; ?></h5>
                    <p class="text-muted small mb-4"><?php echo (!empty($data['nama_kelas'])) ? $data['nama_kelas'] : 'Belum Pilih Kelas'; ?></p>
                    
                    <a href="?module=tampil_detail_siswa&id=<?php echo $data['id_siswa']; ?>" class="btn btn-outline-brand btn-sm px-4 rounded-pill mt-auto">
                        Detail <i class="fa-solid fa-angle-right ms-1"></i>
                    </a>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12 text-center py-5">
            <div class="text-muted">Tidak ada data siswa yang tersedia saat ini.</div>
        </div>
    <?php } ?>
</div>