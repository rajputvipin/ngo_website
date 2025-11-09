<?php
// Use PHPMailer library (download from https://github.com/PHPMailer/PHPMailer)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Collect POSTed form data
$name = $_POST['name'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$adhar = $_POST['adhar'];
$pan = $_POST['pan'];
$message = $_POST['message'];

// Email recipient
$to = "gkpsinghatul@gmail.com";

// Subject
$subject = "Donation Inquiry from " . $name;

// Compose body
$body = "
Name: $name<br>
Email: $email<br>
Contact Number: $contact<br>
Adhar Number: $adhar<br>
Pan Number: $pan<br>
Message: $message
";

// PHPMailer setup
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';          // Set your mail server host
    $mail->SMTPAuth = true;
    $mail->Username = 'yourgmail@gmail.com'; // Gmail address
    $mail->Password = 'yourpassword';        // Gmail password or app password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Recipients
    $mail->setFrom($email, $name);
    $mail->addAddress($to);

    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $body;

    $mail->send();
    echo "Donation inquiry sent successfully!";
} catch (Exception $e) {
    echo "Error sending mail: {$mail->ErrorInfo}";
}
?>
