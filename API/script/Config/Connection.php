<?php

namespace Config;

use PDO;
use PDOStatement;

class Connection extends PDO
{
    public PDOStatement $stmt;

    public function __construct(string $dsn, string $username, string $password)
    {
        parent::__construct($dsn, $username, $password);
        $this->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }


    /** * @param string $query
     * @param array $parameters *
     * @return bool Returns `true` on success, `false` otherwise
     */
    public function executeQuery(string $query, array $parameters = []): bool
    {
        $this->stmt = parent::prepare($query);
        foreach ($parameters as $name => $value) {
            if ($value[1] == PDO::PARAM_LOB) {
                $this->stmt->bindParam($name, $value[0], $value[1]);
            } else {
                $this->stmt->bindValue($name, $value[0], $value[1]);
            }
        }
        return $this->stmt->execute();
    }

    public function getResults(): array
    {
        return $this->stmt->fetchAll();
    }
}