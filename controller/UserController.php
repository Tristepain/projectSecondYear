<?php

declare(strict_types=1);

class UserController
{
    public static function getActions() : array
    {
        return [
            // Navigation
            'view-reservation',
            'view-room',
            'view-calendar',
            'view-event',
            'view-profile',

            // Reservation
            'make-my-reservation',
            'cancel-my-reservation',

            // Report
            'report-table-issue',

            // Tournament
            'create-my-tournament',
            'cancel-my-tournament',

            // Table
            'get-table-data',

            // Calendar
            'view-calendar-data',

            // Account
            'view-my-account',
            'update-my-account',
            'delete-my-account',

            // Notification
            'get-notification-data',
            'delete-notification',

            // Authentification
            'logout',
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

    private function logout() : void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }

        header('Location: index.php');
        exit;
    }

    private function viewRoom() : void
    {
    }

    private function makeMyReservation() : void
    {
    }

    private function cancelMyReservation() : void
    {
    }

    private function reportTableIssue() : void
    {
    }

    private function createMyTournament() : void
    {
    }

    private function cancelMyTournament() : void
    {
    }

    private function getTableData() : void
    {
    }

    private function viewCalendar() : void
    {
    }

    private function viewMyAccount() : void
    {
    }

    private function updateMyAccount() : void
    {
    }

    private function deleteMyAccount() : void
    {
    }

    private function getNotificationData() : void
    {
    }

    private function readNotification() : void
    {
    }

    private function deleteNotification() : void
    {
    }
}

?>
