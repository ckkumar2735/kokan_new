<?php
ini_set("include_path", '/home/avishfcn/php:' . ini_get("include_path") );
require_once "Mail.php";
$from = "test@treatcancer.co.in";
$to = "rctechsup12@gmail.com";
$subject = "Hi!";
$body = "Hi,\n\nHow are you?";
  
$host = "md-91.webhostbox.net"; 
$username = "contact@kokanvant.com";
$password = "f;?N*)g]AbAc";
  
  
$headers = array ('From' => $from,'To' => $to,'Subject' => $subject);
$smtp = Mail::factory('smtp',
array ('host' => $host,
'auth' => "PLAIN",
'socket_options' => array('ssl' => array('verify_peer_name' => false)),
'username' => $username,
'password' => $password));
  
$mail = $smtp->send($to, $headers, $body);
  
if (PEAR::isError($mail)) {
echo("
" . $mail->getMessage() . "
");
} else {
  
echo("
Message successfully sent!
");
  
}
?>