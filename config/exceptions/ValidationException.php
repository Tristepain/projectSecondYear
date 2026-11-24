<?php

declare(strict_types=1);

namespace exceptions;

/**
 * Thrown when submitted data doesn't pass validation.
 */
final class ValidationException extends \Exception
{
    /**
     * @param string[] $errors The validation error messages.
     */
    public function __construct(private readonly array $errors, ?\Throwable $previous = null)
    {
        parent::__construct(implode(', ', $errors), 0, $previous);
    }

    /**
     * @return string[] The validation error messages.
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
