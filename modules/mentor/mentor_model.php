<?php
function getMentorsByCourse($course_id, $mysqli) {
    $sql = "SELECT m.nama, m.keahlian FROM mentors m
            JOIN course_mentor cm ON m.id = cm.mentor_id
            WHERE cm.course_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    return $stmt->get_result();
}
?>