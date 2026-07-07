<?php

if (!isset($_SESSION['user_id'] ) || $_SESSION['role'] != 'student') {
    header("Location:../login/index(login).php?error=unauthorized");
    die();
}


require_once '../config-dbh/dbh.inc.php';


$student_id = $_SESSION['student_num'];

try {
    // Join with materials and professors to get a clear overview
    $query = "SELECT s.*, m.title as task_title, p.fullname as prof_name 
              FROM student_submissions s
              JOIN course_materials m ON s.id_material = m.id_material
              JOIN professor_registry p ON s.id_prof = p.id
              WHERE s.id_student = :sid
              ORDER BY s.submission_date DESC";
              
    $stmt = $pdo->prepare($query);
    $stmt->execute([':sid' => $student_id]);
    $history = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "<p class='error'>Error loading history: " . $e->getMessage() . "</p>";
}
?>

<div class="box">
    <div class="box-header">
        <h2><i class="fas fa-history"></i> My Submission History</h2>
        <p>Review all assignments you have uploaded to the portal.</p>
    </div>

    <?php if (count($history) > 0): ?>
        <table class="student-table">
            <thead>
                <tr>
                    <th>Module</th>
                    <th>Assignment Task</th>
                    <th>Submitted To</th>
                    <th>Date & Time</th>
                    <th>File</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $row): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['module_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['task_title']); ?></td>
                        <td>Pr. <?php echo htmlspecialchars($row['prof_name']); ?></td>
                        <td><?php echo date('M d, Y | H:i', strtotime($row['submission_date'])); ?></td>
                        <td>
                            <a href="../uploads/submissions/<?php echo $row['file_path']; ?>" class="download-link" download>
                                <i class="fas fa-file-download"></i> View
                            </a>
                        </td>
                        <td><span class="status-badge graded">Sent</span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <p>You haven't submitted any assignments yet.</p>
        </div>
    <?php endif; ?>
</div>


<style>


    .student-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .student-table th, .student-table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .student-table th {
        background-color: #f4f4f4;
    }

    .download-link {
        color: #007bff;
        text-decoration: none;
    }

    .download-link i {
        margin-right: 5px;
    }

    .status-badge {
        padding: 5px 10px;
        border-radius: 12px;
        color: #fff;
        font-size: 12px;
        text-transform: uppercase;
    }

    .status-badge.graded {
        background-color: #28a745;
    }

    .empty-state {
        text-align: center;
        color: #777;
        margin-top: 50px;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
    }

    




</style>