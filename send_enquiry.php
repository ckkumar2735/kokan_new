<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect & sanitize form data
    $name = isset($_POST["name"]) ? htmlspecialchars(trim($_POST["name"])) : "Name Not Provided";
    $mobile = isset($_POST["mobile"]) ? htmlspecialchars(trim($_POST["mobile"])) : "Mobile Not Provided";
    $project = isset($_POST["project"]) ? htmlspecialchars(trim($_POST["project"])) : "Project Not Provided";

    // Prepare Email Body
    $bodyHTML = '<p><strong>Name: </strong>' . $name . '</p>';
    $bodyHTML .= '<p><strong>Mobile Number: </strong>' . $mobile . '</p>';
    $bodyHTML .= '<p><strong>Project of Interest: </strong>' . $project . '</p>';

    // PHPMailer Instance
    $mail = new PHPMailer(true);

    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host = 'mail.kokanvant.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'contact@kokanvant.com';
        $mail->Password = 'vivekg@123@@';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        // $mail->SMTPDebug = 2;   // Enable only for debugging
        // $mail->Debugoutput = 'html';

        // Sender & Receiver
        // $mail->setFrom('contact@kokanvant.com', 'Enquiry Form');
        // $mail->addAddress('contact@kokanvant.com');


        $mail->setFrom('contact@kokanvant.com', 'Enquiry Form');
        $mail->addAddress('kumarchandra9122@gmail.com');

        // Content 
        $mail->isHTML(true);
        $mail->Subject = 'New Enquiry : ' . $name . ' - ' . date("Y-m-d");
        $mail->Body = $bodyHTML;

        // Send Mail
        $mail->send();

        header("Location: index.php");

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Email not sent. Error: ' . $mail->ErrorInfo]);
    }

} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
}
?>
