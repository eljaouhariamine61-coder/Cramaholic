<?php 

declare(strict_types=1);


function is_empty(string $username,string $pwd,string $email){
      
    if(empty($username) || empty($pwd) || empty($email) ){
        return true;}
    else{
        return false;
    }
}

function is_email_invalide(string $email){
      
  if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    return true;}
  else {
    return false;}
}

function is_username_taken(object $pdo,string $username){

    if(get_username($pdo,$username)){
        return true;}
    else{
        return false;}
}

function is_email_registered(object $pdo,string $email){

    if(get_email($pdo,$email)){
        return true;}
    else{
        return false;}
}

function create_user(object $pdo,string $username,string $pwd,string $email,$role,$ID_student,$ID_prof){

      set_user($pdo, $username, $pwd, $email,$role,$ID_student,$ID_prof);

}

function studentExistsIn(object $pdo, string $email, string $username){
    if(checking_student($pdo, $email, $username)){
        return true;
    } else {
        return false;
    }
}

function profExistsIn(object $pdo, string $email, string $username){
    if(checking_prof($pdo, $email, $username)){
        return true;
    } else {
        return false;
    }
}



