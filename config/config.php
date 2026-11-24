<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;
use exceptions\ConfigurationException;

/**
 * Redirect the browser to an action of the application, then stop the script.
 *
 * @param string $controller The controller segment of the URL.
 * @param string $action The action segment of the URL; an empty string redirects to the application root.
 */
function redirectTo(string $controller = '', string $action = ''): never
{
    global $basePath;

    $location = $action === ''
        ? $basePath . '/'
        : $basePath . '/' . $controller . '/' . $action;

    header('Location: ' . $location);
    exit;
}

/**
 * Send a notification email through SMTP.
 *
 * @param string $recipient The recipient email address.
 * @param string $description The notification content.
 * @param DateTimeImmutable $date The notification date.
 */
function sendEmail(string $recipient, string $description, DateTimeImmutable $date): void
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = getenv('SMTP_HOST');
        $mail->SMTPAuth = true;
        $mail->Username = getenv('SMTP_USER');
        $mail->Password = getenv('SMTP_PASSWORD');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom('noreply@billardclub63.com', 'Compagnon Billard');
        $mail->addAddress($recipient);

        $mail->isHTML(true);
        $mail->Subject = 'New notification';
        $mail->Body = '<p>' . htmlspecialchars($description) . '</p>'
                    . '<p><small>' . $date->format('d/m/Y H:i') . '</small></p>';
        $mail->AltBody = $description . "\n" . $date->format('d/m/Y H:i');

        $mail->send();

    } catch (MailerException $e) {
        error_log('Email failed: ' . $mail->ErrorInfo);
    }
}

/**
 * Read a configuration value from the environment, then from the local .env file.
 *
 * @param string $key It is the name of the variable.
 * @param bool $required If `true`, a missing or empty value stops the application.
 *
 * @return ?string We return the value, or `null` when an optional variable is missing.
 *
 * @throws ConfigurationException When a required variable is missing.
 */
function getEnvValue(string $key, bool $required = true): ?string
{
    global $env;

    $value = getenv($key);

    if ($value === false || $value === '') {
        $value = $env[$key] ?? null;
    }

    if ($value === null || $value === '') {
        if ($required) {
            throw new ConfigurationException("Missing environment variable: $key");
        }

        return null;
    }

    return (string) $value;
}

// Load local environment file if available
$envPath = __DIR__ . '/../.env';
$env = [];

if (is_file($envPath)) {
    $env = parse_ini_file($envPath, false, INI_SCANNER_RAW);

    if ($env === false) {
        throw new ConfigurationException('Unable to parse .env file.');
    }
}

// Database
$dbHost = getEnvValue('DB_HOST');
$dbPort = getEnvValue('DB_PORT');
$dbName = getEnvValue('DB_NAME');
$dbUser = getEnvValue('DB_USER');
$dbPassword = getEnvValue('DB_PASSWORD');
