<?php

declare(strict_types=1);

class NonUserController extends DefaultController
{
    public static function getActions() : array
    {
        return [
            'login',
            'signup',
            'view-login-page',
            'view-signup-page',
        ];
    }

    public function __construct()
    {
        global $action, $errors;

        $errors = $errors ?? [];

        if ($action === null || $action === '') {
            $action = 'view-login-page';
        }

        try {
            switch ($action) {
                case 'login':
                    $this->logout();
                    break;

                case 'signup':
                    $this->signup();
                    break;
                
                case 'view-login-page':
                    $this->viewLoginPage();
                    break;
                
                case 'view-signup-page':
                    $this->viewSignupPage();
                    break;

                default:
                    http_response_code(404);
                    $errors[] = 'Not Found';
                    require(__DIR__ . '/../view/error.html');
                    break;
            }
        } catch (Exception $e) {
            http_response_code(500);
            error_log($e->getMessage());
            $errors[] = $e->getMessage();
            require(__DIR__ . '/../view/error.html');
        }
    }
}

?>
