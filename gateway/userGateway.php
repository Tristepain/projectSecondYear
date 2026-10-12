<?php

require_once("connection.php");
require_once("user.php");

class UserGateway
{
    private Connection $con;

    public function __construct(Connection $con)
    {
        $this->con = $con;
    }

    public function insert(User $user): int
    {
        $query = 'INSERT INTO User(firstName, lastName, birthDate, birthCountry, birthCity, nationality, country, city, address, postalCode, phoneNumber, mail, handicap, gender, login, passwordHash, isReceivingMail) VALUES (:firstName, :lastName, :birthDate, :birthCountry, :birthCity, :nationality, :country, :city, :address, :postalCode, :phoneNumber, :mail, :handicap, :gender, :login, :passwordHash, :isReceivingMail)';

        $this->con->executeQuery($query, array(
            ':firstName'       => array($user->getFirstName(), PDO::PARAM_STR),
            ':lastName'        => array($user->getLastName(), PDO::PARAM_STR),
            ':birthDate'       => array($user->getBirthDate(), PDO::PARAM_STR),
            ':birthCountry'    => array($user->getBirthCountry(), PDO::PARAM_STR),
            ':birthCity'       => array($user->getBirthCity(), PDO::PARAM_STR),
            ':nationality'     => array($user->getNationality(), PDO::PARAM_STR),
            ':country'         => array($user->getCountry(), PDO::PARAM_STR),
            ':city'            => array($user->getCity(), PDO::PARAM_STR),
            ':address'         => array($user->getAddress(), PDO::PARAM_STR),
            ':postalCode'      => array($user->getPostalCode(), PDO::PARAM_INT),
            ':phoneNumber'     => array($user->getPhoneNumber(), PDO::PARAM_STR),
            ':mail'            => array($user->getMail(), PDO::PARAM_STR),
            ':handicap'        => array($user->isHandicap(), PDO::PARAM_BOOL),
            ':gender'          => array($user->getGender(), PDO::PARAM_STR),
            ':login'           => array($user->getLogin(), PDO::PARAM_STR),
            ':passwordHash'    => array($user->getPasswordHash(), PDO::PARAM_STR),
            ':isReceivingMail' => array($user->isReceivingMail(), PDO::PARAM_BOOL)
        ));

        return $this->con->lastInsertId();
    }

    public function update(User $user): bool
    {
        $query = 'UPDATE User SET firstName = :firstName, lastName = :lastName, birthDate = :birthDate, birthCountry = :birthCountry, birthCity = :birthCity, nationality = :nationality, country = :country, city = :city, address = :address, postalCode = :postalCode, phoneNumber = :phoneNumber, mail = :mail, handicap = :handicap, gender = :gender, login = :login, passwordHash = :passwordHash, isReceivingMail = :isReceivingMail WHERE id = :id';

        return $this->con->executeQuery($query, array(
            ':id'              => array($user->getId(), PDO::PARAM_INT),
            ':firstName'       => array($user->getFirstName(), PDO::PARAM_STR),
            ':lastName'        => array($user->getLastName(), PDO::PARAM_STR),
            ':birthDate'       => array($user->getBirthDate(), PDO::PARAM_STR),
            ':birthCountry'    => array($user->getBirthCountry(), PDO::PARAM_STR),
            ':birthCity'       => array($user->getBirthCity(), PDO::PARAM_STR),
            ':nationality'     => array($user->getNationality(), PDO::PARAM_STR),
            ':country'         => array($user->getCountry(), PDO::PARAM_STR),
            ':city'            => array($user->getCity(), PDO::PARAM_STR),
            ':address'         => array($user->getAddress(), PDO::PARAM_STR),
            ':postalCode'      => array($user->getPostalCode(), PDO::PARAM_INT),
            ':phoneNumber'     => array($user->getPhoneNumber(), PDO::PARAM_STR),
            ':mail'            => array($user->getMail(), PDO::PARAM_STR),
            ':handicap'        => array($user->isHandicap(), PDO::PARAM_BOOL),
            ':gender'          => array($user->getGender(), PDO::PARAM_STR),
            ':login'           => array($user->getLogin(), PDO::PARAM_STR),
            ':passwordHash'    => array($user->getPasswordHash(), PDO::PARAM_STR),
            ':isReceivingMail' => array($user->isReceivingMail(), PDO::PARAM_BOOL)
        ));
    }

    public function delete(int $id): bool
    {
        $query = 'DELETE FROM User WHERE id = :id';

        return $this->con->executeQuery($query, array(
            ':id' => array($id, PDO::PARAM_INT)
        ));
    }

    public function findById(int $id): ?User
    {
        $query = 'SELECT * FROM User WHERE id = :id';

        $this->con->executeQuery($query, array(
            ':id' => array($id, PDO::PARAM_INT)
        ));

        $results = $this->con->getResults();

        if (!empty($results)) {
            $row = $results[0];
            return new User(
                (int) $row['id'],
                $row['firstName'],
                $row['lastName'],
                $row['birthDate'],
                $row['birthCountry'],
                $row['birthCity'],
                $row['nationality'],
                $row['country'],
                $row['city'],
                $row['address'],
                (int) $row['postalCode'],
                $row['phoneNumber'],
                $row['mail'],
                (bool) $row['handicap'],
                $row['gender'],
                $row['login'],
                $row['passwordHash'],
                (bool) $row['isReceivingMail']
            );
        }

        return null;
    }
}

?>
