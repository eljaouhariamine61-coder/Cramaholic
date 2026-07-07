<?php
require_once '../../../config-dbh/config.session.inc.php';
require_once '../../../config-dbh/dbh.inc.php';

// 1. Access Control
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "professor") {
    header("Location:../../../login/index(login).php?error=unauthorized");
    die();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {

//check if required keys exists before using them
if(!isset($_POST['id_student'],$_POST['id_prof'],$_POST['note'])){
    header("Location:../../../prof/index_prof_dashb.php?page=My Students&error=missing_data");
    exit();
}


    $id_student = $_POST['id_student'];
    $id_prof = $_POST['id_prof'];
    $module_name = $_POST['module_name'];
    $note = $_POST['note'];
      
    // FIXED: Added missing closing brace '}' for this IF block
    if(!is_numeric($note) || $note < 0 || $note > 20) {
        header("Location:../../../prof/index_prof_dashb.php?page=My Students&error=invalid_score");
        exit();
    } // <--- This was missing!
        
    try {
        // UPSERT Logic
        $query = "INSERT INTO exam (id_student, id_prof, module_name, note) 
                  VALUES (:id_student, :id_prof, :module_name, :note)
                  ON DUPLICATE KEY UPDATE note = :note, date_added = NOW()";

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":id_student", $id_student);
        $stmt->bindParam(":id_prof", $id_prof);
        $stmt->bindParam(":module_name", $module_name);
        $stmt->bindParam(":note", $note);

        $stmt->execute();

        header("Location:../../../prof/index_prof_dashb.php?page=My Students&status=success");      
        exit();

    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
} else {
    header("Location:../../../prof/index_prof_dashb.php?page=My Students&error=invalid_request");
    exit();
}