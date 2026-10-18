<?php

declare(strict_types=1);

final class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $host = getenv('DB_HOST') ?: 'localhost';
            $port = getenv('DB_PORT') ?: '1234';
            $dbname = getenv('DB_NAME') ?: 'compagnon_billard';
            $user = getenv('DB_USER') ?: 'compagnon_billard';
            $password = getenv('DB_PASSWORD') ?: '6js7uql49bdy1n3m7sj0';

            $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

            self::$connection = new PDO(
                $dsn,
                $user,
                $password,
                [
                    PDO::ATTR_ERRMODE =>
                        PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE =>
                        PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }

        return self::$connection;
    }
}
