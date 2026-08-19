<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-solid fa-user-tie icon-title fs-3 me-2"></i>
        <h3>Mentor</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?module=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
                <li class="breadcrumb-item"><a href="?module=mentor" class="text-dark text-decoration-none">Mentor</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pencarian</li>
            </ol>
        </nav>
    </div>
</div>

<div class="mb-5">
    <div class="row flex-lg-row-reverse align-items-center">
        <div class="col-lg-5 col-xl-3">
            <a href="?module=mentor" class="btn btn-outline-secondary float-lg-end px-4 mb-4 mb-lg-0">
                <i class="fa-solid fa-angle-left me-2"></i> Kembali
            </a>
        </div>
        <div class="col-lg-7 col-xl-9">
            <form action="?module=tampil_pencarian_mentor" method="post" class="form-search">
                <input type="text" name="kata_kunci" class="form-control rounded-pill" placeholder="Cari Mentor ..." autocomplete="off" required>
            </form>
        </div>
    </div>
</div>

<div class="row">
    <?php
    if (isset($_POST['kata_kunci'])) {
        $kata_kunci = $_POST['kata_kunci'];
        if (!isset($mysqli) && isset($GLOBALS['mysqli'])) { $mysqli = $GLOBALS['mysqli']; }
    ?>
    <div class="col-12">
        <div class="alert alert-secondary rounded-4 mb-5" role="alert">
            <i class="fa-solid fa-hand-point-right me-2"></i> Hasil Pencarian <span class="fw-bold fst-italic">"<?php echo htmlspecialchars($kata_kunci); ?>"</span>
        </div>
    </div>

    <?php
        $query = mysqli_query($mysqli, "SELECT * FROM mentors WHERE nama LIKE '%$kata_kunci%' OR keahlian LIKE '%$kata_kunci%' ORDER BY nama ASC");
        
        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_assoc($query)) { ?>
                <div class="col-lg-6 col-xl-3">
                    <div class="bg-white rounded-4 shadow-sm text-center p-4 mb-4">
                        <div class="foto-profil mb-2">
                            <i class="fa-solid fa-user-tie fa-3x text-secondary"></i>
                        </div>
                        <p class="text-muted mb-2">Mentor</p>
                        <h6 class="mb-4 fw-bold"><?php echo $data['nama']; ?></h6>
                        
                        <a href="?module=form_ubah_mentor&id=<?php echo $data['id']; ?>" class="btn btn-outline-primary btn-sm px-4">
                            Detail <i class="fa-solid fa-angle-right ms-2"></i>
                        </a>
                    </div>
                </div>
            <?php }
        } else { ?>
            <div class="col-12">
                <i class="fa-regular fa-circle-question me-1"></i>
                Data mentor dengan kata kunci "<?php echo htmlspecialchars($kata_kunci); ?>" tidak ditemukan.
            </div>
    <?php }
    } ?>
</div>