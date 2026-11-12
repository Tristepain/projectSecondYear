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

        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }

        $paramsA["password_hash"] = self::hash_password($password);
        $paramsA["email"] = $email;

        return $paramsA;
    }

    public static function validate_int(mixed $value): ?int {
        if (is_null($value)) {
            return null;
        }

        $result = filter_var($value, FILTER_VALIDATE_INT);

        return $result === false ? null : $result;
    }

    public static function validate_string(mixed $value): ?string {
        if (is_null($value)) {
            return null;
        }

        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}

?>
