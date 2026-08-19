<?php
require_once "../../config/database.php";
if (isset($_POST['ubah'])) {

if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }
    $id       = $_POST['id'];
    $nama     = mysqli_real_escape_string($mysqli, $_POST['nama']);
    $keahlian = mysqli_real_escape_string($mysqli, $_POST['keahlian']);
    $bio      = mysqli_real_escape_string($mysqli, $_POST['bio']);
    
    $update = mysqli_query($mysqli, "UPDATE mentors SET nama='$nama', keahlian='$keahlian', bio='$bio' WHERE id='$id'");
    if ($update) header("location: ../../main.php?module=mentor&pesan=2");
}
?>