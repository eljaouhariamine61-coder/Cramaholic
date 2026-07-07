<?php
require_once '../config-dbh/dbh.inc.php';
// 1. Access Control
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "professor") {
    header("Location:../login/index(login).php?error=unauthorized");
    die();
}
$prof_id = $_SESSION['prof_num'];

// The Principal's database entry for this professor
$stmt = $pdo->prepare("SELECT schedule_path FROM professor_registry WHERE id = ?");
$stmt->execute([$prof_id]);
$prof_data = $stmt->fetch();
$schedule = $prof_data['schedule_path'] ?? null;
?>
<br><br>
<div class="schedule-container">
    <div class="schedule-display-area">
        <?php if ($schedule && file_exists("../uploads/schedules/" . $schedule)): ?>
            <div class="file-card">
                <div class="file-info">
                    <i class="fas fa-file-invoice fa-3x"></i>
                    <h3>Official Timetable <?php echo date("Y"); ?></h3>
                    <p>Assigned by School Administration</p>
                </div>
                
                <div class="file-preview-box">
                    <?php if (pathinfo($schedule, PATHINFO_EXTENSION) == 'pdf'): ?>
                        <embed src="../uploads/schedules/<?php echo $schedule; ?>" type="application/pdf" width="100%" height="500px" />
                    <?php else: ?>
                        <img src="../uploads/schedules/<?php echo $schedule; ?>" class="schedule-img">
                    <?php endif; ?>
                </div>

                <div class="schedule-actions">
                    <a href="../uploads/schedules/<?php echo $schedule; ?>" class="btn-download" download>
                        <i class="fas fa-download"></i> Download Official Copy
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="no-schedule-msg">
                <i class="fas fa-calendar-times fa-4x"></i>
                <h2>No schedule available yet</h2>
                <p>The administration has not yet published your timetable. Please check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .schedule-display-area {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    .file-info { margin-bottom: 25px; color: #2c3e50; }
    .file-preview-box {
        border: 1px solid #eee;
        padding: 10px;
        border-radius: 8px;
        background: #fafafa;
        margin-bottom: 20px;
    }
    .schedule-img { max-width: 100%; height: auto; border-radius: 5px; }
    .btn-download {
        display: inline-block;
        background: #1e88e5;
        color: white;
        padding: 12px 25px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-download:hover { background: #1565c0; }
    .no-schedule-msg { padding: 60px; color: #95a5a6; }
</style>