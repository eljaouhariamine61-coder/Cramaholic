<?php
require_once '../../../config-dbh/config.session.inc.php';
require_once '../../../config-dbh/dbh.inc.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION['role'] === 'professor') {
    $id = $_POST['id_material'];
    // Use trim() to prevent users from just entering spaces
    $title = trim($_POST['title']);
    $description = $_POST['description'];

    if(empty($title)){
                header('location:../../../prof/index_prof_dashb.php?page=edit_materiel&id='.$id.'&error=empty_title');
                exit();
            }

    try {
        
        // If a new file is uploaded
        if (!empty($_FILES['course_file']['name'])) {
            $fileName = time() . "_" . $_FILES['course_file']['name'];
            $targetDir = "../../../../uploads/courses/";
            move_uploaded_file($_FILES['course_file']['tmp_name'], $targetDir . $fileName);
            
            $query = "UPDATE course_materials SET title = ?, description = ?, file_path = ? WHERE id_material = ? AND id_prof = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$title, $description, $fileName, $id, $_SESSION['prof_num']]);
            $_SESSION['course_title'] = htmlspecialchars($title)  ;
        } else {
            // Update only text fields
            $query = "UPDATE course_materials SET title = ?, description = ? WHERE id_material = ? AND id_prof = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$title, $description, $id, $_SESSION['prof_num']]);
             $_SESSION['course_title'] = htmlspecialchars($title)  ;
        }

        header("Location: ../../../prof/index_prof_dashb.php?page=My Courses/Assignments&edit=success");
    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
} else {
    header("Location: ../../../prof/index_prof_dashb.php?page=My Courses/Assignments&edit=error");
}