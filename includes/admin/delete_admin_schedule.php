<?php
require_once '../../config-dbh/dbh.inc.php';
require_once '../../config-dbh/config.session.inc.php';

// Ensure only authorized users can trigger this
if (isset($_GET['prof_id']) && $_SESSION['role'] === 'professor') {
    $prof_id = $_GET['prof_id'];

    try {
        // 1. Fetch the filename to delete it from storage
        $stmt = $pdo->prepare("SELECT schedule_path FROM professor_registry WHERE id = ?");
        $stmt->execute([$prof_id]);
        $data = $stmt->fetch();

        if ($data && $data['schedule_path']) {
            $filePath = __DIR__ . '/../../uploads/schedules/' . $data['schedule_path'];
            
            // 2. Physical deletion from XAMPP folder
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // 3. Clear the database column
            $update = $pdo->prepare("UPDATE professor_registry SET schedule_path = NULL WHERE id = ?");
            $update->execute([$prof_id]);
        }

        header("Location: ../../prof/index_prof_dashb.php?page=AdminSchedule&delete=success");
        exit();

    } catch (PDOException $e) {
        die("Admin Error: " . $e->getMessage());
    }
} else {
    header("Location: ../../prof/index_prof_dashb.php?page=AdminSchedule&error=unauthorized");
    exit();
}