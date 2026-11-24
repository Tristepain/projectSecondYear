<?php

declare(strict_types=1);

namespace exceptions;

/**
 * Thrown when the application configuration is missing or cannot be read.
 */
final class ConfigurationException extends \RuntimeException
{
    /**
     * @param string $message The reason why the configuration is not usable.
     * @param \Throwable|null $previous The exception that caused this one, if any.
     */
    public function __construct(string $message, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
