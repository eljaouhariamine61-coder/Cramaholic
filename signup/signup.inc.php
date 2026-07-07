<?php 


if($_SERVER["REQUEST_METHOD"] === "POST"){
      $username = $_POST["username"];
       $pwd = $_POST["pwd"];
        $email = $_POST["email"];
          

    
    try {
         require_once "../config-dbh/dbh.inc.php";
         require_once "signup_model.inc.php";
         require_once "signup_contr.inc.php";

         // Error handlers
         $errors = [];

            if(is_empty($username,$pwd,$email)){
            
            $errors['empty_input']='Fill in the Fields!';
              }
          
            if(is_email_invalide($email)){
            
            $errors['invalid_email']='Invalid email used!';
             }
         
            if(is_username_taken($pdo,$username)){
             
            $errors['taken_username']='username already taken!';
              }
         
            if(is_email_registered($pdo,$email)){
            
            $errors['email_used']='email already registered! ';
             }
           

            
            require_once "../config-dbh/config.session.inc.php";

            if($errors){
               $_SESSION["errors_signup"]=$errors;

               $signupData=[
                "username"=>$username,
                "email"=>$email
               ];
               $_SESSION["signup_data"]= $signupData;


               header("location:index(signup).php?error=signup_failed");
               die();
            }
         

            $role = null;
           

            

           if (studentExistsIn($pdo, $email,$username)) {
           $role = 'student';
           $result1 = checking_student($pdo, $email, $username);
                   
           $ID_student = $result1['id']; // This is the ID from student_registry
           $ID_prof = NULL;
           

           create_user($pdo,$username,$pwd,$email,$role,$ID_student,$ID_prof);
            $fetch = get_user($pdo,$username);
            $newSessionId = session_create_id();
          $sessionId = $newSessionId ."_". $fetch['id'];
          session_id($sessionId);

          $_SESSION["user_id"] = $fetch['id'];
          $_SESSION["student_num"] = $ID_student; // Use the registry ID you fetched above
          $_SESSION["username"]=htmlspecialchars($fetch['username']);
          $_SESSION['role']=htmlspecialchars($fetch['role']);
          $_SESSION['email']=htmlspecialchars($fetch['email']);
          $_SESSION['student_city'] = htmlspecialchars($result1['city']); 
          $_SESSION['student_country'] = htmlspecialchars($result1['country']);
          $_SESSION['student_firstname'] = htmlspecialchars($result1['first_name']); 
          $_SESSION['student_lastname'] = htmlspecialchars($result1['last_name']); 







          $_SESSION['last_regenration']= time();
            
           $pdo=null;
           $stmt=null;
           header('location:../student/index_stud_dashb.php?signup=success');
          
           die();
} 
           
           
           elseif(profExistsIn($pdo, $email,$username)) {
           $role = 'professor';
            $result2 =  checking_prof($pdo,$email,$username);
                

           $ID_student = NULL;
           $ID_prof = $result2['id']; // Récupéré du formulaire
           create_user($pdo,$username,$pwd,$email,$role,$ID_student,$ID_prof);
            
            $fetch = get_user($pdo,$username);
            $newSessionId = session_create_id();
          $sessionId = $newSessionId ."_". $fetch['id'];
          session_id($sessionId);


          $_SESSION["user_id"]=$fetch['id'];
          $_SESSION["prof_num"] = $ID_prof; // Use the registry ID you fetched above
          $_SESSION["username"]=htmlspecialchars($fetch['username']);
          $_SESSION['role']=htmlspecialchars($fetch['role']);
          $_SESSION['email']=htmlspecialchars($fetch['email']);
          $_SESSION['professor_fullname'] = htmlspecialchars($result2['full_name']);
          $_SESSION['professor_firstname']= htmlspecialchars($result2['first_name']);
          $_SESSION['professor_lastname']= htmlspecialchars($result2['last_name']);
          $_SESSION['professor_city']= htmlspecialchars($result2['city']);
          $_SESSION['professor_country']= htmlspecialchars($result2['country']);
          

          



          $_SESSION['last_regenration']= time();

           
           
           $pdo=null;
           $stmt=null;
           header('location:../prof/index_prof_dashb.php?signup=success');
           die();
}
           
           
           else {
          header("location:index(signup).php?error=Unauthorized user");
           die("Unauthorized user"); 
           }
          

          





    } catch (PDOException $e) {
         die('Query failed : ' . $e->getMessage());
        
    }

}

else{
    header("location:index(signup).php");
    die();
}