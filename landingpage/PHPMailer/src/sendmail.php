<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $location = $_POST['location'] ?? '';
    $purpose  = $_POST['purpose'] ?? '';
    $event    = $_POST['event'] ?? '';
    $fullname = $_POST['fullname'] ?? '';
    $phone    = $_POST['phone'] ?? '';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.yourdomain.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@yourdomain.com';
        $mail->Password   = 'your_email_password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('your_email@yourdomain.com', 'Kokan Property');
        $mail->addAddress('contact@kokanvant.com');

        $mail->isHTML(true);
        $mail->Subject = 'कोकण प्रॉपर्टी रजिस्ट्रेशन - ' . $fullname;
        $mail->Body    = "
            <h3>नवीन रजिस्ट्रेशन</h3>
            <p><b>स्वप्नघर ठिकाण:</b> $location</p>
            <p><b>Purpose:</b> $purpose</p>
            <p><b>इव्हेंटमध्ये उपस्थित राहणार का:</b> $event</p>
            <p><b>Full Name:</b> $fullname</p>
            <p><b>Phone:</b> $phone</p>
        ";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'नोंदणी यशस्वी झाली!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'काहीतरी चूक झाली. कृपया पुन्हा प्रयत्न करा.']);
    }

} else {
    echo "कायम POST विनंती अपेक्षित आहे.";
}
