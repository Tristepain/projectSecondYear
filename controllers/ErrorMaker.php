<?php

declare(strict_types=1);

namespace controllers;

use Throwable;

final class ErrorMaker
{
    /**
     * Render the error page with an HTTP status code, then stop the script.
     *
     * @param int $statusCode It is the HTTP status code to send.
     * @param string $message It is the message displayed on the error page.
     */
    public static function render(int $statusCode, string $message): never
    {
        if ($statusCode < 400 || $statusCode > 599) {
            $statusCode = 500;
        }

        http_response_code($statusCode);

        require dirname(__DIR__) . '/views/error.php';

        exit;
    }

    /**
     * Log an unexpected exception with its location, then render a generic 500 error page.
     *
     * @param Throwable $exception It is the exception that stopped the action.
     */
    public static function renderException(Throwable $exception): never
    {
        error_log(sprintf(
            '%s: %s in %s:%d',
            $exception::class,
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine()
        ));

        self::render(500, "Internal server error");
    }
}
