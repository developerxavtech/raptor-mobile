<?php

require_once 'phpmailer-2/class.phpmailer.php';
require_once 'phpmailer-2/class.smtp.php';

$mail = new PHPMailer;

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'mail.logozeal.com';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'info@ingeniouswriters.com';                 // SMTP username
$mail->Password = 'CMw1F@U}q(xP';                           // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587;                                    // TCP port to connect to

$mail->setFrom('info@ingeniouswriters.com', 'Support - ingeniouswriters');
$mail->addAddress('ahsan.ali@pockbitdigital.org', 'Ahsan Ali');     // Add a recipient
$mail->addAddress('developers@logozeal.com');                 // Name is optional
$mail->addReplyTo('info@ingeniouswriters.com', 'Information');

//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = 'Here is the subject';
$mail->Body    = 'This is the HTML message body <b>in bold!</b>';
$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

if(!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
    echo 'Message has been sent';
}
?>