<?php 



declare(strict_types=1);


function output_name(){
    if(isset($_SESSION['user_id'])){
        echo"You're logged in as ". $_SESSION['username'];
    }else{
        echo"You're not logged in";
    }
}

function check_login_errors(){


    if(isset( $_SESSION["errors_login"])){

        $errors =  $_SESSION["errors_login"];
        echo'<br>';

        foreach($errors as $error){
            echo'<br>';
            echo $error;
            echo'<br>';}

        unset($_SESSION["errors_login"]); 
}
else 
    if(isset($_GET['login']) && $_GET['login']==="success" ){
        echo'<br>';
        echo '<p class="form-success">Successful login!</p>';
        echo'<br>';
    }

}

