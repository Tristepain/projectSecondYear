<?php

namespace config;

use exceptions\ValidationException;

class Validation
{
    // Largest value of a PostgreSQL `INTEGER`
    public const INT_MAX = 2147483647;

    static function val_form_register(string &$email, string &$password)
    {
        global $errors;

        self::validate_email($email);
        if ($errors !== [])
        {
            $email = "";
        }

        self::validate_password($password);
        if ($errors !== [])
        {
            $password = "";
        }

    }

    /**
     * Check that the login form fields can be sent to the database.
     *
     * @param mixed $email The submitted email address.
     * @param mixed $password The submitted password.
     *
     * @return bool `true` if the email is well formed and the password is a non-empty string, otherwise `false`.
     */
    public static function validate_login_form(mixed $email, mixed $password): bool
    {
        return is_string($email)
            && filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false
            && is_string($password)
            && $password !== '';
    }

    static function hash_password(string &$password) : string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    static function validate_password(string $password)
    {
        global $errors;

        if (!isset($password) || $password === "")
        {
            $errors[] = "Pas de password";
        }
        else
        {
            $options = [
                'options' => [
                    // At least 8 characters, a letter and a number
                    'regexp' => '/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+={}\[\]|:;"<>,.?\/~`-]{8,}$/'
                ]
            ];

            if (!filter_var($password, FILTER_VALIDATE_REGEXP, $options))
            {
                $errors[] = "Le mot de passe doit contenir au moins 8 caractères, incluant des lettres et des chiffres.";
            }
        }
    }

    static function validate_email(string $email)
    {
        global $errors;

        if (!isset($email) || $email == "")
        {
            $errors[] = "pas de email";
        }
        elseif ($email !== filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $errors[] = "mauvais format pour email";
        }
    }

    static function validate_var(string $var): ?string
    {
        global $errors;

        if (!isset($var) || $var == "")
        {
            $errors[] = "information manquante";
            $var = null;
        }
        elseif ($var !== filter_var($var, FILTER_SANITIZE_FULL_SPECIAL_CHARS))
        {
            $errors[] = "tentative d'injection de code (attaque sécurité)";
            $var = null;
        }

        return $var;
    }

    static function validate_update_var(string $var)
    {
        global $errors;

        if ($var !== filter_var($var, FILTER_SANITIZE_FULL_SPECIAL_CHARS))
        {
            $errors[] = "tentative d'injection de code (attaque sécurité)";
        }
    }

    static function validate_update_email(string $email)
    {
        global $errors;

        if ($email !== filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $errors[] = "mauvais format pour email";
        }
    }

    static function validate_update_password(string $password)
    {
        global $errors;

        $options = [
            'options' => [
                // Au moins 8 caractères, au moins une lettre et un chiffre
                'regexp' => '/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+={}\[\]|:;"<>,.?\/~`-]{8,}$/']
        ];

        if (!filter_var($password, FILTER_VALIDATE_REGEXP, $options))
        {
            $errors[] = "Le mot de passe doit contenir au moins 8 caractères, incluant des lettres et des chiffres.";
        }
    }

    static function validate_update(string &$password, string &$email, array $paramsA)
    {
        global $errors;

        foreach($paramsA as $value)
        {
            $errors = self::validate_update_var($value);
        }

        $errors = self::validate_update_password($password);
        $errors = self::validate_update_email($email);

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }

        $paramsA["password_hash"] = self::hash_password($password);
        $paramsA["email"] = $email;

        return $paramsA;
    }

    public static function validate_int(mixed $value, ?int $min = null, ?int $max = null): ?int {
        if (!is_string($value) && !is_int($value)) {
            return null;
        }

        $options = [];

        if ($min !== null) {
            $options['min_range'] = $min;
        }

        if ($max !== null) {
            $options['max_range'] = $max;
        }

        $result = filter_var($value, FILTER_VALIDATE_INT, $options === [] ? [] : ['options' => $options]);

        return $result === false ? null : $result;
    }

    private static function isValidString(?string $value, ?int $maxLength, ?string $pattern): bool
    {
        return $value !== null
            && $value !== ''
            && mb_check_encoding($value, 'UTF-8')
            && !str_contains($value, "\0")
            && ($maxLength === null || mb_strlen($value) <= $maxLength)
            && ($pattern === null || preg_match($pattern, $value) === 1);
    }

    public static function validate_string(mixed $value, ?int $maxLength = null, ?string $pattern = null): ?string {
        $value = is_string($value) ? trim($value) : null;
        return self::isValidString($value, $maxLength, $pattern) ? $value : null;
    }

    public static function validate_price(mixed $value): ?string {
        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            return null;
        }

        $price = filter_var(str_replace(',', '.', trim((string) $value)), FILTER_VALIDATE_FLOAT);

        if ($price === false || $price < 0 || $price > 99999999.99) {
            return null;
        }

        return number_format($price, 2, '.', '');
    }

    public static function validate_date(mixed $value): ?string {
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);
        $date = \DateTimeImmutable::createFromFormat('!d/m/Y', $value);

        if ($date === false || $date->format('d/m/Y') !== $value) {
            return null;
        }

        return $date->format('Y-m-d');
    }

    public static function validate_datetime(mixed $date, mixed $time): ?string {
        if (!is_string($date) || !is_string($time)) {
            return null;
        }

        $value = trim($date) . ' ' . trim($time);
        $dateTime = \DateTimeImmutable::createFromFormat('!d/m/Y H:i', $value);

        if ($dateTime === false || $dateTime->format('d/m/Y H:i') !== $value) {
            return null;
        }

        return $dateTime->format('Y-m-d H:i:s');
    }

    /**
     * Validate the fields of the tournament creation form.
     *
     * @param array $input The submitted form: `date` (dd/mm/yyyy), `start_time` (HH:MM),
     *                     `duration` (minutes) and `tables` (list of pool table IDs).
     *
     * @return ?array The `startDate` (DateTimeImmutable), `duration` (int) and `poolTableIds` (unique int list),
     *                or `null` if a field is missing or malformed.
     */
    public static function validate_tournament_form(array $input): ?array {
        $startDate = self::validate_datetime($input['date'] ?? null, $input['start_time'] ?? null);
        $duration = self::validate_int($input['duration'] ?? null, 1);
        $tables = $input['tables'] ?? null;

        if ($startDate === null || $duration === null || !is_array($tables) || $tables === []) {
            return null;
        }

        $poolTableIds = [];

        foreach ($tables as $table) {
            $poolTableId = self::validate_int($table, 1);

            if ($poolTableId === null) {
                return null;
            }

            $poolTableIds[] = $poolTableId;
        }

        return [
            'startDate' => new \DateTimeImmutable($startDate),
            'duration' => $duration,
            'poolTableIds' => array_values(array_unique($poolTableIds)),
        ];
    }
}
