<?php
// Assuming $pdo is already available from index_prof_dashb.php
// require_once '../config-dbh/dbh.inc.php';
// Get the search term from the URL
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    // These session variables are already set in your index_prof_dashb.php
    $prof_id = $_SESSION['prof_num'];
    $module = $_SESSION['module_name'];

    if ($searchTerm !== '') {
        // Use LEFT JOIN so students show up even if they haven't been graded yet
        $query = "SELECT s.*, e.note 
                  FROM student_registry s 
                  LEFT JOIN exam e ON s.id = e.id_student 
                  AND e.id_prof = :pid 
                  AND e.module_name = :mod
                  WHERE s.first_name LIKE :search 
                  OR s.last_name LIKE :search 
                  OR s.student_code LIKE :search
                  OR s.email LIKE :search
                  ORDER BY s.last_name ASC";
        $stmt = $pdo->prepare($query);
        $likeTerm = "%$searchTerm%";
        $stmt->bindParam(':search', $likeTerm);
    } else {
        $query = "SELECT s.*, e.note 
                  FROM student_registry s 
                  LEFT JOIN exam e ON s.id = e.id_student 
                  AND e.id_prof = :pid 
                  AND e.module_name = :mod
                  ORDER BY s.last_name ASC";
        $stmt = $pdo->prepare($query);
    }
    
    // Bind the professor and module parameters to ensure accuracy
    $stmt->bindParam(':pid', $prof_id);
    $stmt->bindParam(':mod', $module);
    
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "<p class='error'>Error fetching students: " . htmlspecialchars($e->getMessage()) . "</p>";
    $students = [];
}
?>

<div class="box">
    <div class="box-header">
        <h2><i class="fas fa-user-graduate"></i> Registered Students</h2>
        <span class="count-tag"><?php echo count($students); ?> Total</span>
    </div>

    <form action="index_prof_dashb.php" method="GET" class="search-form">
            <input type="hidden" name="page" value="My Students">
            <div class="search-input-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search by name or ID..." 
                       value="<?php echo htmlspecialchars($searchTerm); ?>">
                <?php if ($searchTerm !== ''): ?>
                    <a href="index_prof_dashb.php?page=My Students" class="clear-search">&times;</a>
                <?php endif; ?>
            </div>
        </form>

    <?php if (count($students) > 0): ?>
        <table class="student-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Origins</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
    <td># <?php echo htmlspecialchars($student['student_code']); ?></td>
    <td><strong><?php echo htmlspecialchars($student['last_name'] . ' ' . $student['first_name']); ?></strong></td>
    <td><?php echo htmlspecialchars($student['email']); ?></td>
    <td><?php echo htmlspecialchars($student['city'] . '--' . $student['country']); ?></td>
    
    <td>
        <?php if ($student['note'] !== null): ?>
            <span class="status-badge graded">Graded: <?php echo $student['note']; ?>/20</span>
        <?php else: ?>
            <span class="status-badge pending">Pending</span>
        <?php endif; ?>
    </td>

    <td>
        <a href="index_prof_dashb.php?page=AddScore&student_id=<?php echo $student['student_code']; ?>" 
           class="btn-icon" title="Grade Student">
            <i class="fas fa-edit"></i>
        </a>
        <button class="btn-icon secondary" title="Message"><i class="fas fa-envelope"></i></button>
    </td>
</tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-users-slash"></i>
            <p>No students found in the registry.</p>
        </div>
    <?php endif; ?>
</div>




<style>

/* Styles for My Students section */
.student-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.student-table th {
    text-align: left;
    padding: 12px;
    border-bottom: 2px solid #eee;
    color: #888;
    font-size: 13px;
    text-transform: uppercase;
}

.student-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
    color: #333;
}

.student-table tr:hover {
    background-color: #f9fbfd;
}

.count-tag {
    background: #e3f2fd;
    color: #1e88e5;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.btn-icon {
    background: #e3f2fd;
    color: #1e88e5;
    border: none;
    padding: 6px 10px;
    border-radius: 4px;
    cursor: pointer;
    transition: 0.2s;
}

.btn-icon.secondary {
    background: #f5f5f5;
    color: #666;
    margin-left: 5px;
}

.btn-icon:hover {
    filter: brightness(0.9);
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #bbb;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 10px;
}
.search-form {
    display: flex;
    gap: 10px;
    align-items: center;
}

.search-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.search-input-wrapper i {
    position: absolute;
    left: 12px;
    color: #888;
}

.search-input-wrapper input {
    padding: 10px 35px 10px 35px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
}

.search-input-wrapper input:focus {
    border-color: #1e88e5;
}

.clear-search {
    position: absolute;
    right: 12px;
    text-decoration: none;
    color: #888;
    font-size: 18px;
    font-weight: bold;
}

.clear-search:hover {
    color: #d32f2f;
}




</style>