<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location  = $_POST['location'];
    $purpose   = $_POST['purpose'];
    $event     = $_POST['event'];
    $fullname  = $_POST['fullname'];
    $phone     = $_POST['phone'];

    // जहां mail receive करना है
    $to = "contact@kokanvant.com";  // <-- अपना ईमेल डालें

    $subject = "नवीन Registration - कोकण प्रॉपर्टी महोत्सव २०२५";
    
    $message = "
एक नवीन Registration आले आहे:

नाव: $fullname
मोबाईल: $phone
लोकेशन: $location
प्रॉपर्टी उद्देश: $purpose
इव्हेंटला उपस्थित: $event
";

    $headers = "From: contact@kokanvant.com\r\n";
    $headers .= "Reply-To: $to\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $message, $headers)) {
        // Mail successful → alert + redirect
        echo "<script>
                window.location.href = 'https://kokanvant.com/landingpage/kokan_property_landing.html';
              </script>";
    } else {
        // Mail failed → alert + redirect
        echo "<script>
                alert('Registration Failed ❌');
                window.location.href = 'https://kokanvant.com/landingpage/kokan_property_landing.html';
              </script>";
    }
} else {
    echo "Invalid Request";
}
?>
