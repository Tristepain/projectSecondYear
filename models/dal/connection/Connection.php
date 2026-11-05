<?php

declare(strict_types=1);

namespace models\dal\connection;

final class Connection extends PDO
{ 
	private $stmt;

	public function __construct(string $dsn, string $username, string $password)
	{
		parent::__construct($dsn, $username, $password);
		$this->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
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
