<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-regular fa-user icon-title"></i>
        <h3>Siswa</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="?module=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
                <li class="breadcrumb-item"><a href="?module=siswa" class="text-dark text-decoration-none">Siswa</a></li>
                <li class="breadcrumb-item" aria-current="page">Pencarian</li>
            </ol>
        </nav>
    </div>
</div>

<div class="mb-5">
    <div class="row flex-lg-row-reverse align-items-center">
        <div class="col-lg-5 col-xl-3">
            <a href="?module=siswa" class="btn btn-outline-secondary float-lg-end px-4 mb-4 mb-lg-0">
                <i class="fa-solid fa-angle-left me-2"></i> Kembali
            </a>
        </div>
        <div class="col-lg-7 col-xl-9">
            <form action="?module=tampil_pencarian_siswa" method="post" class="form-search needs-validation" novalidate>
                <input type="text" name="kata_kunci" class="form-control rounded-pill" placeholder="Cari Siswa ..." autocomplete="off" required>
                <div class="invalid-feedback">Masukan ID atau Nama Siswa yang ingin Anda cari.</div>
            </form>
        </div>
    </div>
</div>

<div class="row">
    <?php
    // mengecek data hasil submit dari form
    if (isset($_POST['kata_kunci'])) {

        if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }
        // ambil data hasil submit dari form dan amankan dari SQL Injection
        $kata_kunci = mysqli_real_escape_string($mysqli, trim($_POST['kata_kunci']));
    ?>
        <div class="col-12">
            <div class="alert alert-secondary rounded-4 mb-5" role="alert">
                <i class="fa-solid fa-hand-point-right me-2"></i> Hasil Pencarian <span class="fw-bold fst-italic">"<?php echo htmlspecialchars($kata_kunci); ?>"</span>
            </div>
        </div>

        <?php
        // sql statement untuk menampilkan data dari tabel "siswa" dan tabel "kelas" berdasarkan "kata_kunci"
        $query = mysqli_query($mysqli, "SELECT a.id_siswa, a.nama_siswa, a.foto_profil, b.nama_kelas 
                                FROM siswa as a 
                                LEFT JOIN kelas as b ON a.id_kelas = b.id_kelas 
                                WHERE a.nama_siswa LIKE '%$kata_kunci%' OR a.id_siswa LIKE '%$kata_kunci%'
                                ORDER BY a.id_siswa ASC")
                                or die('Ada kesalahan pada query tampil data : ' . mysqli_error($mysqli));
        
        // ambil jumlah data hasil query
        $rows = mysqli_num_rows($query);

        // cek hasil query jika data siswa ada
        if ($rows > 0) {
            // ambil data hasil query
            while ($data = mysqli_fetch_assoc($query)) { ?>
                <div class="col-lg-6 col-xl-3">
                    <div class="bg-white rounded-4 shadow-sm text-center p-4 p-lg-4-2 mb-4">
                        <div class="foto-profil mb-4">
                            <?php if (!empty($data['foto_profil'])): ?>
                                <img src="images/<?php echo $data['foto_profil']; ?>" alt="Foto Profil" class="img-fluid rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                            <?php else: ?>
                                <img src="images/default.png" alt="Foto Profil" class="img-fluid rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                        <h6><?php echo htmlspecialchars($data['nama_siswa']); ?></h6>
                        <p class="text-muted mb-4">
                            
                            <?php 
                            // Menggunakan operator null coalescing (??) untuk menangani nilai null
                            echo htmlspecialchars($data['nama_kelas'] ?? 'Belum ada kelas'); 
                            ?>
                            </p>
                            
                        <a href="?module=tampil_detail_siswa&id=<?php echo $data['id_siswa']; ?>" class="btn btn-outline-brand btn-sm px-4">
                            Detail <i class="fa-solid fa-angle-right ms-2"></i>
                        </a>
                    </div>
                </div>
            <?php
            }
        }
        // jika data siswa tidak ada
        else { ?>
            <div class="col-12">
                <i class="fa-regular fa-circle-question me-1"></i>
                Data siswa dengan kata kunci <span class="text-brand fst-italic px-2">"<?php echo htmlspecialchars($kata_kunci); ?>"</span> tidak ditemukan.
            </div>
    <?php
        }
    }
    ?>
</div> 