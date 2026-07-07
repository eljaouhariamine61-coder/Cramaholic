<?php 

declare(strict_types=1);
  
// WE CAN CALL OUT  require_once'dbh.inc.php' 
// but it already been  linked up in the signup page

function get_user(object $pdo,string $username){

    $query ="SELECT * FROM users WHERE username=:username";
    
    $stmt=$pdo->prepare($query);
    $stmt->bindparam(':username',$username);
    $stmt->execute();

    $fetch = $stmt->fetch(PDO::FETCH_ASSOC);
    return $fetch;
}


function get_username(object $pdo,string $username){

    $query ="SELECT username FROM users WHERE username=:username";
    
    $stmt=$pdo->prepare($query);
    $stmt->bindparam(':username',$username);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}

function get_email(object $pdo,string $email){

    $query ="SELECT email FROM users WHERE email=:email";
    
    $stmt=$pdo->prepare($query);
    $stmt->bindparam(':email',$email);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}

function set_user(object $pdo,string $username,string $pwd,string $email,$role,$ID_student,$ID_prof){

    $query = "INSERT INTO users(username,pwd,email,role, ID_student, ID_prof) 
                         Values (:username,:pwd,:email,:role,:ID_student,:ID_prof)" ;

    $stmt=$pdo->prepare($query);
    
    // password hasching
    $options=[
        'cost'=> 12
    ];
    $hashpwd = password_hash($pwd,PASSWORD_BCRYPT,$options);
    
    
    $stmt->bindparam(':username',$username);
    $stmt->bindparam(':pwd',$hashpwd);
    $stmt->bindparam(':email',$email);
    $stmt->bindparam(':role',$role);
    $stmt->bindparam(':ID_student',$ID_student);
    $stmt->bindparam(':ID_prof',$ID_prof);

    $stmt->execute();
}
    

function checking_student(object $pdo, string $email, string $username){
    $query = "SELECT * FROM student_registry WHERE email = :email AND fullname = :username";
    
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    $fetch = $stmt->fetch(PDO::FETCH_ASSOC);
    return $fetch;
}


function checking_prof(object $pdo, string $email, string $username){
    $query = "SELECT * FROM professor_registry WHERE email = :email AND fullname = :username";
    
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    $fetch = $stmt->fetch(PDO::FETCH_ASSOC);
    return $fetch;
}
