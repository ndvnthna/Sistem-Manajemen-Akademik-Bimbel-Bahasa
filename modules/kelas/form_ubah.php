<!-- Form Ubah Data Kelas -->
<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-solid fa-chalkboard icon-title"></i>
        <h3>Kelas</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="?modules=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
                <li class="breadcrumb-item"><a href="?module=kelas" class="text-dark text-decoration-none">Kelas</a></li>
                <li class="breadcrumb-item" aria-current="page">Ubah</li>
            </ol>
        </nav>
    </div>
</div>

<?php
// mengecek data GET "id_kelas"
if (isset($_GET['id'])) {
    $id_kelas = $_GET['id'];

    // pastikan koneksi database tersedia
    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }

    // query untuk menampilkan data kelas berdasarkan id_kelas
    $query = mysqli_query($mysqli, "SELECT * FROM kelas WHERE id_kelas='$id_kelas'")
                                   or die('Ada kesalahan pada query tampil data : ' . mysqli_error($mysqli));
    // ambil data hasil query
    $data = mysqli_fetch_assoc($query);
}
?>

<div class="bg-white rounded-4 shadow-sm p-4 mb-4">
    <div class="alert alert-secondary rounded-4 mb-5" role="alert">
        <i class="fa-solid fa-pen-to-square me-2"></i> Ubah Data Kelas
    </div>
    <form action="modules/kelas/proses_ubah.php" method="post" class="needs-validation" novalidate>
        <div class="row">
            <input type="hidden" name="id_kelas" value="<?php echo $data['id_kelas']; ?>">

            <div class="mb-3">
                <label class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                <input type="text" name="nama_kelas" class="form-control" autocomplete="off" value="<?php echo $data['nama_kelas']; ?>" required>
                <div class="invalid-feedback">Nama kelas tidak boleh kosong.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="deskripsi" rows="5" class="form-control" autocomplete="off" required><?php echo $data['deskripsi']; ?></textarea>
                <div class="invalid-feedback">Deskripsi tidak boleh kosong.</div>
            </div>

            <!-- select mentor dan otomatis menampilkan bahasa yang diajar -->
            <div class="mb-3">
                <label class="form-label">Mentor <span class="text-danger">*</span></label>
                <select name="id_mentor" id="id_mentor" class="form-select" onchange="updateBahasa()" required>
                    <option value="" disabled>-- Pilih Mentor --</option>
                    <?php
                    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
                        $mysqli = $GLOBALS['mysqli'];
                    }
                    
                    // Mengambil id, nama, dan keahlian (bahasa yang diajar) dari tabel mentors
                    $query_mentor = mysqli_query($mysqli, "SELECT id, nama, keahlian FROM mentors ORDER BY nama ASC")
                                    or die('Error query mentor: ' . mysqli_error($mysqli));
                    
                    while ($data_mentor = mysqli_fetch_assoc($query_mentor)) {
                        // Cek apakah id mentor ini sama dengan id_mentor kelas yang sedang diubah
                        $selected = ($data_mentor['id'] == $data['id_mentor']) ? 'selected' : '';
                        
                        // Menyimpan data keahlian bahasa ke dalam atribut data-bahasa
                        echo "<option value='" . $data_mentor['id'] . "' data-bahasa='" . $data_mentor['keahlian'] . "' $selected>" . $data_mentor['nama'] . "</option>";
                    }
                    ?>
                </select>
                <div class="invalid-feedback">Silakan pilih mentor untuk kelas ini.</div>
            </div>

            <!-- MODIFIKASI: Ditambahkan ID "bahasa", readonly, dan styling abu-abu agar serasi dengan form entri -->
            <div class="mb-3">
                <label class="form-label">Bahasa <span class="text-danger">*</span></label>
                <input type="text" name="bahasa" id="bahasa" class="form-control" autocomplete="off" value="<?php echo $data['bahasa']; ?>" readonly required style="background-color: #e9ecef;">
                <div class="invalid-feedback">Bahasa otomatis terisi setelah memilih mentor.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Operasional <span class="text-danger">*</span></label>
                <select name="status_operasional" class="form-select" required>
                    <option value="Berjalan" <?php if($data['status_operasional']=='Berjalan') echo 'selected'; ?>>Berjalan</option>
                    <option value="Lulus" <?php if($data['status_operasional']=='Lulus') echo 'selected'; ?>>Lulus</option>
                </select>
                <div class="invalid-feedback">Pilih status operasional.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Paket Jadwal <span class="text-danger">*</span></label>
                <select name="paket_jadwal" class="form-select" required>
                    <option value="Paket A (Pagi)" <?php if($data['paket_jadwal']=='Paket A (Pagi)') echo 'selected'; ?>>Paket A (Pagi)</option>
                    <option value="Paket B (Siang)" <?php if($data['paket_jadwal']=='Paket B (Siang)') echo 'selected'; ?>>Paket B (Siang)</option>
                    <option value="Paket C (Malam)" <?php if($data['paket_jadwal']=='Paket C (Malam)') echo 'selected'; ?>>Paket C (Malam)</option>
                </select>
                <div class="invalid-feedback">Pilih paket jadwal.</div>
            </div>
        </div>

        <div class="pt-4 pb-2 mt-5 border-top">
            <div class="d-grid gap-3 d-sm-flex justify-content-md-start pt-1">
                <input type="submit" name="simpan" value="Simpan" class="btn btn-outline-brand px-4">
                <a href="?module=tampil_detail_kelas&id=<?php echo $data['id_kelas']; ?>" class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </div>
    </form>
</div>

<!-- SCRIPT JAVASCRIPT: Untuk sinkronisasi otomatis perubahan mentor ke input bahasa -->
<script>
function updateBahasa() {
    var selectMentor = document.getElementById("id_mentor");
    var inputBahasa = document.getElementById("bahasa");
    
    // Mengambil opsi mentor yang dipilih oleh user
    var selectedOption = selectMentor.options[selectMentor.selectedIndex];
    
    // Mengambil nilai atribut data-bahasa dari opsi tersebut
    var bahasaMentor = selectedOption.getAttribute("data-bahasa");
    
    // Memasukkan keahlian bahasa mentor ke dalam field input Bahasa
    if(bahasaMentor) {
        inputBahasa.value = bahasaMentor;
    } else {
        inputBahasa.value = "";
    }
}
</script>