<?php


ini_set("session.use_only_cookies",1);
ini_set("session.use_strict_mode",1);

session_set_cookie_params([
    'lifetime'=>7200, // 2 hours
    'domain'=> 'localhost',
    'path'=>'/',
    'secure'=> true,
    'httponly'=> true
]);

session_start();
 

if(isset($_SESSION['user_id'])){

    if(!isset($_SESSION["last_regeneration"])){
        regenerate_session_id_loggedin();
    }
    else{ $interval = 60 * 60;
                                                                            //regenerating the code after 60min
            if ( time() - $_SESSION['last_regeneration'] >= $interval){
                              regenerate_session_id();}}
}


else{
        if(!isset($_SESSION["last_regeneration"])){
         
        regenerate_session_id();}       
        else{
            $interval = 60 * 60;
                                                                            //regenerating the code after 60min
            if ( time() - $_SESSION['last_regeneration'] >= $interval){

        regenerate_session_id();
    }}


}
    



    // we can use a function to avoid the duplication in code

                
    function  regenerate_session_id()
    {
             session_regenerate_id(true);
             $_SESSION['last_regeneration']= time();
    }

    
    function  regenerate_session_id_loggedin()
    {
            session_regenerate_id(true);

        $user_id = $_SESSION["user_id"];
        $newSessionId = session_create_id();
        $sessionId = $newSessionId ."_". $user_id;
        session_id($sessionId);
             
          
            $_SESSION['last_regeneration']= time();

            
    }   
     