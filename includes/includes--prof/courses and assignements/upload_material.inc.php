<?php
require_once '../../../config-dbh/config.session.inc.php';
require_once '../../../config-dbh/dbh.inc.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['course_file'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $module = $_SESSION['module_name'];
    $prof_id =$_SESSION["prof_num"];

    // File handling
    $file = $_FILES['course_file'];
    $fileName = time() . '_' . $file['name']; // Prevent duplicates
    // Using __DIR__ helps PHP find the folder relative to the current script file
    $fileDestination = __DIR__ . '/../../../uploads/courses/' . $fileName;
         
    
         if(empty($file['name']) || empty($title)){
          header("Location:../../../prof/index_prof_dashb.php?page=My Courses/Assignments&upload=error");
          die();}

          

    if (move_uploaded_file($file['tmp_name'], $fileDestination)) {
        try {
            $query = "INSERT INTO course_materials (module_name, id_prof, title, description, file_path) 
                      VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$module, $prof_id, $title, $desc, $fileName]);

            header("Location:../../../prof/index_prof_dashb.php?page=My Courses/Assignments&upload=success");
            die();
        } catch (PDOException $e) {
            die("Database error: " . $e->getMessage());
        }
    }
} else {
    header("Location:../../../prof/index_prof_dashb.php?page=My Courses/Assignments&upload=error");
    die();
}

