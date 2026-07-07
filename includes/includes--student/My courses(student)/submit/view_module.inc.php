<?php
require_once '../config-dbh/dbh.inc.php';

if(!isset($_SESSION["user_id"]) || $_SESSION["role"] != 'student'){
    header("Location:../login/index(login).php?error=unauthorized");
    die();
}
$selected_module = $_GET['module'] ?? '';

try {
  // 1. First, find who is the professor for this module
    $prof_query = "SELECT p.fullname ,p.id
                  FROM exam e 
                  JOIN professor_registry p ON e.id_prof = p.id 
                  WHERE e.module_name = :mod 
                  LIMIT 1";
    $prof_stmt = $pdo->prepare($prof_query);
    $prof_stmt->execute([':mod' => $selected_module]);
    $prof_data = $prof_stmt->fetch();
    $assigned_prof = $prof_data ? $prof_data['fullname'] : 'To be assigned';

    // 2. Then fetch the materials
    $query = "SELECT * FROM course_materials WHERE module_name = :mod ORDER BY date_uploaded DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':mod' => $selected_module]);
    $materials = $stmt->fetchAll();
    


} catch (PDOException $e) 
{ /* Error handling */
    echo "Database error: " . $e->getMessage();
    $materials = [];
 
}
?>

<div class="box">
    <div class="course-header">
         <h2>25/26 - <?php echo htmlspecialchars($selected_module); ?></h2>
         <p class="prof-tag"><i class="fas fa-user-tie"></i> Pr. <?php echo htmlspecialchars($assigned_prof); ?></p>
     </div>
     <div class="breadcrumb-nav">
             <a href="index_stud_dashb.php?page=courses">Go back</a> <span>&gt;</span>Courses
     </div>
    
    <div class="section-container">
        <div class="section-header" onclick="toggleSection('general-section')">
            <i class="fas fa-chevron-down" id="icon-general-section"></i>
            <h3>Généralités</h3>
            <span class="badge">Tout replier</span>
        </div>

        <div class="materials-list" id="general-section">
                <?php if (!empty($materials)): ?>
                <?php foreach ($materials as $item): ?>
    <div class="material-row">
        <div class="file-icon"><i class="fas fa-file-pdf"></i></div>
        
        <div class="info">
            <h4><?php echo htmlspecialchars($item['title']); ?></h4>
            <p><?php echo htmlspecialchars($item['description']); ?></p>
        </div>

        <?php
        // Check if the student has already submitted for this specific material
        $check_query = "SELECT id_submission, file_path FROM student_submissions 
                        WHERE id_material = ? AND id_student = ?";
        $check_stmt = $pdo->prepare($check_query);
        $check_stmt->execute([$item['id_material'], $_SESSION['student_num']]);
        $submission = $check_stmt->fetch();
        ?>

        <div class="actions">
            <a href="../uploads/courses/<?php echo $item['file_path']; ?>" class="download-link" download>
                <i class="fas fa-download"></i> Download
            </a>

            <?php if ($submission): ?>
                <div class="submission-status">
                    <span class="status-badge graded">Submitted</span>
                    <a href="../includes\includes--student\My courses(student)\submit\delete_submission.inc.php?id=<?php echo $submission['id_submission']; ?>&module=<?php echo urlencode($selected_module); ?>" 
                       class="delete-btn" 
                       onclick="return confirm('Are you sure you want to remove your submission?');"
                       title="Remove Submission">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </div>
            <?php else: ?>
        <?php if ($item['submissions_open'] == 1): ?>
            <button class="btn-submit-action" onclick="openSubmissionForm(<?php echo $item['id_material']; ?>, '<?php echo addslashes($item['title']); ?>')">
                <i class="fas fa-upload"></i> Submit
            </button>
        <?php else: ?>
            <span class="status-badge" style="background: #ffebee; color: #d32f2f; padding: 6px 10px; border-radius: 4px; font-size: 12px;">
                <i class="fas fa-lock"></i> Closed
            </span>
        <?php endif; ?>
    <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>


            <?php else: ?>
                <p class="empty-msg">No course materials have been uploaded for this module yet.</p>
            <?php endif; ?>
        </div>

    </div>
</div>
<!-- Submission Modal -->

<div id="modalBackdrop" class="modal-backdrop" onclick="closeSubmissionForm()" style="display:none;"></div>

<div id="submissionModal" class="submission-modal" style="display:none;">
    <div class="modal-header">
        <h3><i class="fas fa-file-upload"></i> Submit Work</h3>
        <button class="close-btn" onclick="closeSubmissionForm()">&times;</button>
    </div>
    <div class="modal-body">
        <p>Assignment: <strong id="materialTitle"></strong></p>

        
    
        
        <form action="../includes\includes--student\My courses(student)\submit\submit_work.inc.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_material" id="submit_id_material">
            <input type="hidden" name="id_prof" value="<?php echo $prof_data['id']; ?>">
            <input type="hidden" name="module_name" value="<?php echo $selected_module; ?>">
            
            <div class="file-upload-wrapper">
                <input type="file" name="submission_file" id="real-file" required>
                <div class="file-custom-ui">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Choose a file or drag it here</span>
                </div>
            </div>
            
            <div class="modal-actions">
    <button type="button" class="btn-cancel" onclick="closeSubmissionForm()">Cancel</button>
    <button type="submit" class="btn-submit">
        <i class="fas fa-check-circle"></i> Confirm Submission
    </button>
            </div>
        </form>
    </div>
</div>

<script>
function openSubmissionForm(id, title) {
    document.getElementById('modalBackdrop').style.display = 'block';
    document.getElementById('submissionModal').style.display = 'block';
    document.getElementById('submit_id_material').value = id;
    document.getElementById('materialTitle').innerText = title;
}

function closeSubmissionForm() {
    document.getElementById('modalBackdrop').style.display = 'none';
    document.getElementById('submissionModal').style.display = 'none';
}
</script>


<script>
    // JavaScript to toggle section visibility 
    // and change the chevron icon
    
function toggleSection(id) {
    const section = document.getElementById(id);
    const icon = document.getElementById('icon-' + id);
    if (section.style.display === "none") {
        section.style.display = "block";
        icon.classList.replace('fa-chevron-right', 'fa-chevron-down');
    } else {
        section.style.display = "none";
        icon.classList.replace('fa-chevron-down', 'fa-chevron-right');
    }
}
</script>
<style>
    /* Inspired by your Capture.JPG layout */
.course-header {
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.prof-tag {
    color: #666;
    margin-top: 5px;
    font-size: 15px;
}
.breadcrumb-nav {display: flex;justify-content: flex-end;; font-size: 0.9rem; color: #0056b3; margin-bottom: 20px; }


.section-container {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
}

.section-header {
    background: #fdfdfd;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
}

.material-row {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #f9f9f9;
}

.material-row:last-child { border-bottom: none; }

.file-icon i {
    font-size: 24px;
    color: #d32f2f;
    background: #ffebee;
    padding: 12px;
    border-radius: 50%;
}

.upload-date {
    font-size: 11px;
    color: #999;
}

.download-link {
    color: #1e88e5;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
}

.download-link:hover { text-decoration: underline; }
.empty-msg {
    padding: 20px;
    text-align: center;
    color: #999;
    font-style: italic;
}
/* Styles for the assignment submission box */

.material-row .btn-icon {
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;}

.material-row .btn-icon {
    display: inline-block;
    padding: 4px 5px;
    border-radius: 3px;
    text-decoration: none;
    font-size: 14px;
    transition: background 0.2s, color 0.2s;
}
.material-row .btn-icon:hover {
    background: #1976d2;
    color: white;
}



/* Backdrop to dim the background */
.modal-backdrop {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(2px);
    z-index: 999;
}

/* Centered Modal Styling */
.submission-modal {
    position: fixed;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    width: 90%; max-width: 450px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    z-index: 1000;
    padding: 25px;
    animation: modalIn 0.3s ease-out;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.close-btn {
    background: none; border: none;
    font-size: 24px; cursor: pointer; color: #888;
}

/* File Upload UI */
.file-upload-wrapper {
    position: relative;
    border: 2px dashed #1e88e5;
    border-radius: 8px;
    padding: 30px;
    text-align: center;
    margin: 20px 0;
    background: #f8fbff;
}

.modal-actions {
    display: flex; gap: 10px; justify-content: flex-end;
}

.btn-submit {
    background: #1e88e5; color: white;
    border: none; padding: 10px 20px;
    border-radius: 6px; cursor: pointer;
}

@keyframes modalIn {
    from { opacity: 0; transform: translate(-50%, -60%); }
    to { opacity: 1; transform: translate(-50%, -50%); }
}

/* Fix for the Row Layout */
.material-row {
    display: flex;
    align-items: center;
    justify-content: space-between; /* This pushes actions to the far right */
    padding: 15px 20px;
    border-bottom: 1px solid #f9f9f9;
    gap: 20px;
}

.info {
    flex-grow: 1; /* Makes the info section take up available space */
}

.actions {
    display: flex;
    align-items: center;
    gap: 15px;
    white-space: nowrap; /* Prevents buttons from wrapping to a new line */
}

/* Submission Status Styling */
.submission-status {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #f0f7f0;
    padding: 4px 8px;
    border-radius: 6px;
}

.delete-btn {
    color: #d32f2f;
    font-size: 14px;
    transition: 0.2s;
}

.delete-btn:hover {
    color: #b71c1c;
    transform: scale(1.1);
}

.btn-submit-action {
    background: #1e88e5;
    color: white;
    border: none;
    padding: 6px 14px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-submit-action:hover {
    background: #1976d2;
}

</style>