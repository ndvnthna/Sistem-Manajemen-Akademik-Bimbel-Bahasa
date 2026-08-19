<?php
require_once "../../config/database.php";
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (!isset($mysqli) && isset($GLOBALS['mysqli'])) {
        $mysqli = $GLOBALS['mysqli'];
    }
    
    $delete = mysqli_query($mysqli, "DELETE FROM mentors WHERE id='$id'");
    if ($delete) header("location: ../../main.php?module=mentor&pesan=3");
}
?>