<?php
require_once '../../../../config-dbh/config.session.inc.php';
require_once '../../../../config-dbh/dbh.inc.php';

if (isset($_GET['id']) && $_SESSION['role'] === 'student') {
    $submission_id = $_GET['id'];
    $student_id = $_SESSION['student_num'];
    $module = $_GET['module'];

    try {
        // 1. Verify the student actually owns this submission
        $stmt = $pdo->prepare("SELECT file_path FROM student_submissions WHERE id_submission = ? AND id_student = ?");
        $stmt->execute([$submission_id, $student_id]);
        $sub = $stmt->fetch();

        if ($sub) {
            $filePath = __DIR__ . '/../../../../uploads/submissions/' . $sub['file_path'];
            
            // 2. Delete the physical file
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // 3. Remove the record from the database
            $del = $pdo->prepare("DELETE FROM student_submissions WHERE id_submission = ?");
            $del->execute([$submission_id]);
            
            header("Location:../../../../student/index_stud_dashb.php?page=ViewModule&module=$module&delete=success");
            exit();
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}