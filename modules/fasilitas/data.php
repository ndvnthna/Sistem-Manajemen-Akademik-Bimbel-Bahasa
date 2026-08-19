<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
                    $mysqli = $GLOBALS['mysqli'];
                    }

                    $query = mysqli_query($mysqli, "SELECT nama, kelas FROM data ORDER BY nama ASC");
                    
                    // Loop data jika ditemukan
                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) { ?>
                            <tr>
                                <td><?php echo $row['nama']; ?></td>
                                <td><?php echo $row['kelas']; ?></td>
                            </tr>
                        <?php 
                        }
                    } else { ?>
                        <tr>
                            <td colspan="2" class="text-center text-muted">Belum ada data di database.</td>
                        </tr>
                    <?php 
                    } 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>