<!-- Bagian Header (Breadcrumb, Judul, Pencarian & Tombol) -->
 <div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-solid fa-user-tie icon-title fs-3 me-2"></i>
        <h3>Mentor</h3>
    </div>
    <div class="ms-5 ms-lg-0 pt-lg-2">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-end mb-0">
                
                <li class="breadcrumb-item"><a href="?module=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
                <li class="breadcrumb-item"><a href="?module=mentor" class="text-dark text-decoration-none">Mentor</a></li>
                <li class="breadcrumb-item active" aria-current="page" class="text-dark text-decoration-none">Data</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Bagian Pencarian dan Tombol Entri -->
 <form action="?module=tampil_pencarian_mentor" method="post" class="mb-4">
    <div class="row">
        <div class="col-md-10">
            <input type="text" name="kata_kunci" class="form-control rounded-pill" placeholder="Cari Mentor ..." autocomplete="off" required>
        </div>
        <div class="col-md-2">
        <a href="?module=form_entri_mentor" class="btn btn-outline-primary rounded-pill w-100">
            <i class="fa-solid fa-plus" ></i> Entri Mentor
        </a>
    </div>
    </div>
</form>
    

<!-- Tabel Data Mentor -->
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Mentor</th>
                        <th>Keahlian</th>
                        <th>Bio</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Pastikan variabel $mysqli tersedia
                    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
                        $mysqli = $GLOBALS['mysqli'];
                    }

                    $query = mysqli_query($mysqli, "SELECT * FROM mentors ORDER BY id DESC");
                    
                    if ($query && mysqli_num_rows($query) > 0) {
                        $no = 1;
                        while ($data = mysqli_fetch_array($query)) {
                            echo "<tr>
                                    <td>{$no}</td>
                                    <td>{$data['nama']}</td>
                                    <td>{$data['keahlian']}</td>
                                    <td>{$data['bio']}</td>
                                    <td>
                                        <a href='?module=form_ubah_mentor&id={$data['id']}' class='btn btn-sm btn-info text-white'>
                                            <i class='fa-solid fa-edit'></i>
                                        </a>
                                        <a href='modules/mentor/proses_hapus.php?id={$data['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>
                                            <i class='fa-solid fa-trash'></i>
                                        </a>
                                    </td>
                                </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Data belum tersedia.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>