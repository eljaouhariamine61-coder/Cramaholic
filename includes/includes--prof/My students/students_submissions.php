<?php

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "professor" 
                    || !isset($_SESSION['module_name']))            
                 {
    header("Location:../login/index(login).php?error=unauthorized");
    die();
}
?>

<div class="box" style="margin-top: 20px;">
    <h3><i class="fas fa-inbox"></i> Student Submissions</h3>
    <table class="student-table">
        <thead>
            <tr>
                <th>Student</th>
                <th>File</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // In the Professor's submission table:
$query = "SELECT s.*, r.fullname as student_name, m.title as task_title 
          FROM student_submissions s 
          JOIN student_registry r ON s.id_student = r.id 
          JOIN course_materials m ON s.id_material = m.id_material
          WHERE s.id_prof = ? AND s.module_name = ?
          ORDER BY s.submission_date DESC";         
            $stmt = $pdo->prepare($query);
            $stmt->execute([$_SESSION['prof_num'], $_SESSION['module_name']]);
            $submissions = $stmt->fetchAll();

            foreach ($submissions as $sub): ?>
                <tr>
                    <td><?php echo htmlspecialchars($sub['student_name']); ?></td>
                    <td><i class="fas fa-file"></i> Assignment_File</td>
                    <td><?php echo date('M d, H:i', strtotime($sub['submission_date'])); ?></td>
                    <td>
                        <a href="../../../uploads/submissions/<?php echo $sub['file_path']; ?>" class="btn-icon" download>
                            <i class="fas fa-download"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>

    /*  styling the "Currently Uploaded Materials"            */
.student-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
.student-table th, .student-table td {
    padding: 12px 15px;
    border: 1px solid #eee;
    text-align: left;
}
.student-table th {
    background: #f5f5f5;
    font-weight: 600;
}
.student-table tr:nth-child(even) {
    background: #fafafa;
}
.student-table .btn-icon {
    display: inline-block;
    padding: 8px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    transition: background 0.2s, color 0.2s;
}
.student-table .btn-icon:hover {
    background: #d32f2f;
    color: #fff;
}


</style>
