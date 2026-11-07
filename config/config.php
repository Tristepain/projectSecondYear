<?php

declare(strict_types=1);

// Retrieve environment variables
function getEnvValue(string $key, bool $required = true): string
{
    global $env;

    $value = getenv($key);

    if ($value === false || $value === '') {
        $value = $env[$key] ?? null;
    }

    if ($value === null || ($required && $value === '')) {
        throw new RuntimeException("Missing environment variable: $key");
    }

    return $value;
}

// Load local environment file if available
$envPath = __DIR__ . '/../.env';
$env = [];

if (is_file($envPath)) {
    $env = parse_ini_file($envPath, false, INI_SCANNER_RAW);

    if ($env === false) {
        throw new RuntimeException('Unable to parse .env file.');
    }
}

// Path
$basePath = getEnvValue('BASE_PATH', false);

// Database
$dbHost = getEnvValue('DB_HOST');
$dbPort = getEnvValue('DB_PORT');
$dbName = getEnvValue('DB_NAME');
$dbUser = getEnvValue('DB_USER');
$dbPassword = getEnvValue('DB_PASSWORD');


?>
