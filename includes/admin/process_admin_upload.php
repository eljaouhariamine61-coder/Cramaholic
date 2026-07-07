<?php
require_once '../../config-dbh/dbh.inc.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['schedule_file'])) {
    $prof_id = $_POST['prof_id'];
    $file = $_FILES['schedule_file'];
    
    // Create a unique name to prevent overwriting
    $fileName = "official_schedule_prof_" . $prof_id . "_" . time() . "." . pathinfo($file['name'], PATHINFO_EXTENSION);
    $destination = '../../uploads/schedules/' . $fileName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        try {
            // Update the specific professor's schedule path
            $stmt = $pdo->prepare("UPDATE professor_registry SET schedule_path = ? WHERE id = ?");
            $stmt->execute([$fileName, $prof_id]);
            
            header("Location: ../../prof/index_prof_dashb.php?page=AdminSchedule&upload=upload_success");
        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    }
} else {
    header("Location: ../../prof/index_prof_dashb.php?page=AdminSchedule&error=upload_failed");
}