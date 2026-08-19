<!-- Bagian Header (Breadcrumb, Judul, Pencarian & Tombol) -->
 <div class="d-flex flex-column flex-lg-row mb-4">
    <div class="flex-grow-1 d-flex align-items-center">
        <i class="fa-solid fa-user-tie icon-title fs-3 me-2"></i>
        <h3>Tambah Mentor</h3>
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

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="modules/mentor/proses_simpan.php" method="post">
            <div class="mb-3">
                <label>Nama Mentor</label>
                <input type="text" class="form-control" name="nama" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label>Keahlian</label>
                <input type="text" class="form-control" name="keahlian" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label>Bio</label>
                <textarea class="form-control" name="bio" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" name="simpan">Simpan</button>
            <a href="?module=mentor" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>