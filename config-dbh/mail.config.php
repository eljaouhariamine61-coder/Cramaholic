<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/../vendor/autoload.php'; // Composer autoloader (adjust path if your vendor dir is elsewhere)


function SendEmail($to,$subject,$message){
         $mail = new PHPMailer(true);
}