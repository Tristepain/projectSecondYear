<?php

declare(strict_types=1);

namespace models\dal\connection;

use PDO;
use PDOStatement;
use RuntimeException;

final class Connection extends PDO
{
	private static ?array $settings = null;
	private static ?Connection $instance = null;

	private PDOStatement $stmt;

	public function __construct(string $dsn, string $username, string $password)
	{
		parent::__construct($dsn, $username, $password, [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		]);
	}

	/**
	 * Store the settings of the shared database connection.
	 * The connection is only opened on first use, so pages that do not need the database still work without it.
	 *
	 * @param string $dsn
	 * @param string $username
	 * @param string $password
	 */
	public static function configure(string $dsn, string $username, string $password): void
	{
		self::$settings = [$dsn, $username, $password];
		self::$instance = null;
	}

	/**
	 * Return the shared database connection, opening it if needed.
	 *
	 * @return Connection
	 *
	 * @throws RuntimeException If the connection has not been configured.
	 */
	public static function getInstance(): Connection
	{
		if (self::$instance === null) {
			if (self::$settings === null) {
				throw new RuntimeException('The database connection is not configured');
			}

			self::$instance = new self(
				self::$settings[0],
				self::$settings[1],
				self::$settings[2]
			);
		}

		return self::$instance;
	}

	/**
	 * Execute on the database the query that we give.
	 *
	 * @param string $query
	 * @param array $parameters
	 *
	 * @return bool Returns `true` on success, `false` otherwise.
	 */
	public function executeQuery(string $query, array $parameters = []): bool
	{
		$this->stmt = parent::prepare($query);

		foreach ($parameters as $name => $value) {
			$this->stmt->bindValue($name, $value[0], $value[1]);
		}

		return $this->stmt->execute();
	}

	/**
	 * Returns the results of the SQL query.
	 *
	 * @return array Returns all rows returned by the SQL query.
	 */
	public function getResults(): array
	{
		return $this->stmt->fetchAll();
	}
}

?>
