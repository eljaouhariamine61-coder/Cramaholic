<?php
require_once '../../../config-dbh/config.session.inc.php';
require_once '../../../config-dbh/dbh.inc.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $new_status = $_GET['status'] == 1 ? 0 : 1;
    $stmt = $pdo->prepare("UPDATE course_materials SET submissions_open = ? WHERE id_material = ?");
    $stmt->execute([$new_status, $_GET['id']]);
}

header("Location: ../../../prof/index_prof_dashb.php?page=My Courses/Assignments");