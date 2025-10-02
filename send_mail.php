<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Change to your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'jobify74@gmail.com'; // Replace with your email
        $mail->Password = 'kyybjymamtukbqyy'; // Replace with your email password (or use App Passwords)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email Details
        $mail->setFrom($email, $name);
        $mail->addAddress('jobify74@gmail.com'); // Replace with your email
        $mail->Subject = "New Contact Form Message from Jobify";
        
        // Fix Encoding Issue
        $mail->isHTML(false);  // Send plain text email
        $mail->CharSet = 'UTF-8';
        $mail->Body = htmlspecialchars_decode("Name: $name\nEmail: $email\nMessage:\n$message");
        $mail->send();

        echo "<script>alert('Message sent successfully!'); window.location.href='contact_us.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Message sending failed: {$mail->ErrorInfo}'); window.location.href='contact_us.php';</script>";
    }

}


?>