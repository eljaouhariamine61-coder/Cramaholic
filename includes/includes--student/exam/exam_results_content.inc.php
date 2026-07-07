<?php 
require_once "../config-dbh/dbh.inc.php";
require_once "../config-dbh/config.session.inc.php";

if (isset($_SESSION["user_id"]) && isset($_SESSION["student_num"])) {
    $student_id = $_SESSION["student_num"];

    $query = "SELECT module_name, note, resultat FROM exam WHERE id_student = :student_id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':student_id', $student_id);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($results) {
        $totalNotes = 0;
        $count = 0;

        echo "<table class='results-table'>";
        echo "<thead>
                <tr>
                    <th>Module</th>
                    <th>Score</th>
                    <th>Result</th>
                </tr>
              </thead>
              <tbody>";
        
        // Loop through modules to create rows
        foreach ($results as $row) {
            $totalNotes += $row['note'];
            $count++;
            $statusClass = ($row['resultat'] == 'V') ? 'pass' : 'fail';
            $statusText = ($row['resultat'] == 'V') ? 'Validated' : 'Not Validated';
            
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['module_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['note']) . " / 20</td>";
            echo "<td><span class='status-pill $statusClass'>" . $statusText . "</span></td>";
            echo "</tr>";
        }
        echo "</tbody>";

        // Calculate GPA AFTER the loop is finished
        $average = ($count > 0) ? round($totalNotes / $count, 2) : 0;
        $overallStatus = ($average >= 10) ? "Validated" : "Not Validated";
        $overallClass = ($average >= 10) ? "pass" : "fail";

        echo "<tfoot>
                <tr class='gpa-row'>
                    <td><strong>Overall Average</strong></td>
                    <td><strong>$average / 20</strong></td>
                    <td><span class='status-pill $overallClass'>$overallStatus</span></td>
                </tr>
              </tfoot>";
        echo "</table>";
    } else {
        echo "<p style='text-align:center;'>No results found for " . $_SESSION["username"] . "</p>";
    }
} else {
    echo "<p style='text-align:center;'>Session Error: Please log in again.</p>";
}
?>
<style>
    .results-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .results-table th {
        background-color: #498588;
        color: white;
        padding: 15px;
        text-align: left;
    }
    .results-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
    }
    .status-pill {
        padding: 5px 12px;
        border-radius: 15px;
        font-weight: bold;
        font-size: 13px;
    }
    .pass { background: #e6ffed; color: #28a745; }
    .fail { background: #fbeaea; color: #dc3545; }
    .gpa-row {
        background-color: #f1f8f9;
        border-top: 3px solid #498588;
        font-size: 1.1em;
    }
</style>