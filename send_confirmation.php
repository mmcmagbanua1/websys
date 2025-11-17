<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; 
include 'db_connect.php';

$sql = "SELECT email FROM kapon_email ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    $latestEmail = $row['email'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'mmcmagbanua1@tip.edu.ph';
        $mail->Password   = 'mzzq trth gdml cdzz';     // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('your@email.com', 'Fur Ever Home');
        $mail->addAddress($latestEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Appointment Booked';
        $mail->Body    = 'Your appointment has been Booked. We will send the details of your appointment shortly.';

        $mail->send();
        //echo 'Confirmation email sent!';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
$conn->close();
?>