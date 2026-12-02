<?php
require_once __DIR__ . '/../../../includes/env.php';
require_once __DIR__ . '/PHPMailerAutoload.php';

date_default_timezone_set('Etc/UTC');

$recipient = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$message = isset($_POST['message']) ? trim((string) $_POST['message']) : '';

if ($recipient && $message !== '') {
    $mail = new PHPMailer();
    $mail->SMTPDebug = 0;
    app_configure_mailer($mail);
    $mail->addAddress($recipient, '');
    $mail->Subject = "Ha'Food";
    $mail->Body = $message;
    $mail->AltBody = strip_tags($message);

    if (!$mail->send()) {
        echo 'Mailer Error: ' . htmlspecialchars($mail->ErrorInfo, ENT_QUOTES, 'UTF-8');
    } else {
        echo 'Message sent!';
    }
} else {
    echo 'Invalid recipient email or empty message.';
}

echo "<meta http-equiv='refresh' content=\"0; url=index.php?controller=reclamation&action=index\">";
