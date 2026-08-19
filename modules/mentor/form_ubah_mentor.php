<?php
if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }

$id = $_GET['id'];
$query = mysqli_query($mysqli, "SELECT * FROM mentors WHERE id='$id'");
$data  = mysqli_fetch_array($query);
?>
<div class="row">
    <div class="col-md-12">
        <h3 class="mt-3 mb-4"><i class="fa fa-edit"></i> Ubah Mentor</h3>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="modules/mentor/proses_ubah.php" method="post">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="mb-3">
                <label>Nama Mentor</label>
                <input type="text" class="form-control" name="nama" value="<?php echo $data['nama']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Keahlian</label>
                <input type="text" class="form-control" name="keahlian" value="<?php echo $data['keahlian']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Bio</label>
                <textarea class="form-control" name="bio" rows="3"><?php echo $data['bio']; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary" name="ubah">Ubah</button>
            <a href="?module=mentor" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>