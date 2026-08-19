<?php
// Pastikan koneksi database tersedia
if (!isset($mysqli)) {
    require_once "config/database.php";
}

// Mengambil data berdasarkan ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id_siswa = mysqli_real_escape_string($mysqli, $_GET['id']);
    
    $query = mysqli_query($mysqli, "SELECT * FROM siswa WHERE id_siswa='$id_siswa'");
    $data  = mysqli_fetch_assoc($query);
}
?>

<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-regular fa-user icon-title"></i>
        <h3>Siswa</h3>
    </div>
</div>

<div class="bg-white rounded-4 shadow-sm p-4 mb-4">
    <div class="alert alert-secondary rounded-4 mb-5" role="alert">
        <i class="fa-solid fa-pen-to-square me-2"></i> Ubah Data Siswa
    </div>

    <form action="modules/siswa/proses_ubah.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        
        <input type="hidden" name="id_siswa" value="<?php echo $data['id_siswa'] ?? ''; ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Daftar <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_daftar" class="form-control" value="<?php echo $data['tanggal_daftar'] ?? ''; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $data['nama_siswa'] ?? ''; ?>" required>
            </div>
        </div>

        <div class="mb-3">
    <label class="form-label">Pilih Kelas <span class="text-danger">*</span></label>
    <select name="kelas" class="form-select" required>
        <option value="" disabled>-- Pilih Kelas --</option>
        <?php
        // Mengambil daftar kelas dari database untuk dropdown
        $query_kelas = mysqli_query($mysqli, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
        while ($row_kelas = mysqli_fetch_assoc($query_kelas)) {
            // Logika agar kelas siswa saat ini terpilih otomatis (selected)
            $selected = (isset($data['id_kelas']) && $row_kelas['id_kelas'] == $data['id_kelas']) ? 'selected' : '';
            echo "<option value='".$row_kelas['id_kelas']."' $selected>".$row_kelas['nama_kelas']."</option>";
        }
        ?>
    </select>
    <div class="invalid-feedback">Pilih kelas siswa.</div>
</div>

        <div class="mb-3">
            <label class="form-label d-block">Jenis Kelamin <span class="text-danger">*</span></label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="lk" value="Laki-laki" <?php echo (isset($data['jenis_kelamin']) && $data['jenis_kelamin'] == 'Laki-laki') ? 'checked' : ''; ?> required>
                <label class="form-check-label" for="lk">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="pr" value="Perempuan" <?php echo (isset($data['jenis_kelamin']) && $data['jenis_kelamin'] == 'Perempuan') ? 'checked' : ''; ?> required>
                <label class="form-check-label" for="pr">Perempuan</label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat <span class="text-danger">*</span></label>
            <textarea name="alamat" class="form-control" rows="3" required><?php echo $data['alamat'] ?? ''; ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="<?php echo $data['email'] ?? ''; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">WhatsApp <span class="text-danger">*</span></label>
                <input type="text" name="whatsapp" class="form-control" value="<?php echo $data['whatsapp'] ?? ''; ?>" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Foto Profil Saat Ini</label>
            <div class="mb-2">
                <?php if (!empty($data['foto_profil'])): ?>
                    <img src="images/<?php echo $data['foto_profil']; ?>" alt="Foto" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                <?php else: ?>
                    <p class="text-muted small">Tidak ada foto.</p>
                <?php endif; ?>
            </div>
            <label class="form-label">Pilih Foto Baru *(Kosongkan jika tidak ingin diubah)</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <div class="pt-4 border-top">
            <button type="submit" name="simpan" class="btn btn-outline-brand px-4">Simpan Perubahan</button>
            <a href="main.php?module=siswa" class="btn btn-outline-secondary px-4">Batal</a>
        </div>

    </form>
</div>