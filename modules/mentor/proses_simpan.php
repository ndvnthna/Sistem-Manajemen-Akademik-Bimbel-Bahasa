<?php
require_once "../../config/database.php";
if (isset($_POST['simpan'])) {

if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }
    $nama     = mysqli_real_escape_string($mysqli, $_POST['nama']);
    $keahlian = mysqli_real_escape_string($mysqli, $_POST['keahlian']);
    $bio      = mysqli_real_escape_string($mysqli, $_POST['bio']);
    
    $insert = mysqli_query($mysqli, "INSERT INTO mentors (nama, keahlian, bio) VALUES('$nama', '$keahlian', '$bio')");
    if ($insert) header("location: ../../main.php?module=mentor&pesan=1");
}
?>