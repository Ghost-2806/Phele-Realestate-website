<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Ensure you have autoload included

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selectedTime = $_POST['selectedTime'];
    $selectedPrivacy = $_POST['selectedPrivacy'];
    $additionalInfo = $_POST['additionalInfo'];

    $mail = new PHPMailer(true); // Create a new PHPMailer instance

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Use Gmail's SMTP server
        $mail->SMTPAuth   = true; // Enable SMTP authentication
        $mail->Username   = 'am8693213@gmail.com'; // Your Gmail address
        $mail->Password   = 'hepc ynvt shar vhxn'; // Use your app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port       = 587; // TCP port to connect to

        // Recipients
        $mail->setFrom('phele@gmail.com', 'Phele'); // From email
        $mail->addAddress('am8693213@gmail.com'); // Recipient's email

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Appointment Pending conformation";
        $mail->Body    = "Thank you for choosing Phele Agency! An Agent will contact you directly to inform you of a conformation regarding.<br>
                          Details:<br>
                          Selected Time: $selectedTime<br>
                          Privacy: $selectedPrivacy<br>
                          Additional Info: $additionalInfo";

        $mail->send();
        echo "Your booking has been confirmed and an email has been sent!";
    } catch (Exception $e) {
        echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
