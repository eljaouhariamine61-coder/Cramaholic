<?php 

declare(strict_types=1);
  
// WE CAN CALL OUT  require_once'dbh.inc.php' 
// but it already been  linked up in the signup page

function get_user(object $pdo,string $username){

    $query ="SELECT * FROM users WHERE username=:username";
    
    $stmt=$pdo->prepare($query);
    $stmt->bindparam(':username',$username);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}
function checking_student(object $pdo,  $email, string $username){
    $query = "SELECT * FROM student_registry WHERE email = :email AND fullname = :username";
    
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    $fetch = $stmt->fetch(PDO::FETCH_ASSOC);
    return $fetch;
}


function checking_prof(object $pdo,  $email, string $username){
    $query = "SELECT * FROM professor_registry WHERE email = :email AND fullname = :username";
    
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    $fetch = $stmt->fetch(PDO::FETCH_ASSOC);
    return $fetch;
}


   

    


