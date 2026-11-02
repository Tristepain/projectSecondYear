<?php

declare(strict_types=1);

namespace controllers;

class UserController
{
    public static function getActions(): array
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

                // Navigation
                case 'view-reservation':
                    $this->viewReservation();
                    break;

                case 'view-room':
                    $this->viewRoom();
                    break;

                case 'view-calendar':
                    $this->viewCalendar();
                    break;

                case 'view-event':
                    $this->viewEvent();
                    break;

                case 'view-profile':
                    $this->viewProfile();
                    break;

                // Reservation
                case 'make-my-reservation':
                    $this->makeMyReservation();
                    break;

                case 'cancel-my-reservation':
                    $this->cancelMyReservation();
                    break;

                // Report
                case 'report-table-issue':
                    $this->reportTableIssue();
                    break;

                // Tournament
                case 'create-my-tournament':
                    $this->createMyTournament();
                    break;

                case 'cancel-my-tournament':
                    $this->cancelMyTournament();
                    break;

                // Table
                case 'get-table-data':
                    $this->getTableData();
                    break;

                // Calendar
                case 'view-calendar-data':
                    $this->viewCalendarData();
                    break;

                // Account
                case 'view-my-account':
                    $this->viewMyAccount();
                    break;

                case 'update-my-account':
                    $this->updateMyAccount();
                    break;

                case 'delete-my-account':
                    $this->deleteMyAccount();
                    break;

                // Notification
                case 'get-notification-data':
                    $this->getNotificationData();
                    break;

                case 'delete-notification':
                    $this->deleteNotification();
                    break;

                // Authentication
                case 'logout':
                    $this->logout();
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

    // Navigation

    private function viewReservation(): void
    {
    }

    private function viewRoom(): void
    {
    }

    private function viewCalendar(): void
    {
    }

    private function viewEvent(): void
    {
    }

    private function viewProfile(): void
    {
    }

    // Reservation

    private function makeMyReservation(): void
    {
    }

    private function cancelMyReservation(): void
    {
    }

    // Report

    private function reportTableIssue(): void
    {
    }

    // Tournament

    private function createMyTournament(): void
    {
    }

    private function cancelMyTournament(): void
    {
    }

    // Table

    private function getTableData(): void
    {
    }

    // Calendar

    private function viewCalendarData(): void
    {
    }

    // Account

    private function viewMyAccount(): void
    {
    }

    private function updateMyAccount(): void
    {
    }

    private function deleteMyAccount(): void
    {
    }

    // Notification

    private function getNotificationData(): void
    {
    }

    private function deleteNotification(): void
    {
    }

    // Authentication

    private function logout(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }

        header('Location: index.php');
        exit;
    }
}

?>
