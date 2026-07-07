<?php
// No need for session_start or dbh.inc.php if they are already in index_prof_dashb.php
// But let's keep the fetch logic for safety
if (isset($_GET['id']) && $_SESSION['role'] === 'professor') {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("SELECT * FROM course_materials WHERE id_material = ? AND id_prof = ?");
    $stmt->execute([$id, $_SESSION['prof_num']]);
    $material = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$material) {
        echo "<div class='alert' style='background: #ffebee; color: #d32f2f;'>Material not found.</div>";
        exit();
    }
}
?>
<?php if (isset($_GET['error']) && $_GET['error'] == 'empty_title'): ?>
    <div class="alert" style="background: #ffebee; color: #d32f2f; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
        <i class="fas fa-exclamation-circle"></i> 
        <strong>Error:</strong> The title field cannot be empty.
    </div>
<?php endif; ?>

<div class="box" style="max-width: 1200px; margin: 0 auto;height: 500px">
    <div class="box-header">
        <h2><i class="fas fa-edit"></i> Edit Course Material</h2>
        <p>Modifying: <strong><?php echo htmlspecialchars($material['title']); ?></strong></p>
    </div>

    <form action="../includes/includes--prof/courses and assignements/update_material.inc.php" method="POST" enctype="multipart/form-data" class="upload-form">
        <input type="hidden" name="id_material" value="<?php echo $material['id_material']; ?>">
        
        <div class="input-group">
            <label for="title">Material Title</label>
            <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($material['title']); ?>" required>
        </div><br>

        <div class="input-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="3"><?php echo htmlspecialchars($material['description']); ?></textarea>
        </div><br>

        <div class="input-group file-drop-area" style="margin-top: 15px;">
            <label>Current File: <span style="color: #1e88e5;"><?php echo htmlspecialchars($material['file_path']); ?></span></label>
            <input type="file" name="course_file" id="course_file">
            <p class="file-hint">Leave empty to keep current file.</p>
        </div><br>

        <div class="actions" style="margin-top: 25px; display: flex; gap: 15px;">
            <button type="submit" class="btn-primary" style="flex: 1;">
                <i class="fas fa-save"></i> Save Changes
            </button>
            <a href="index_prof_dashb.php?page=My Courses/Assignments" class="btn-text" style="padding: 12px; border: 1px solid #ddd; border-radius: 8px; text-decoration: none; text-align: center; flex: 1; color: #666;" onclick="return confirm('Are you sure?');">
                Cancel
            </a>

        </div>
        
    </form>
</div>


<style>
/* Edit Page Container Adjustments */
.box {
    background: #ffffff;
    border: 1px solid #eff2f5;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    max-width: 1000px !important; /* Balanced width for the content area */
    height: auto !important; /* Allow it to grow with content */
    margin-top: 20px !important;
}

/* Header Styling */
.box-header h2 {
    font-size: 1.4rem;
    color: #181c32;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.box-header p {
    color: #a1a5b7;
    font-size: 0.95rem;
    margin-bottom: 25px;
}

/* Form Grouping */
.input-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.input-group label {
    font-weight: 600;
    color: #3f4254;
    font-size: 0.9rem;
}

.input-group input[type="text"], 
.input-group textarea {
    padding: 12px 15px;
    border: 1px solid #e1e3ea;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: border-color 0.2s;
    background: #fdfdfd;
}

.input-group input:focus, 
.input-group textarea:focus {
    outline: none;
    border-color: #0095f6; /* Matching your primary blue */
    background: #fff;
}

/* File Area Styling */
.file-drop-area {
    background: #f8faff;
    border: 2px dashed #0095f6;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}

.file-hint {
    margin-top: 8px;
    font-size: 0.85rem;
    color: #7e8299;
}

/* Button Refinement */
.btn-primary {
    background: #0095f6 !important;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 600;
    color: white;
    cursor: pointer;
    transition: opacity 0.2s;
}

.btn-primary:hover {
    opacity: 0.9;
}

.btn-text {
    background: #f5f8fa !important;
    border: 1px solid #e1e3ea !important;
    color: #3f4254 !important;
    font-weight: 500;
}

.btn-text:hover {
    background: #eff2f5 !important;
}
</style>