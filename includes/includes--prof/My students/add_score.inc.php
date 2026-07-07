 <?php 
 // 1. Access Control
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "professor") {
    header("Location:../../../login/index(login).php?error=unauthorized");
    die();
}
 $student_id = $_GET['student_id'] ?? null;
 $current_note = "N/A"; // Default if no grade exists
                        if ($student_id) {
                        // 1. Fetch student name for the UI
                        $stmt = $pdo->prepare("SELECT id, first_name, last_name FROM student_registry WHERE student_code = ?");                       
                        $stmt->execute([$student_id]);                        
                        $target_student = $stmt->fetch();
                        }          
                         if ($target_student) {
                        // 2. Fetch the current grade for this specific student, prof, and module
                        $grade_query = "SELECT note FROM exam WHERE id_student = :sid AND id_prof = :pid AND module_name = :mod";
                        $grade_stmt = $pdo->prepare($grade_query);
                        $grade_stmt->execute([
                              ':sid' => $target_student['id'],
                              ':pid' => $_SESSION['prof_num'],
                              ':mod' => $_SESSION['module_name']
                                            ]);
                        $existing = $grade_stmt->fetch();
                        if ($existing) {
                        $current_note = $existing['note'] . " / 20";
                    }
               }
            
?>
                         
    <div class="box">
    <h3><i class="fas fa-pen-alt"></i> Assign Grade for <?php echo htmlspecialchars($target_student['first_name'] . ' ' . $target_student['last_name']); ?></h3>
      <br><br><br><br>
    <p>Professor: <strong>Pr. <?php echo $_SESSION['username']; ?></strong> </p><br>
    <p>Module: <strong><?php echo $_SESSION['module_name']; ?></strong></p><br>

    <div class="current-grade-badge">
        <span>Current <?php echo $target_student['first_name']?>'s Grade:</span>
        <strong class="<?php echo ($current_note == 'N/A') ? 'no-grade' : 'has-grade'; ?>">
            <?php echo $current_note; ?><br><br><br>
        </strong>
    </div>

    <form action="../includes/includes--prof/My students/process_grade.inc.php" method="POST" class="grade-form">
        <input type='hidden' name='id_student' value='<?php echo htmlspecialchars($target_student['id']);  ?>'>
        <input type='hidden' name='id_prof' value='<?php echo $_SESSION['prof_num'];  ?>'>
        <input type='hidden' name='module_name' value='<?php echo $_SESSION['module_name'];  ?>'>

            <div class="input-group" style="margin-top: 20px;">
            <label>New Score /20:</label>
            <input type="number" name="note" step="0.25" min="0" max="20" required autofocus>
        </div>
        
        <div class="actions">
            <button type="submit" class="btn-primary">SAVE Grade</button>
            <a href="index_prof_dashb.php?page=My Students" class="btn-secondary">Back To students</a>
        </div>
    </form>
</div>
   