<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;

/**
 * Send a notification email through SMTP.
 *
 * @param string $recipient The recipient email address.
 * @param string $subject The email subject.
 * @param string $description The notification content.
 * @param DateTimeImmutable $date The notification date.
 */
function sendEmail(string $recipient, string $subject, string $description, DateTimeImmutable $date): void
{
    global $smtpHost, $smtpUser, $smtpPassword;

    if ($smtpHost === null || $smtpUser === null || $smtpPassword === null) {
        error_log('SMTP_HOST, SMTP_USER and SMTP_PASSWORD must all be set');
        return;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUser;
        $mail->Password = $smtpPassword;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom('noreply@billardclub63.com', 'Compagnon Billard');
        $mail->addAddress($recipient);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = '<p>' . htmlspecialchars($description) . '</p>'
                    . '<p><small>' . $date->format('d/m/Y H:i') . '</small></p>';
        $mail->AltBody = $description . "\n" . $date->format('d/m/Y H:i');

        $mail->send();

    } catch (MailerException $e) {
        error_log('Email failed: ' . $mail->ErrorInfo);
    }
}
