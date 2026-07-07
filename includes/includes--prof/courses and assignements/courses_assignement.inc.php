<?php

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "professor" 
                    || !isset($_SESSION['module_name']))            
                 {
    header("Location:../login/index(login).php?error=unauthorized");
    die();
}
?>
<!-- upload form -->
<div class="box">
    <div class="box-header">
        <h2><i class="fas fa-upload"></i> Upload Course Materials</h2>
        <p>Current Module: <strong><?php echo $_SESSION['module_name']; ?></strong></p>
    </div>

    <form action="../includes\includes--prof\courses and assignements\upload_material.inc.php" method="POST" enctype="multipart/form-data" class="upload-form">
        <div class="input-group">
            <label for="title">Material Title</label>
            <input type="text" name="title" id="title" placeholder="e.g., Chapter 1: Introduction to Data Analysis" required>
        </div>

        <div class="input-group">
            <label for="description">Description (Optional)</label>
            <textarea name="description" id="description" rows="3" placeholder="Briefly describe what this file contains..."></textarea>
        </div>

        <div class="input-group file-drop-area">
            <label for="course_file">Select Course File (PDF, DOCX, etc.)</label>
            <input type="file" name="course_file" id="course_file" required>
            <p class="file-hint">Max size: 10MB</p>
        </div>

        <div class="actions">
            <button type="submit" class="btn-primary">
                <i class="fas fa-paper-plane"></i> Post to Student Portal
            </button>
        </div>
    </form>
</div>





<!--  list of "Currently Uploaded Materials"   -->
<div class="box" style="margin-top: 20px;">
    <h3>Manage Uploaded Materials</h3>
    <table class="student-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->prepare("SELECT * FROM course_materials WHERE id_prof = ? AND module_name = ? ORDER BY date_uploaded DESC");
            $stmt->execute([$_SESSION['prof_num'], $_SESSION['module_name']]);
            $my_materials = $stmt->fetchAll();
            foreach ($my_materials as $mat): ?>
                <tr>
                <td><?php echo htmlspecialchars($mat['title']); ?></td>
                <td><?php echo date('M d, Y', strtotime($mat['date_uploaded'])); ?></td>
                <td>
            <a href="../includes/includes--prof/courses and assignements/toggle_submission.inc.php?id=<?php echo $mat['id_material']; ?>&status=<?php echo $mat['submissions_open']; ?>" 
               class="btn-icon" 
               style="background: <?php echo $mat['submissions_open'] ? '#e8f5e9' : '#fff3e0'; ?>; 
                      color: <?php echo $mat['submissions_open'] ? '#2e7d32' : '#ef6c00'; ?>; margin-right: 5px;">
                <i class="fas <?php echo $mat['submissions_open'] ? 'fa-lock-open' : 'fa-lock'; ?>"></i>
                <?php echo $mat['submissions_open'] ? 'Open' : 'Closed'; ?>
            </a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="../includes/includes--prof/courses and assignements/delete_material.inc.php?id=<?php echo $mat['id_material']; ?>" 
               class="btn-icon" style="background:#ffebee; color:#d32f2f;" 
               onclick="return confirm('Are you sure?');">
                <i class="fas fa-trash-alt"></i>
            </a>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            
            <a href="index_prof_dashb.php?page=edit_materiel&id=<?php echo $mat['id_material']; ?>" 
               class="edit-button" style="background:#ffebee; color:darkblue;">
               <i class="fa-solid fa-pen-to-square"></i>            
            </a>
                </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>






<style>
.upload-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-top: 20px;
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.input-group label {
    font-weight: 600;
    color: #333;
}

.input-group input[type="text"], 
.input-group textarea {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-family: inherit;
}

.file-drop-area {
    border: 2px dashed #1e88e5;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    background: #f8f9ff;
}

.file-hint {
    font-size: 12px;
    color: #888;
}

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