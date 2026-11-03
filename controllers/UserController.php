<?php

declare(strict_types=1);

namespace controllers;

final class UserController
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

            // Account
            'update-my-account',
            'delete-my-account',

            // Notification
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
                case 'get-calendar-data':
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

    private function viewReservation()
    {
    }

    private function viewRoom()
    {
    }

    private function viewCalendar()
    {
    }

    private function viewEvent()
    {
    }

    private function viewProfile()
    {
    }

    // Reservation

    private function makeMyReservation()
    {
    }

    private function cancelMyReservation()
    {
    }

    // Report

    private function reportTableIssue()
    {
    }

    // Tournament

    private function createMyTournament()
    {
    }

    private function cancelMyTournament()
    {
    }

    // Table

    private function getTableData()
    {
    }

    // Calendar

    private function viewCalendarData()
    {
    }

    // Account

    private function viewMyAccount()
    {
    }

    private function updateMyAccount()
    {
    }

    private function deleteMyAccount()
    {
    }

    // Notification

    private function getNotificationData()
    {
    }

    private function deleteNotification()
    {
    }

    // Authentication

    private function logout()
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
