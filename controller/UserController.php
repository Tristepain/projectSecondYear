<?php

declare(strict_types=1);

class UserController
{
    public static function getActions() : array
    {
        return [
            'logout',
            'view-room',
            'make-my-reservation',
            'cancel-my-reservation',
            'report-table-issue',
            'create-my-tournament',
            'cancel-my-tournament',
            'get-table-data',
            'view-calendar',
            'view-my-account',
            'update-my-account',
            'delete-my-account',
            'get-notification-data',
            'read-notification',
            'delete-notification',
        ];
    }

    public function __construct()
    {
        global $action, $errors;

        $errors = $errors ?? [];

        if ($action === null || $action === '') {
            $action = 'view-room';
        }

        try {
            switch ($action) {
                case 'logout':
                    $this->logout();
                    break;

                case 'view-room':
                    $this->viewRoom();
                    break;

                case 'make-my-reservation':
                    $this->makeMyReservation();
                    break;

                case 'cancel-my-reservation':
                    $this->cancelMyReservation();
                    break;

                case 'report-table-issue':
                    $this->reportTableIssue();
                    break;

                case 'create-my-tournament':
                    $this->createMyTournament();
                    break;

                case 'cancel-my-tournament':
                    $this->cancelMyTournament();
                    break;

                case 'get-table-data':
                    $this->getTableData();
                    break;

                case 'view-calendar':
                    $this->viewCalendar();
                    break;

                case 'view-my-account':
                    $this->viewMyAccount();
                    break;

                case 'update-my-account':
                    $this->updateMyAccount();
                    break;

                case 'delete-my-account':
                    $this->deleteMyAccount();
                    break;

                case 'get-notification-data':
                    $this->getNotificationData();
                    break;

                case 'read-notification':
                    $this->readNotification();
                    break;

                case 'delete-notification':
                    $this->deleteNotification();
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

    private function viewMyAccount() : void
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

    private function viewCalendar() : void
    {
        require(__DIR__ . '/../view/calendar.html');
    }

    private function makeMyReservation() : void
    {
        require(__DIR__ . '/../view/reservations.html');
    }

    private function reportTableIssue() : void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $description = trim($_POST['description'] ?? '');

            if (empty($description)) {
                $error = 'Please provide a description of the issue.';
            } else {
                $successMessage = "Your report has been successfully submitted.";
            }
        }

        require(__DIR__ . '/../view/reports.html');
    }

    private function logout() : void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];

            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();

                setcookie(session_name(), '', [
                    'expires'  => time() - 100,
                    'path'     => $params['path'],
                    'domain'   => $params['domain'],
                    'secure'   => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? '',
                ]);
            }

            session_destroy();
        }

        header('Location: index.php');
        exit;
    }
}

?>
