<?php
require_once '../../../config-dbh/config.session.inc.php';
require_once '../../../config-dbh/dbh.inc.php';

if (isset($_GET['id']) && $_SESSION['role'] === 'professor') {
    $id = $_GET['id'];

    try {
        // 1. Get the file name first so we can delete it from the folder
        $stmt = $pdo->prepare("SELECT file_path FROM course_materials WHERE id_material = ? AND id_prof = ?");
        $stmt->execute([$id, $_SESSION['prof_num']]);
        $file = $stmt->fetch();

        if ($file) {
            $fullPath = __DIR__ . '/../../../uploads/courses/' . $file['file_path'];
            
            // 2. Delete file from the computer
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }

            // 3. Delete record from database
            $del = $pdo->prepare("DELETE FROM course_materials WHERE id_material = ?");
            $del->execute([$id]);
        }

        header("Location:../../../prof/index_prof_dashb.php?page=My Courses/Assignments&delete=success");
        exit();

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}else{
    header("Location:../../../prof/index_prof_dashb.php?page=My Courses/Assignments&delete=error");
    die();
}