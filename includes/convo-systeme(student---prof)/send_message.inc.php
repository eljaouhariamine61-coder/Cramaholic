<?php
require_once "../../config-dbh/config.session.inc.php";
require_once "../../config-dbh/dbh.inc.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sender_id = $_SESSION["user_id"];
    // This comes from the hidden input in your chatWindow
    $receiver_id = $_POST["receiver_id"]; 
    $message = trim($_POST["msg_content"]);

    if (!empty($receiver_id) && !empty($message)) {
        try {
            // Updated to match b.JPG columns
            $query = "INSERT INTO messages (sender_id, receiver_id, message_text) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$sender_id, $receiver_id, $message]);

            $redirect = ($_SESSION['role'] === 'student') ? 'student/index_stud_dashb.php' : 'prof/index_prof_dashb.php';
            header("Location:../../" . $redirect . "?message=sent_success");
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
    }
}