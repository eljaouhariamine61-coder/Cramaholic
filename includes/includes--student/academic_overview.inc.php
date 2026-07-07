<?php 
require_once "../config-dbh/dbh.inc.php";
require_once "../config-dbh/config.session.inc.php";

if (isset($_SESSION["user_id"]) && isset($_SESSION["student_num"])) {
    $student_id = $_SESSION["student_num"];

    echo "<h2>Bonjour " . htmlspecialchars($_SESSION["username"]) . " ! 👋</h2>";

    // Query for the specific student's grades
    $query = "SELECT module_name, note, resultat FROM exam WHERE id_student = :student_id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':student_id', $student_id);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($results) {
        $totalNotes = 0;
        $count = 0;

        foreach ($results as $row) {
            $totalNotes += $row['note'];
            $count++;
        }

        // Calculate GPA and Progress Percentage
        $average = ($count > 0) ? round($totalNotes / $count, 2) : 0;
        $percentage = ($average / 20) * 100;

        // Determine color based on performance
        $barColor = ($average >= 16) ? "#28a745" : (($average >= 10) ? "#498588" : "#dc3545");
        $overallStatus = ($average >= 10) ? "Validated" : "Not Validated";
        $overallClass = ($average >= 10) ? "pass" : "fail";

        echo "<div class='overview-card'>";
        echo "<h3>Your Academic Standing</h3>";
        echo "<div class='gpa-display'>";
        echo "<span class='gpa-value'>$average / 20</span>";
        echo "<span class='status-pill $overallClass'>$overallStatus</span>";
        echo "</div>";

        // The Progress Bar
        echo "<div class='progress-container'>";
        echo "<div class='progress-bar' style='width: $percentage%; background-color: $barColor;'></div>";
        echo "</div>";
        echo "<p class='progress-label'>You have achieved " . round($percentage) . "% of a perfect score.</p>";
        echo "</div>";
    } else {
        echo "<p style='text-align:center; padding: 20px;text-align: center;color: #999;font-style: italic;'>
        No academic results to generate an overview.</p>";
    }

} else {
    echo "<p style='text-align:center;'>Session Error: Please log in again.</p>";
}
?>

<style>
    
    .overview-card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        margin-top: 20px;
        border: 1px solid #eee;
    }
    .gpa-display {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .gpa-value {
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }
    .progress-container {
        width: 100%;
        background-color: #e0e0e0;
        border-radius: 10px;
        height: 12px;
        overflow: hidden;
    }
    .progress-bar {
        height: 100%;
        border-radius: 10px;
        transition: width 1s ease-in-out;
    }
    .progress-label {
        font-size: 14px;
        color: #666;
        margin-top: 10px;
    }
    .status-pill {
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 14px;
    }
    .pass { background: #e6ffed; color: #28a745; }
    .fail { background: #fbeaea; color: #dc3545; }
</style>