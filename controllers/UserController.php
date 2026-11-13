<?php

declare(strict_types=1);

namespace controllers;

use models\role\User;
use config\Validation;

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
            'view-my-account',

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
            'read-notification',

            // Authentification
            'logout',
        ];
    }

    public static function defaultAction(): string
    {
        return 'view-room';
    }

    public function __construct()
    {
        global $action;

        if ($action === null || $action === '') {
            $action = self::defaultAction();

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

                case 'view-my-account':
                    $this->viewMyAccount();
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

                // Account

                case 'update-my-account':
                    $this->updateMyAccount();
                    break;

                case 'delete-my-account':
                    $this->deleteMyAccount();
                    break;

                // Notification

                case 'read-notification':
                    $this->readNotification();
                    break;

                // Authentication
                case 'logout':
                    $this->logout();
                    break;

                default:
                    ErrorMaker::render(404, "The requested action isn't valid");
            }

        } catch (\Throwable $e) {
            ErrorMaker::renderException($e);
        }
    }

    // Navigation

    private function viewReservation()
    {
        global $twig, $con;

        $reservationGateway = new \models\dal\gateways\ReservationGateway($con);
        $tableGateway = new \models\dal\gateways\PoolTableGateway($con);

        $accountId = $this->currentAccountId();

        echo $twig->render('reservations.html', [
            'myReservations' => $reservationGateway->findByFilters(['user_id' => $accountId]),
            'tables' => $tableGateway->findAll(),
            'preselectDate' => $_GET['date'] ?? (new \DateTimeImmutable('now'))->format('Y-m-d'),
            'preselectTable' => isset($_GET['table']) ? (int) $_GET['table'] : null,
            'error' => $_GET['error'] ?? null,
        ]);
    }


    private function viewRoom()
    {
        global $twig;

        echo $twig->render('room-view.html', ['rooms' => []]);
    }

    private function viewCalendar()
    {
        global $twig, $con;

        $reservationGateway = new \models\dal\gateways\ReservationGateway($con);
        $tableGateway = new \models\dal\gateways\PoolTableGateway($con);

        $reservations = $reservationGateway->findForCalendar();

        // Conversion des réservations pour le JS du calendrier :
        // chaque réservation devient un événement { date, hour, title, desc, type }.
        $events = [];
        foreach ($reservations as $r) {
            $start = new \DateTimeImmutable((string) $r['start_date']);
            $events[] = [
                'date' => $start->format('Y-m-d'),
                'hour' => (int) $start->format('G'),
                'title' => 'Table ' . ($r['table_number'] ?? '') . ' · ' . ($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? ''),
                'desc' => $start->format('H:i') . ' - ' . $start->modify('+' . (int) $r['duration'] . ' minutes')->format('H:i'),
                'type' => ((int) $r['is_tournament']) === 1 ? 'tournament' : 'reservation',
            ];
        }

        echo $twig->render('calendar.html', [
            'tables' => $tableGateway->findAll(),
            'reservations' => $reservations,
            'reservationsJson' => json_encode($events),
        ]);
    }


    private function viewEvent()
    {
        global $twig;

        echo $twig->render('events.html', ['tournaments' => [], 'assemblies' => []]);
    }

    private function viewMyAccount()
    {
        global $twig;

        echo $twig->render('profile.html');
    }

    // Reservation

    private function makeMyReservation()
    {
        global $con;

        $reservationGateway = new \models\dal\gateways\ReservationGateway($con);

        $accountId = $this->currentAccountId();

        $date = $_POST['date'] ?? null;
        $time = $_POST['time'] ?? null;
        $duration = isset($_POST['duration']) ? (int) $_POST['duration'] : 0;
        $poolTableId = isset($_POST['pool_table_id']) ? (int) $_POST['pool_table_id'] : 0;

        if ($date === null || $time === null || $duration <= 0 || $poolTableId <= 0) {
            $this->redirectWithError('Réservation invalide : date, heure, durée et table sont obligatoires.');
        }

        $startDate = new \DateTimeImmutable($date . ' ' . $time);

        // Une table ne peut être réservée que si aucun créneau ne chevauche celui demandé.
        if (count($reservationGateway->findOverlapping($poolTableId, $startDate, $duration)) > 0) {
            $this->redirectWithError('Ce créneau est déjà réservé sur cette table.');
        }

        $reservationGateway->insert($startDate, $duration, false, $poolTableId, $accountId);

        $this->redirectToReservations();
    }


    private function cancelMyReservation()
    {
        global $con;

        $reservationGateway = new \models\dal\gateways\ReservationGateway($con);

        $accountId = $this->currentAccountId();
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id > 0) {
            // Un membre ne peut annuler que ses propres réservations.
            $reservation = $reservationGateway->findById($id);
            if (count($reservation) > 0 && (int) $reservation[0]['account_id'] === $accountId) {
                $reservationGateway->delete($id);
            }
        }

        $this->redirectToReservations();
    }


    private function currentAccountId(): int
    {
        if (isset($_SESSION['user']) && method_exists($_SESSION['user'], 'getId')) {
            return (int) $_SESSION['user']->getId();
        }
        return 1;
    }

    private function redirectToReservations(): void
    {
        header('Location: index.php?action=view-reservation');
        exit;
    }

    private function redirectWithError(string $message): void
    {
        header('Location: index.php?action=view-reservation&error=' . urlencode($message));
        exit;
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

    // Account

    private function updateMyAccount()
    {
        global $errors;

        $user = new User();

        $paramsA = Validation::validate_update($_REQUEST["password"],$_REQUEST["email"]);
        $result = $this->user->update($paramsA);

        $twig->render('profile.html');
    }

    private function deleteMyAccount()
    {
        global $twig;

        $user = new User();

        if (!isset($_SESSION['user'])) {
            $twig->render('login.html');
        }
        else {
            $result = $this->user->delete($_SESSION['user']->getId());

            if (!$result) {
                throw new PDOException("La requete en base de donnée a échouée",500);
            }

            $twig->render('register.html');
        }
    }

    // Notification

    private function readNotification()
    {
    }

    // Authentication

    private function logout()
    {
        $user = new User();

        $user->logout();

        $twig->render('login.html');
    }
}

?>
