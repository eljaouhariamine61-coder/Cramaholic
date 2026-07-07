<?php
require_once '../../../../config-dbh/config.session.inc.php';
require_once '../../../../config-dbh/dbh.inc.php';

if(!isset($_SESSION["user_id"]) || $_SESSION["role"] != 'student'){
    header("Location:../../../../login/index(login).php?error=unauthorized");
    die();
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['submission_file'])){
    $material_id = $_POST['id_material']; 
    $id_prof = $_POST['id_prof'];
    $module_name = $_POST['module_name'];
    $student_id = $_SESSION['student_num'];

    try {
        // --- SECURITY CHECK: Verify if submissions are actually open ---
        $checkStatus = $pdo->prepare("SELECT submissions_open FROM course_materials WHERE id_material = ?");
        $checkStatus->execute([$material_id]);
        $material = $checkStatus->fetch();

        if (!$material || $material['submissions_open'] == 0) {
            // Redirect with a specific error if they tried to bypass the UI
            header("Location:../../../../student/index_stud_dashb.php?page=ViewModule&module=".urlencode($module_name)."&error=deadline_passed");
            die();
        }
        // --- END OF SECURITY CHECK ---

        $file = $_FILES['submission_file'];
        $fileName = time() . '_' . $file['name'];
        $fileDestination = __DIR__ . '/../../../../uploads/submissions/' . $fileName;

        if(move_uploaded_file($file['tmp_name'], $fileDestination)){
            $query = "INSERT INTO student_submissions (id_material, id_student, id_prof, module_name, file_path) 
                      VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$material_id, $student_id, $id_prof, $module_name, $fileName]);

            header("Location:../../../../student/index_stud_dashb.php?page=ViewModule&module=".urlencode($module_name)."&submit=success");
            die();
        }
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
} else {
    header("Location:../../../../student/index_stud_dashb.php?page=courses&submit=error");
    die();
}