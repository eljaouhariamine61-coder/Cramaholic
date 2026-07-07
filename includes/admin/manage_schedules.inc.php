<?php
require_once '../config-dbh/dbh.inc.php';

// Fetch all professors from the registry
$query = "SELECT id, fullname, schedule_path FROM professor_registry ORDER BY fullname ASC";
$stmt = $pdo->query($query);
$professors = $stmt->fetchAll();
?>

<div class="box">
    <div class="box-header">
        <h2><i class="fas fa-user-shield"></i> Principal's Schedule Manager</h2>
        <p>Upload and assign official timetables to your teaching staff.</p>
    </div>

    <table class="student-table">
        <thead>
            <tr>
                <th>Professor Name</th>
                <th>Current Schedule</th>
                <th>Upload New Official Version</th>
            </tr>
        </thead>
        <tbody>
    <?php foreach ($professors as $prof): ?>
        <tr>
            <td><strong>Pr. <?php echo htmlspecialchars($prof['fullname']); ?></strong></td>
            <td>
                <?php if ($prof['schedule_path']): ?>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span class="status-badge graded">Active: <?php echo $prof['schedule_path']; ?></span>
                        <a href="../includes/admin/delete_admin_schedule.php?prof_id=<?php echo $prof['id']; ?>" 
                           style="color: #d32f2f;" 
                           onclick="return confirm('Are you sure you want to permanently delete this official schedule?');">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <span class="status-badge" style="background:#ffebee; color:#d32f2f;">Missing</span>
                <?php endif; ?>
            </td>
            <td>
                <form action="../includes/admin/process_admin_upload.php" method="POST" enctype="multipart/form-data" style="display:flex; gap:10px;">
                    <input type="hidden" name="prof_id" value="<?php echo $prof['id']; ?>">
                    <input type="file" name="schedule_file" required style="font-size: 12px;">
                    <button type="submit" class="btn-primary" style="padding: 5px 10px;">Assign</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
    </table>
</div>