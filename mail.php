<?php
session_start();
if (!isset($_SESSION['verify'])) {
    session_start();
    $_SESSION['msg'] = "<h3>WARNING!</h3>Code expired, please try again (1)";
    header("Location: register.php");
    exit;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);
$conn = new mysqli('localhost','root','', 'jwp');
session_start();
$name = $_SESSION['verify']['name'];
$email = $_SESSION['verify']['email'];
$pass = $_SESSION['verify']['password'];  
$token = substr(bin2hex(random_bytes(32)), 0, 6);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; 
    $mail->SMTPAuth   = true;
    $mail->Username   = 'kurugayawaifuku@gmail.com'; 
    $mail->Password   = '';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('kurugayawaifuku@gmail.com', "jwp");
    $mail->addAddress($email);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Email Verification';
    $mail->Body    = "
        <h2>Email Verification</h2>
        your verification code: <b>$token</b><br><br>
        or you can click the link below to verify:<br><br>
        <a href='http://localhost/myproject/jwp/verify.php?token=$token'>
            Verify Email
        </a>
    ";

    $mail->send();
    echo "Verification email sent!";
    $_SESSION['verify']['token'] = $token;
    header("Location: verify.php");
    exit;
} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
