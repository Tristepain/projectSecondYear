<?php

declare(strict_types=1);

namespace controllers;

use Throwable;

final class ErrorMaker
{
    /**
     * Render the error page with an HTTP status code, then stop the script.
     *
     * @param int $statusCode It is the HTTP status code to send, a value outside 400-599 becomes 500.
     * @param string $message It is the message displayed on the error page.
     */
    public static function render(int $statusCode, string $message): never
    {
        global $basePath;

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        if (!headers_sent()) {
            http_response_code($statusCode);
        }

        self::includeView($statusCode, $message, $basePath ?? '');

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

    /**
     * Include the error view with only the variables it needs.
     *
     * @param int $statusCode It is the HTTP status code displayed on the page.
     * @param string $message It is the message displayed on the page.
     * @param string $basePath It is the public URL prefix of the application.
     */
    private static function includeView(int $statusCode, string $message, string $basePath): void
    {
        require_once __DIR__ . '/../views/error.php';
    }
}
