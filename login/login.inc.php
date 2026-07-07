<?php 


if($_SERVER["REQUEST_METHOD"] === "POST"){
      $username = $_POST["username"];
       $pwd = $_POST["pwd"];
    

    
    try {
         require_once "../config-dbh/dbh.inc.php";
         require_once "login_model.inc.php";
         require_once "login_contr.inc.php";

         // Error handlers
         $errors = [];
         

            if(is_empty($username,$pwd)){
            
            $errors['empty_input']='Fill in the Fields!';
              }
          

            $result = get_user($pdo,$username);          
            $result1 = checking_student($pdo, $result['email'], $username);
            $result2 =  checking_prof($pdo,$result['email'],$username);
            
            if(is_username_wrong($result)){
             
            $errors['unvalid_username']='username not found!';
              }


            if (!is_username_wrong($result) && is_password_wrong($pwd,$result['pwd'])) {
                 $errors['incorrect_infos'] = 'wrong infos!';
              }

           
              
            

            
            require_once "../config-dbh/config.session.inc.php";
            if($errors){
               $_SESSION["errors_login"]=$errors;

               header("location:index(login).php?error=login_failed");
               die();}
         
        $newSessionId = session_create_id();
        $sessionId = $newSessionId ."_". $result['id'];
        session_id($sessionId);

        $_SESSION["user_id"]=$result['id'];
        $_SESSION["username"]=htmlspecialchars($result['username']);
        $_SESSION['role']=htmlspecialchars($result['role']);
        $_SESSION['email']=htmlspecialchars($result['email']);
        $_SESSION['timezone']=htmlspecialchars($result['timezone'] );



        $_SESSION["student_num"] = $result1['id'];
        $_SESSION["prof_num"] = $result2['id'];
        

        $_SESSION['student_city'] = htmlspecialchars($result1['city']); 
        $_SESSION['student_country'] = htmlspecialchars($result1['country']);
        $_SESSION['student_firstname'] = htmlspecialchars($result1['first_name']); 
        $_SESSION['student_lastname'] = htmlspecialchars($result1['last_name']);

        $_SESSION['professor_fullname'] = htmlspecialchars($result2['full_name']);
        $_SESSION['professor_firstname']= htmlspecialchars($result2['first_name']);
        $_SESSION['professor_lastname']= htmlspecialchars($result2['last_name']);        
        $_SESSION['professor_city']= htmlspecialchars($result2['city']);
        $_SESSION['professor_country']= htmlspecialchars($result2['country']);




        $_SESSION['last_regenration']= time();


        if($result['role']==='student'){
          header('location:../student/index_stud_dashb.php?login=success');
        
        $pdo=null;
        $stmt=null;
        die();
        }

        if($result['role']==='professor'){
          header('location:../prof/index_prof_dashb.php?login=success');
        
        $pdo=null;
        $stmt=null;
        die();
        }


        

    } catch (PDOException $e) {
         die('Query failed : ' . $e->getMessage());
        
    }
    }



else{
    header("location:index(login).php");
    die();
}