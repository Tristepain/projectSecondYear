<?php

namespace config;

use Exception;
use ValueError;

class Validation
{

    static function val_action($action)
    {
        if (!isset($action))
        {
            throw new Exception('No action');
        }
    }

    static function val_form_register(string &$email, string &$password)
    {
        global $errors;

        $errors = self::validate_var($login);

        if ($errors !== [])
        {
            $login = "";
        }

        $errors = self::validate_password($password);
        if ($errors !== [])
        {
            $password = "";
        }

        $errors = self::validate_email($email);
        if ($errors !== [])
        {
            $email = "";
        }
    }


    static function val_form_login(string &$login, string &$password)
    {
        global $errors;

        $errors = self::validate_var($login);

        if ($errors !== [])
        {
            $login = "";
        }

        $errors = self::validate_password($password, $errors);
        if ($errors !== [])
        {
            $password = "";
        }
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
                    // Au moins 8 caractères, au moins une lettre et un chiffre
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

    static function validate_var(string $var)
    {
        global $errors;

        if (!isset($var) || $var == "")
        {
            $errors[] = "information manquante";
        }
        elseif ($var !== filter_var($var, FILTER_SANITIZE_FULL_SPECIAL_CHARS))
        {
            $errors[] = "tentative d'injection de code (attaque sécurité)";
        }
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

        foreach($paramsA as $key => $value)
        {
            $errors = self::validate_update_var($value, $errors);
        }

        $errors = self::validate_update_password($password, $errors);
        $errors = self::validate_update_email($email, $errors);

        $paramsA["password_hash"] = self::hash_password($password);
        $paramsA["email"] = $email;

        return $paramsA;
    }

    /**
     * Biggest value of a PostgreSQL `INTEGER` column.
     * A bigger number sent to the database makes the query fail.
     */
    public const INT_MAX = 2147483647;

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

    public static function validate_string(mixed $value, ?int $maxLength = null, ?string $pattern = null): ?string {
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        if ($value === '' || !mb_check_encoding($value, 'UTF-8') || str_contains($value, "\0")) {
            return null;
        }

        if ($maxLength !== null && mb_strlen($value) > $maxLength) {
            return null;
        }

        if ($pattern !== null && preg_match($pattern, $value) !== 1) {
            return null;
        }

        return $value;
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
}

?>
