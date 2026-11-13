<?php

declare(strict_types=1);

namespace models\role;

use models\dal\gateways\AccountGateway;
use models\dal\gateways\RoomGateway;

final class Admin
{
    public static function isAdmin(): bool
    {
        if (!isset($_SESSION['accountId'])) {
            return false;
        }

        $g = new AccountGateway();

        return $g->isAdmin((int) $_SESSION['accountId']);
    }

    /**
     * Supprime une salle par son identifiant.
     *
     * @param int $id Identifiant de la salle à supprimer.
     * @return bool Vrai si la suppression a réussi, faux sinon.
     */
    public function deleteRoom(int $id): bool
    {
        $gateway = new RoomGateway();

        try {
            return $gateway->delete($id);
        } catch (\PDOException $e) {
            // Contrainte de clé étrangère (tables ou réservations encore rattachées)
            return false;
        }
    }

    private function deleteUserAccount(int $id)
    {
        $g = new AccountGateway();

        if ($id !== null) {
            $g->deleteAccount($id);
        }
    }

    public function validateMembership(int $id): bool
    {
        $gateway = new AccountGateway();

        return $gateway->validate($id);
    }

    public function deleteTournament(int $id): bool
    {
        $gateway = new TournamentGateway();
 
        return $gateway->delete($id);
    }
}

?>
