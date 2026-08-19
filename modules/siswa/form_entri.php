<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-regular fa-user icon-title"></i>
        <h3>Siswa</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="?modules=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
                <li class="breadcrumb-item"><a href="?module=siswa" class="text-dark text-decoration-none">Siswa</a></li>
                <li class="breadcrumb-item" aria-current="page">Entri</li>
            </ol>
        </nav>
    </div>
</div>

<div class="bg-white rounded-4 shadow-sm p-4 mb-4">
    <div class="alert alert-secondary rounded-4 mb-5" role="alert">
        <i class="fa-solid fa-pen-to-square me-2"></i> Entri Data Siswa
    </div>

    <form action="modules/siswa/proses_simpan.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="row">
            <div class="col-xl-6">
                <div class="row g-0">
                    <div class="mb-3 col-xl-6 pe-xl-3">
                        <?php
                        // Logika ID Otomatis
                        if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
                            $mysqli = $GLOBALS['mysqli'];
                        }

                        $query = mysqli_query($mysqli, "SELECT RIGHT(id_siswa,5) as nomor FROM siswa ORDER BY id_siswa DESC LIMIT 1")
                            or die('Error query ID: ' . mysqli_error($mysqli));
                        $rows = mysqli_num_rows($query);
                        $nomor_urut = ($rows <> 0) ? mysqli_fetch_assoc($query)['nomor'] + 1 : 1;
                        $id_siswa = "ID-" . str_pad($nomor_urut, 5, "0", STR_PAD_LEFT);
                        ?>
                        <label class="form-label">ID Siswa <span class="text-danger">*</span></label>
                        <input type="text" name="id_siswa" class="form-control" value="<?php echo $id_siswa; ?>" readonly>
                    </div>

                    <div class="mb-3 col-xl-6 pe-xl-3">
                        <label class="form-label">Tanggal Daftar <span class="text-danger">*</span></label>
                        <input type="text" name="tanggal_daftar" class="form-control datepicker" autocomplete="off" required>
                    </div>
                </div>

                <div class="mb-3 pe-xl-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" class="form-control" autocomplete="off" required>
                </div>

                <div class="mb-3 pe-xl-3">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="mb-3 ps-xl-3">
                    <label class="form-label">Kelas <span class="text-danger">*</span></label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <?php
                        // PERBAIKAN: Memanggil data kelas secara rapi tanpa duplikasi tag select
                        $query_kelas = mysqli_query($mysqli, "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC")
                            or die('Error query kelas: ' . mysqli_error($mysqli));
                        while ($data_kelas = mysqli_fetch_assoc($query_kelas)) {
                            echo "<option value='" . $data_kelas['id_kelas'] . "'>" . $data_kelas['nama_kelas'] . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3 ps-xl-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3 ps-xl-3">
                    <label class="form-label">WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" name="whatsapp" class="form-control" required>
                </div>

                <div class="mb-3 ps-xl-3">
                    <label class="form-label">Foto Profil <span class="text-danger">*</span></label>
                    <input type="file" accept=".jpg, .jpeg, .png" name="foto" class="form-control" required>
                </div>
            </div>

            <div class="col-12">
                <div class="mb-3">
                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea name="alamat" rows="3" class="form-control" required></textarea>
                </div>
            </div>
        </div>

        <div class="pt-4 pb-2 mt-3 border-top">
            <input type="submit" name="simpan" value="Simpan" class="btn btn-outline-brand px-4">
            <a href="?module=siswa" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>