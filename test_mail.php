<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'gendersmart01@gmail.com';
    $mail->Password = 'unzhocvxhnhkjwlq'; // No spaces!
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('gendersmart01@gmail.com', 'GenderSmart');
    $mail->addAddress('gendersmart01@gmail.com'); // Send to yourself to test
    
    $mail->Subject = 'PHPMailer Test';
    $mail->Body = 'If you can read this, PHPMailer is working! 🎉';
    
    $mail->send();
    echo "Test email sent! Check your inbox.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>