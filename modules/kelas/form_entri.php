<!-- Form Entri Data Kelas -->
<div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-solid fa-chalkboard icon-title"></i>
        <h3>Kelas</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="?modules=dashboard" class="text-dark text-decoration-none">
                        <i class="fa-solid fa-house"></i>
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="?module=kelas" class="text-dark text-decoration-none">Kelas</a>
                </li>
                <li class="breadcrumb-item" aria-current="page">Entri</li>
            </ol>
        </nav>
    </div>
</div>

<div class="bg-white rounded-4 shadow-sm p-4 mb-4">
    <div class="alert alert-secondary rounded-4 mb-5" role="alert">
        <i class="fa-solid fa-pen-to-square me-2"></i> Entri Data Kelas
    </div>
    <form action="modules/kelas/proses_simpan.php" method="post" class="needs-validation" novalidate>
        <div class="row">
            <div class="mb-3">
                <label class="form-label">Nama Kelas 
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="nama_kelas" class="form-control" autocomplete="off" required>
                <div class="invalid-feedback">Nama kelas tidak boleh kosong.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi 
                    <span class="text-danger">*</span>
                </label>
                <textarea name="deskripsi" rows="5" class="form-control" autocomplete="off" required></textarea>
                <div class="invalid-feedback">Deskripsi tidak boleh kosong.</div>
            </div>

            <!-- select mentor dan otomatis menampilkan bahasa yang diajar -->
            <div class="mb-3">
                <label class="form-label">Mentor 
                    <span class="text-danger">*</span>
                </label>
                <select name="id_mentor" id="id_mentor" class="form-select" onchange="updateBahasa()" required>
                    <option value="" selected disabled>-- Pilih Mentor --</option>
                    <?php
                    // Pastikan variabel $mysqli tersedia
                    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
                        $mysqli = $GLOBALS['GLOBALS']['mysqli'];
                    }

                    // Mengambil id, nama, dan keahlian (bahasa yang diajar) dari tabel mentors
                    $query_mentor = mysqli_query($mysqli, "SELECT id, nama, keahlian 
                                                FROM mentors ORDER BY nama ASC")
                                                or die('Error query mentor: ' . mysqli_error($mysqli));
                        
                    while ($data_mentor = mysqli_fetch_assoc($query_mentor)) {
                        // Menyimpan data keahlian bahasa ke dalam atribut data-bahasa
                        echo "<option value='" . $data_mentor['id'] . "' data-bahasa='" . $data_mentor['keahlian'] . "'>" . $data_mentor['nama'] . "</option>";
                    }
                    ?>
                </select>
                <div class="invalid-feedback">Silakan pilih mentor untuk kelas ini.</div>
            </div>

            <!-- Field input untuk menampilkan bahasa yang diajar oleh mentor yang dipilih -->
            <div class="mb-3">
                <label class="form-label">Bahasa <span class="text-danger">*</span></label>
                <input type="text" name="bahasa" id="bahasa" class="form-control" autocomplete="off" readonly required style="background-color: #e9ecef;">
                <div class="invalid-feedback">Bahasa otomatis terisi setelah memilih mentor.</div>
            </div>

            <!-- Field input untuk status operasional kelas -->
            <div class="mb-3">
                <label class="form-label">Status Operasional <span class="text-danger">*</span></label>
                <select name="status_operasional" class="form-select" required>
                    <option value="" selected disabled>-- Pilih Status --</option>
                    <option value="Berjalan">Berjalan</option>
                    <option value="Lulus">Lulus</option>
                </select>
                <div class="invalid-feedback">Silakan pilih status operasional.</div>
            </div>

            <!-- Field input untuk paket jadwal kelas -->
            <div class="mb-3">
                <label class="form-label">Paket Jadwal <span class="text-danger">*</span></label>
                <select name="paket_jadwal" class="form-select" required>
                    <option value="" selected disabled>-- Pilih Paket Jadwal --</option>
                    <option value="Paket A (Pagi)">Paket A (Pagi)</option>
                    <option value="Paket B (Siang)">Paket B (Siang)</option>
                    <option value="Paket C (Malam)">Paket C (Malam)</option>
                </select>
                <div class="invalid-feedback">Silakan pilih paket jadwal.</div>
            </div>
        </div>

        <!-- Bagian tombol simpan dan batal -->
        <div class="pt-4 pb-2 mt-5 border-top">
            <div class="d-grid gap-3 d-sm-flex justify-content-md-start pt-1">
                <input type="submit" name="simpan" value="Simpan" class="btn btn-outline-brand px-4">
                <a href="?module=kelas" class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </div>
    </form>
</div>

<!-- Script untuk mengupdate field Bahasa berdasarkan mentor yang dipilih -->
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