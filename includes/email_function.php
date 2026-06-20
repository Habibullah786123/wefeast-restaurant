<?php
// includes/email_functions.php
require_once __DIR__ . '/config.php';

/**
 * send_email_html($to, $subject, $html_body, $fromName = 'We Feast', $fromEmail = 'no-reply@wefeast.com')
 *
 * By default uses PHP mail(). For reliable delivery use SMTP/PHPMailer (configure credentials).
 */
function send_email_html($to, $subject, $html_body, $fromName = 'We Feast', $fromEmail = 'no-reply@wefeast.com') {
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=utf-8\r\n";
    $headers .= "From: {$fromName} <{$fromEmail}>\r\n";

    return mail($to, $subject, $html_body, $headers);
}

/*
 // PHPMailer / SMTP example (recommended):
 use PHPMailer\PHPMailer\PHPMailer;
 $mail = new PHPMailer(true);
 $mail->isSMTP();
 $mail->Host = 'smtp.example.com';
 $mail->SMTPAuth = true;
 $mail->Username = 'smtp_user';
 $mail->Password = 'smtp_pass';
 $mail->SMTPSecure = 'tls';
 $mail->Port = 587;
 $mail->setFrom('no-reply@wefeast.com','We Feast');
 $mail->addAddress($to);
 $mail->isHTML(true);
 $mail->Subject = $subject;
 $mail->Body = $html_body;
 $mail->send();
*/
?>
