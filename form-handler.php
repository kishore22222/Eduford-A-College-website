<?php
$name = $_POST['name'];
$visitor_email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];
    
$email_from =  'selvakishore2023@gmail.com';
$email_subject = 'New Form submission';
$email_body = "User Name: $name.\n".
              "User Email: $visitor_email.\n".
              "Subject:$subject .\n".
              "User Message: $message.\n";
 $to = 'kishore.ug.23.ad@francisxavier.ac.in';
 
 $headers = "From: $email_from \r\n";
 $headers = "Reply_To: $visitor_email \r\n";
 mail($to,$email_subject,$email_body,$headers);
 header("Location: contact.html");
              



?>