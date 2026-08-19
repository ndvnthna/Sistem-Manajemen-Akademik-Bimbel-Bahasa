<?php
// Pastikan koneksi $mysqli tersedia
if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
    $mysqli = $GLOBALS['mysqli'];
}

// Query untuk mengambil jumlah siswa per bahasa secara dinamis
$query_statistik = mysqli_query($mysqli, "
    SELECT bahasa, COUNT(s.id_siswa) as total 
    FROM kelas k 
    LEFT JOIN siswa s ON k.id_kelas = s.id_kelas 
    GROUP BY bahasa
");

// Membuat array untuk menyimpan statistik
$statistik = [];
while ($row = mysqli_fetch_assoc($query_statistik)) {
    $statistik[$row['bahasa']] = $row['total'];
}
?>

<!-- Menampilkan data statistik di dashboard -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <i class="fa-solid fa-chart-simple icon-title me-3"></i>
        <h2 class="mb-0 fw-bold">Dashboard</h2>
    </div>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="?module=dashboard" class="text-dark text-decoration-none"><i class="fa-solid fa-house"></i></a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>
</div>

<!-- Menampilkan statistik untuk kelas Bahasa Inggris -->
<div class="row">
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card shadow border-start border-primary border-5 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-language fa-3x text-primary opacity-50"></i>
                    <div class="ms-4">
                        <h6 class="text-uppercase text-muted mb-1">Kelas Bahasa Inggris</h6>
                        <h2 class="fw-bold mb-0"><?php echo $statistik['Bahasa Inggris'] ?? 0; ?> Siswa</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menampilkan statistik untuk kelas Bahasa Arab -->
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card shadow border-start border-success border-5 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-book-quran fa-3x text-success opacity-50"></i>
                    <div class="ms-4">
                        <h6 class="text-uppercase text-muted mb-1">Kelas Bahasa Arab</h6>
                        <h2 class="fw-bold mb-0"><?php echo $statistik['Bahasa Arab'] ?? 0; ?> Siswa</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Menampilkan informasi sistem -->
<div class="row mt-2">
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body">
                <div class="d-flex align-items-start">
                    <i class="fa-solid fa-circle-info text-secondary mt-1 me-3"></i>
                    <div>
                        <h6 class="mb-1">Informasi Sistem</h6>
                        <p class="small text-muted mb-0">Statistik ini dihitung secara real-time dari database siswa berdasarkan kelas bahasa yang aktif.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>