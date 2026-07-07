<?php
require_once '../../config-dbh/dbh.inc.php';
require_once '../../config-dbh/config.session.inc.php';


if (!isset($_GET['q'])) {
    die("");
}

$query = "%" . $_GET['q'] . "%";
// ... rest of your code
$my_id = $_SESSION["user_id"];

// Combine both registries into one searchable list
$sql = "SELECT id, fullname, 'Professor' as role FROM professor_registry WHERE fullname LIKE ?
        UNION 
        SELECT id, fullname, 'Student' as role FROM student_registry WHERE fullname LIKE ? 
        LIMIT 10";

$stmt = $pdo->prepare($sql);
$stmt->execute([$query, $query]);
$users = $stmt->fetchAll();

foreach ($users as $user) {
    echo "
    <div class='search-item' onclick='startChat({$user['id']}, \"{$user['fullname']}\")'>
        <img src='https://ui-avatars.com/api/?name=".urlencode($user['fullname'])."&size=30'>
        <div>
            <p class='name'>{$user['fullname']}</p>
            <p class='role'>{$user['role']}</p>
        </div>
    </div>";
}