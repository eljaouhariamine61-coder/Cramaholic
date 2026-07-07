<?php 

declare(strict_types=1);

function signup_inputs(){
    // Add Font Awesome and JS Toggle Logic once
    echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';
    echo '<script>
        function togglePassword(name, icon) {
            const input = document.querySelector(\'input[name="\' + name + \'"]\');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>';

    if(isset($_SESSION["signup_data"]["username"]) && 
               !isset($_SESSION["errors_signup"]["taken_username"])){
                 
    echo'<input type="text" name="username" 
             placeholder="Nom d\'utilisateur" value="'.$_SESSION["signup_data"]["username"].
                 '">';
               }else{
    echo'<input type="text" name="username" placeholder="Nom d\'utilisateur" >';}

    /* Password Wrapper with fixed onclick quotes */
    echo'<div class="password-wrapper">
                   <input type="password" name="pwd" placeholder="Mot de passe">
                    <i class="fa-solid fa-eye toggle-password"  
                            onclick="togglePassword(\'pwd\', this)"></i>
         </div>';

    if(isset($_SESSION["signup_data"]["email"]) && 
               !isset($_SESSION["errors_signup"]["invalid_email"]) &&
                 !isset($_SESSION["errors_signup"]["email_used"])){
                 
    echo'<input type="text" name="email" 
             placeholder="E-mail" value="'.$_SESSION["signup_data"]["email"].
             '">';
               }
    else{
    echo'<input type="text" name="email" placeholder="E-mail" >';}
}

function check_signup_errors(){
    if(isset( $_SESSION["errors_signup"])){
        $errors =  $_SESSION["errors_signup"];
        echo'<br>';
        foreach($errors as $error){
            echo'<br>';
            echo $error;
            echo'<br>';}
        unset($_SESSION["errors_signup"]); 
    }
    else if(isset($_GET['signup']) && $_GET['signup']==="success" ){
        echo'<br>';
        echo 'signup success!! ';
        echo'<br>';
    }
}