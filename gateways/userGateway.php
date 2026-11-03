<?php

namespace gateways;

require_once(__DIR__ . "/../modeles/user.php");

class UserGateway extends IGateway {
    public function __construct() {
        parent::__construct();
    }

    /** Transforme une ligne SQL en objet User (classe globale \User) */
    private function toUser(array $row): \User {
        return new \User(
            (int) $row['account_id'],
            $row['first_name'],
            $row['last_name'],
            $row['birth_date'],
            // $row['birthCountry'],
            // $row['birthCity'],
            // $row['nationality'],
            // $row['country'],
            $row['city'],
            $row['street'],
            (int) $row['postal_code'],
            $row['phone_number'],
            $row['email'],
            // (bool) $row['handicap'],
            // $row['gender'],
            // $row['login'],
            $row['password_hash'],
            (bool) $row['is_email'],
            $row['role'] ?? 'Visiteur',
            $row['status'] ?? 'isPending'
        );
    }

    // Les nouvelles inscriptions prennent les valeurs par défaut de la base
    // (status = 'pending', role = 'Sous-utilisateur').
    public function insert(\User $user): int {
        $query = 'INSERT INTO ACCOUNT(first_name, last_name, birth_date, city, street, postal_code, phone_number, email, password_hash) VALUES (:firstName, :lastName, :birthDate, :city, :address, :postalCode, :phoneNumber, :mail, :passwordHash)';

        $this->connection->executeQuery($query, [
            "firstName"       => [$user->getFirstName(), \PDO::PARAM_STR],
            "lastName"        => [$user->getLastName(), \PDO::PARAM_STR],
            "birthDate"       => [$user->getBirthDate(), \PDO::PARAM_STR],
            // "birthCountry"    => [$user->getBirthCountry(), \PDO::PARAM_STR],
            // "birthCity"       => [$user->getBirthCity(), \PDO::PARAM_STR],
            // "nationality"     => [$user->getNationality(), \PDO::PARAM_STR],
            // "country"         => [$user->getCountry(), \PDO::PARAM_STR],
            "city"            => [$user->getCity(), \PDO::PARAM_STR],
            "address"         => [$user->getAddress(), \PDO::PARAM_STR],
            "postalCode"      => [$user->getPostalCode(), \PDO::PARAM_INT],
            "phoneNumber"     => [$user->getPhoneNumber(), \PDO::PARAM_STR],
            "mail"            => [$user->getMail(), \PDO::PARAM_STR],
            // "handicap"        => [$user->isHandicap(), \PDO::PARAM_BOOL],
            // "gender"          => [$user->getGender(), \PDO::PARAM_STR],
            // "login"           => [$user->getLogin(), \PDO::PARAM_STR],
            "passwordHash"    => [$user->getPasswordHash(), \PDO::PARAM_STR],
            "isReceivingMail" => [$user->isReceivingMail(), \PDO::PARAM_BOOL]
        ]);

        return (int) $this->connection->lastInsertId();
    }

    // update() ne touche ni au rôle ni au statut : une modification de profil
    // ne peut donc jamais donner de droits.
    public function update(\User $user): void {
        $query = 'UPDATE ACCOUNT SET first_name = :firstName, last_name = :lastName, birth_date = :birthDate, city = :city, street = :address, postal_code = :postalCode, phone_number = :phoneNumber, email = :mail, password_hash = :passwordHash WHERE account_id = :id';

        $this->connection->executeQuery($query, [
            "id"              => [$user->getId(), \PDO::PARAM_INT],
            "firstName"       => [$user->getFirstName(), \PDO::PARAM_STR],
            "lastName"        => [$user->getLastName(), \PDO::PARAM_STR],
            "birthDate"       => [$user->getBirthDate(), \PDO::PARAM_STR],
            // "birthCountry"    => [$user->getBirthCountry(), \PDO::PARAM_STR],
            // "birthCity"       => [$user->getBirthCity(), \PDO::PARAM_STR],
            // "nationality"     => [$user->getNationality(), \PDO::PARAM_STR],
            // "country"         => [$user->getCountry(), \PDO::PARAM_STR],
            "city"            => [$user->getCity(), \PDO::PARAM_STR],
            "address"         => [$user->getAddress(), \PDO::PARAM_STR],
            "postalCode"      => [$user->getPostalCode(), \PDO::PARAM_INT],
            "phoneNumber"     => [$user->getPhoneNumber(), \PDO::PARAM_STR],
            "mail"            => [$user->getMail(), \PDO::PARAM_STR],
            // "handicap"        => [$user->isHandicap(), \PDO::PARAM_BOOL],
            // "gender"          => [$user->getGender(), \PDO::PARAM_STR],
            // "login"           => [$user->getLogin(), \PDO::PARAM_STR],
            "passwordHash"    => [$user->getPasswordHash(), \PDO::PARAM_STR],
            "isReceivingMail" => [$user->isReceivingMail(), \PDO::PARAM_BOOL]
        ]);
    }

    public function delete(int $id): void {
        $query = 'DELETE FROM ACCOUNT WHERE account_id = :id';

        $this->connection->executeQuery($query, [
            "id" => [$id, \PDO::PARAM_INT]
        ]);
    }

    public function findById(int $id): ?\User {
        $query = 'SELECT * FROM ACCOUNT WHERE account_id = :id';

        $this->connection->executeQuery($query, [
            "id" => [$id, \PDO::PARAM_INT]
        ]);

        $results = $this->connection->getResults();

        if (!empty($results)) {
            return $this->toUser($results[0]);
        }

        return null;
    }

    /** Tous les utilisateurs : en attente d'abord, puis validés, chaque groupe trié par id. */
    public function findAll(): array {
        $query = "SELECT * FROM ACCOUNT ORDER BY (status = 'valid'), account_id";

        $this->connection->executeQuery($query);

        $users = [];
        foreach ($this->connection->getResults() as $row) {
            $users[] = $this->toUser($row);
        }
        return $users;
    }

    /** Valide une adhésion. Sans effet si l'adhérent n'est plus en attente. */
    public function validate(int $id): void {
        $query = "UPDATE ACCOUNT SET status = 'valid', role = 'Utilisateur' WHERE account_id = :id AND status = 'pending'";

        $this->connection->executeQuery($query, [
            "id" => [$id, \PDO::PARAM_INT]
        ]);
    }

    /** Supprime une adhésion en attente. Un adhérent déjà validé n'est jamais supprimé par cette méthode. */
    public function deletePending(int $id): void {
        $query = "DELETE FROM ACCOUNT WHERE account_id = :id AND status = 'pending'";

        $this->connection->executeQuery($query, [
            "id" => [$id, \PDO::PARAM_INT]
        ]);
    }
}
