<?php

declare(strict_types=1);

namespace controllers;

use Throwable;
use Twig\Environment;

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
        global $twig;

        http_response_code($statusCode);

        if ($twig instanceof Environment) {
            echo $twig->render('error.html', [
                'statusCode' => $statusCode,
                'errors'     => [$message],
            ]);
        } else {
            // Twig is not available yet (error raised before its creation)
            echo htmlspecialchars($message);
        }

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
