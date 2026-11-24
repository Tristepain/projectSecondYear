<?php

declare(strict_types=1);

use exceptions\ConfigurationException;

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

// SMTP
$smtpHost = getEnvValue('SMTP_HOST', false);
$smtpUser = getEnvValue('SMTP_USER', false);
$smtpPassword = getEnvValue('SMTP_PASSWORD', false);
