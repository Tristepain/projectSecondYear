<?php

declare(strict_types=1);

if (file_exists(__DIR__ . '/../dal/gateway/AccountGateway.php')) {
    require_once __DIR__ . '/../dal/gateway/AccountGateway.php';
}

class UserController
{
    public static function getActions(): array
    {
        return [
            'profile',
            'calendar',
            'reservations',
            'report',
            'logout',
            'profil',
            'planning',
            'signaler',
            'deconnecter'
        ];
    }

    public function __construct()
    {
        global $action, $dVueErreur;

        if ($action === null || $action === '') {
            $action = 'profile';
        }

        try {
            switch ($action) {
                case 'profile':
                
                    $this->showProfile();
                    break;

                case 'calendar':
                
                    $this->showCalendar();
                    break;

                case 'reservations':
                    $this->showReservations();
                    break;

                case 'report':
                
                    $this->createReport();
                    break;

                case 'logout':
                
                    $this->logout();
                    break;

                default:
                    $dVueErreur[] = "Unknown user action.";
                    require(__DIR__ . '/../view/error.html');
                    break;
            }
        } catch (Exception $e) {
            $dVueErreur[] = "Error: " . $e->getMessage();
            require(__DIR__ . '/../view/error.html');
        }
    }

    private function showProfile(): void
    {
        $userId = $_SESSION['user_id'] ?? null;
        $user = null;

        if ($userId !== null && class_exists('AccountGateway')) {
            try {
                $gateway = new AccountGateway();
                $user = $gateway->findById((int) $userId);
            } catch (Exception $e) {
                $user = null;
            }
        }

        if ($user === null || $user === false) {
            $user = [
                'name' => $_SESSION['user_name'] ?? 'Member',
                'email' => $_SESSION['user_email'] ?? 'member@compagnon-billard.fr',
                'role' => 'user'
            ];
        }

        require(__DIR__ . '/../view/profile.html');
    }

    private function showCalendar(): void
    {
        require(__DIR__ . '/../view/calendar.html');
    }

    private function showReservations(): void
    {
        require(__DIR__ . '/../view/reservations.html');
    }

    private function createReport(): void
    {
        global $dVueErreur;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $description = trim($_POST['description'] ?? '');

            if (empty($description)) {
                $dVueErreur[] = "Please provide a description of the issue.";
            } else {
                $successMessage = "Your report has been successfully submitted.";
            }
        }

        require(__DIR__ . '/../view/reports.html');
    }

    private function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: index.php');
        exit;
    }
}
